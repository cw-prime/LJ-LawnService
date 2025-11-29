<?php
/**
 * Database Migration Runner
 * Run from command line: php run_migration.php sql/migrations/20251128_mobile_app_schema.sql
 */

// Define constant to allow db.php access
define('LJ_LAWN_SERVICE', true);

// Include config first
require_once __DIR__ . '/includes/config.php';

// Include database
require_once __DIR__ . '/includes/db.php';

// Get migration file from command line argument
$migrationFile = $argv[1] ?? null;

if (!$migrationFile || !file_exists($migrationFile)) {
    die("Usage: php run_migration.php <migration-file>\n");
}

echo "Running migration: $migrationFile\n";
echo str_repeat("=", 50) . "\n";

// Read SQL file
$sql = file_get_contents($migrationFile);

// Get database connection
$pdo = get_db();

// Split SQL into individual statements
// Remove comments and empty lines
$lines = explode("\n", $sql);
$currentStatement = '';
$statements = [];

foreach ($lines as $line) {
    $line = trim($line);

    // Skip comment lines
    if (empty($line) || strpos($line, '--') === 0) {
        continue;
    }

    // Skip multi-line comments
    if (strpos($line, '/*') !== false) {
        continue;
    }

    $currentStatement .= $line . ' ';

    // If line ends with semicolon, it's the end of a statement
    if (substr($line, -1) === ';') {
        $statements[] = trim($currentStatement);
        $currentStatement = '';
    }
}

// Execute each statement
$successCount = 0;
$errorCount = 0;

foreach ($statements as $i => $statement) {
    if (empty($statement)) continue;

    try {
        $pdo->exec($statement);
        $successCount++;
        echo "✓ Statement " . ($i + 1) . " executed successfully\n";
    } catch (PDOException $e) {
        $errorCount++;
        echo "✗ Error in statement " . ($i + 1) . ": " . $e->getMessage() . "\n";
    }
}

echo str_repeat("=", 50) . "\n";
echo "Migration complete!\n";
echo "Success: $successCount statements\n";
echo "Errors: $errorCount statements\n";

// Verify new tables exist
echo "\nVerifying tables...\n";
$tables = ['job_photos', 'communication_logs', 'invoices'];
foreach ($tables as $table) {
    $result = $pdo->query("SHOW TABLES LIKE '$table'");
    if ($result->fetch()) {
        echo "✓ Table '$table' exists\n";
    } else {
        echo "✗ Table '$table' not found\n";
    }
}

// Verify properties has coordinates
$result = $pdo->query("SHOW COLUMNS FROM properties LIKE 'latitude'");
if ($result->fetch()) {
    echo "✓ Column 'properties.latitude' exists\n";
} else {
    echo "✗ Column 'properties.latitude' not found\n";
}

echo "\nDone!\n";
