<?php
/**
 * Database Seeder for Mobile App Testing
 * Run: php seed_mobile_data.php
 */

// Define constant to allow db.php access
define('LJ_LAWN_SERVICE', true);

// Include config and database
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';

echo "╔════════════════════════════════════════════════════╗\n";
echo "║  LJ Lawn Service - Mobile App Data Seeder         ║\n";
echo "╚════════════════════════════════════════════════════╝\n\n";

try {
    $pdo = get_db();
    $pdo->beginTransaction();

    // ========================================================================
    // 1. Create Admin User (if doesn't exist)
    // ========================================================================
    echo "📝 Creating admin user...\n";

    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute(['lawrence@example.com']);

    if (!$stmt->fetch()) {
        $stmt = $pdo->prepare("
            INSERT INTO users (first_name, last_name, email, phone, password_hash, role, email_verified, created_at)
            VALUES (?, ?, ?, ?, ?, 'admin', 1, NOW())
        ");

        $stmt->execute([
            'Lawrence',
            'Jackson',
            'lawrence@example.com',
            '314-258-3229',
            password_hash('Admin123!', PASSWORD_BCRYPT)
        ]);

        echo "  ✓ Admin user created (lawrence@example.com / Admin123!)\n";
    } else {
        echo "  ⊘ Admin user already exists\n";
    }

    // ========================================================================
    // 2. Create Sample Clients
    // ========================================================================
    echo "\n👥 Creating sample clients...\n";

    $clients = [
        [
            'first_name' => 'John',
            'last_name' => 'Doe',
            'email' => 'john.doe@example.com',
            'phone' => '314-555-0101'
        ],
        [
            'first_name' => 'Jane',
            'last_name' => 'Smith',
            'email' => 'jane.smith@example.com',
            'phone' => '314-555-0102'
        ],
        [
            'first_name' => 'Robert',
            'last_name' => 'Johnson',
            'email' => 'robert.j@example.com',
            'phone' => '314-555-0103'
        ],
        [
            'first_name' => 'Mary',
            'last_name' => 'Williams',
            'email' => 'mary.w@example.com',
            'phone' => '314-555-0104'
        ],
        [
            'first_name' => 'Michael',
            'last_name' => 'Brown',
            'email' => 'michael.b@example.com',
            'phone' => '314-555-0105'
        ]
    ];

    $clientIds = [];
    foreach ($clients as $client) {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$client['email']]);
        $existing = $stmt->fetch();

        if ($existing) {
            $clientIds[] = $existing['id'];
            echo "  ⊘ {$client['first_name']} {$client['last_name']} already exists\n";
        } else {
            $stmt = $pdo->prepare("
                INSERT INTO users (first_name, last_name, email, phone, password_hash, role, email_verified, created_at)
                VALUES (?, ?, ?, ?, ?, 'client', 1, NOW())
            ");

            $stmt->execute([
                $client['first_name'],
                $client['last_name'],
                $client['email'],
                $client['phone'],
                password_hash('password123', PASSWORD_BCRYPT)
            ]);

            $clientIds[] = $pdo->lastInsertId();
            echo "  ✓ {$client['first_name']} {$client['last_name']} created\n";
        }
    }

    // ========================================================================
    // 3. Create Services
    // ========================================================================
    echo "\n🔧 Creating services...\n";

    $services = [
        ['name' => 'Lawn Mowing', 'description' => 'Standard lawn mowing service', 'price' => 85.00, 'duration' => 45],
        ['name' => 'Lawn Mowing & Edging', 'description' => 'Mowing with professional edging', 'price' => 110.00, 'duration' => 60],
        ['name' => 'Lawn Care Package', 'description' => 'Mowing, edging, and trimming', 'price' => 150.00, 'duration' => 90],
        ['name' => 'Fertilization', 'description' => 'Professional lawn fertilization', 'price' => 75.00, 'duration' => 30],
        ['name' => 'Aeration', 'description' => 'Lawn aeration service', 'price' => 120.00, 'duration' => 60],
        ['name' => 'Weed Control', 'description' => 'Weed control and prevention', 'price' => 65.00, 'duration' => 30]
    ];

    $serviceIds = [];
    foreach ($services as $service) {
        $stmt = $pdo->prepare("SELECT id FROM services WHERE name = ?");
        $stmt->execute([$service['name']]);
        $existing = $stmt->fetch();

        if ($existing) {
            $serviceIds[] = $existing['id'];
            echo "  ⊘ {$service['name']} already exists\n";
        } else {
            $stmt = $pdo->prepare("
                INSERT INTO services (name, description, base_price, duration_minutes, active, created_at)
                VALUES (?, ?, ?, ?, 1, NOW())
            ");

            $stmt->execute([
                $service['name'],
                $service['description'],
                $service['price'],
                $service['duration']
            ]);

            $serviceIds[] = $pdo->lastInsertId();
            echo "  ✓ {$service['name']} created (\${$service['price']})\n";
        }
    }

    // ========================================================================
    // 4. Create Properties with GPS Coordinates (St. Louis area)
    // ========================================================================
    echo "\n🏡 Creating properties...\n";

    $properties = [
        [
            'client_idx' => 0,
            'address' => '123 Maple Street',
            'city' => 'St. Louis',
            'state' => 'MO',
            'zip' => '63101',
            'latitude' => 38.6270,
            'longitude' => -90.1994,
            'lot_size' => '5000 sq ft'
        ],
        [
            'client_idx' => 1,
            'address' => '456 Oak Avenue',
            'city' => 'Clayton',
            'state' => 'MO',
            'zip' => '63105',
            'latitude' => 38.6400,
            'longitude' => -90.3250,
            'lot_size' => '7500 sq ft'
        ],
        [
            'client_idx' => 2,
            'address' => '789 Pine Drive',
            'city' => 'University City',
            'state' => 'MO',
            'zip' => '63130',
            'latitude' => 38.6560,
            'longitude' => -90.3400,
            'lot_size' => '6000 sq ft'
        ],
        [
            'client_idx' => 3,
            'address' => '321 Elm Court',
            'city' => 'Webster Groves',
            'state' => 'MO',
            'zip' => '63119',
            'latitude' => 38.5810,
            'longitude' => -90.3730,
            'lot_size' => '8000 sq ft'
        ],
        [
            'client_idx' => 4,
            'address' => '654 Cedar Lane',
            'city' => 'Kirkwood',
            'state' => 'MO',
            'zip' => '63122',
            'latitude' => 38.5830,
            'longitude' => -90.4070,
            'lot_size' => '5500 sq ft'
        ]
    ];

    $propertyIds = [];
    foreach ($properties as $property) {
        $userId = $clientIds[$property['client_idx']];

        $stmt = $pdo->prepare("SELECT id FROM properties WHERE user_id = ? AND address = ?");
        $stmt->execute([$userId, $property['address']]);
        $existing = $stmt->fetch();

        if ($existing) {
            $propertyIds[] = $existing['id'];
            echo "  ⊘ {$property['address']} already exists\n";
        } else {
            $stmt = $pdo->prepare("
                INSERT INTO properties (
                    user_id, address, city, state, zip_code,
                    latitude, longitude, created_at
                ) VALUES (?, ?, ?, ?, ?, ?, ?, NOW())
            ");

            $stmt->execute([
                $userId,
                $property['address'],
                $property['city'],
                $property['state'],
                $property['zip'],
                $property['latitude'],
                $property['longitude']
            ]);

            $propertyIds[] = $pdo->lastInsertId();
            echo "  ✓ {$property['address']}, {$property['city']} created\n";
        }
    }

    // ========================================================================
    // 5. Create Appointments for Today
    // ========================================================================
    echo "\n📅 Creating today's appointments...\n";

    $today = date('Y-m-d');
    $appointments = [
        [
            'property_idx' => 0,
            'service_idx' => 0, // Lawn Mowing
            'time' => '09:00:00',
            'special_instructions' => 'Gate code is 1234. Please edge along driveway.',
            'status' => 'confirmed'
        ],
        [
            'property_idx' => 1,
            'service_idx' => 1, // Mowing & Edging
            'time' => '10:30:00',
            'special_instructions' => 'Dog in backyard - please be careful.',
            'status' => 'confirmed'
        ],
        [
            'property_idx' => 2,
            'service_idx' => 2, // Lawn Care Package
            'time' => '13:00:00',
            'special_instructions' => 'Extra attention to front yard flower beds.',
            'status' => 'confirmed'
        ],
        [
            'property_idx' => 3,
            'service_idx' => 0, // Lawn Mowing
            'time' => '15:00:00',
            'special_instructions' => null,
            'status' => 'confirmed'
        ],
        [
            'property_idx' => 4,
            'service_idx' => 3, // Fertilization
            'time' => '16:30:00',
            'special_instructions' => 'Already mowed, just fertilize.',
            'status' => 'confirmed'
        ]
    ];

    $appointmentIds = [];
    foreach ($appointments as $apt) {
        $propertyId = $propertyIds[$apt['property_idx']];
        $serviceId = $serviceIds[$apt['service_idx']];

        // Get user_id from property
        $stmt = $pdo->prepare("SELECT user_id FROM properties WHERE id = ?");
        $stmt->execute([$propertyId]);
        $userId = $stmt->fetchColumn();

        $stmt = $pdo->prepare("
            SELECT id FROM appointments
            WHERE property_id = ? AND appointment_date = ? AND appointment_time = ?
        ");
        $stmt->execute([$propertyId, $today, $apt['time']]);
        $existing = $stmt->fetch();

        if ($existing) {
            $appointmentIds[] = $existing['id'];
            echo "  ⊘ Appointment at {$apt['time']} already exists\n";
        } else {
            $stmt = $pdo->prepare("
                INSERT INTO appointments (
                    user_id, property_id, service_id,
                    appointment_date, appointment_time,
                    status, notes,
                    created_at
                ) VALUES (?, ?, ?, ?, ?, ?, ?, NOW())
            ");

            $stmt->execute([
                $userId,
                $propertyId,
                $serviceId,
                $today,
                $apt['time'],
                $apt['status'],
                $apt['special_instructions']
            ]);

            $appointmentIds[] = $pdo->lastInsertId();
            echo "  ✓ Appointment created for {$apt['time']}\n";
        }
    }

    // ========================================================================
    // 6. Create Some Past Appointments with Invoices (for unpaid invoices screen)
    // ========================================================================
    echo "\n💰 Creating past appointments with invoices...\n";

    $yesterday = date('Y-m-d', strtotime('-1 day'));
    $lastWeek = date('Y-m-d', strtotime('-7 days'));

    $pastAppointments = [
        [
            'property_idx' => 0,
            'service_idx' => 0,
            'date' => $yesterday,
            'time' => '10:00:00',
            'payment_status' => 'unpaid'
        ],
        [
            'property_idx' => 1,
            'service_idx' => 1,
            'date' => $lastWeek,
            'time' => '14:00:00',
            'payment_status' => 'unpaid'
        ]
    ];

    foreach ($pastAppointments as $idx => $apt) {
        $propertyId = $propertyIds[$apt['property_idx']];
        $serviceId = $serviceIds[$apt['service_idx']];

        $stmt = $pdo->prepare("SELECT user_id FROM properties WHERE id = ?");
        $stmt->execute([$propertyId]);
        $userId = $stmt->fetchColumn();

        // Create appointment
        $stmt = $pdo->prepare("
            INSERT INTO appointments (
                user_id, property_id, service_id,
                appointment_date, appointment_time,
                status, created_at
            ) VALUES (?, ?, ?, ?, ?, 'completed', NOW())
        ");

        $stmt->execute([$userId, $propertyId, $serviceId, $apt['date'], $apt['time']]);
        $aptId = $pdo->lastInsertId();

        // Get service price
        $stmt = $pdo->prepare("SELECT base_price FROM services WHERE id = ?");
        $stmt->execute([$serviceId]);
        $price = $stmt->fetchColumn();

        // Create invoice
        $invoiceNumber = 'INV-' . date('Ymd', strtotime($apt['date'])) . '-' . str_pad($aptId, 4, '0', STR_PAD_LEFT);
        $dueDate = date('Y-m-d', strtotime($apt['date'] . ' +30 days'));

        $stmt = $pdo->prepare("
            INSERT INTO invoices (
                appointment_id, invoice_number, service_date,
                client_id, service_id,
                subtotal, total_amount,
                payment_terms, due_date, payment_status,
                created_by, created_at
            ) VALUES (?, ?, ?, ?, ?, ?, ?, 'net-30', ?, ?, 1, NOW())
        ");

        $stmt->execute([
            $aptId,
            $invoiceNumber,
            $apt['date'],
            $userId,
            $serviceId,
            $price,
            $price,
            $dueDate,
            $apt['payment_status']
        ]);

        echo "  ✓ Past appointment with invoice {$invoiceNumber} created\n";
    }

    // Commit all changes
    $pdo->commit();

    // ========================================================================
    // Summary
    // ========================================================================
    echo "\n";
    echo "╔════════════════════════════════════════════════════╗\n";
    echo "║  Seeding Complete!                                 ║\n";
    echo "╚════════════════════════════════════════════════════╝\n\n";

    echo "📊 Summary:\n";
    echo "  • Admin user: lawrence@example.com / Admin123!\n";
    echo "  • Clients: " . count($clientIds) . "\n";
    echo "  • Services: " . count($serviceIds) . "\n";
    echo "  • Properties: " . count($propertyIds) . " (with GPS coordinates)\n";
    echo "  • Today's appointments: " . count($appointmentIds) . "\n";
    echo "  • Past invoices: 2 (unpaid)\n\n";

    echo "✅ You can now test the mobile app!\n";
    echo "   URL: http://localhost:8000/mobile/\n";
    echo "   Login: lawrence@example.com / Admin123!\n\n";

} catch (Exception $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    echo "\n❌ Error: " . $e->getMessage() . "\n";
    echo "   File: " . $e->getFile() . "\n";
    echo "   Line: " . $e->getLine() . "\n\n";
    exit(1);
}
