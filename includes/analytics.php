<?php
/**
 * Analytics Tracking Functions
 * Lightweight page view tracking for the LJ Lawn Service website
 */

// Security check
if (!defined('LJ_LAWN_SERVICE')) {
    exit('Direct access to this file is not allowed.');
}

require_once __DIR__ . '/db.php';

/**
 * Track a page view
 *
 * @param string $page_path The URL path being viewed
 * @param string $page_title The page title
 * @return bool Success status
 */
function track_page_view($page_path, $page_title = '') {
    global $pdo;

    // Don't track admin pages or API calls
    if (strpos($page_path, '/admin') === 0 || strpos($page_path, '/api') === 0) {
        return false;
    }

    // Don't track bots
    $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? '';
    if (is_bot($user_agent)) {
        return false;
    }

    // Get or create session ID
    $session_id = get_analytics_session();

    // Parse device and browser info
    $device_type = detect_device_type($user_agent);
    $browser = detect_browser($user_agent);

    // Get referrer
    $referrer = $_SERVER['HTTP_REFERER'] ?? '';
    if (strlen($referrer) > 500) {
        $referrer = substr($referrer, 0, 500);
    }

    // Hash the IP for privacy (don't store raw IPs)
    $ip_hash = hash('sha256', ($_SERVER['REMOTE_ADDR'] ?? '') . date('Y-m'));

    try {
        $stmt = $pdo->prepare("
            INSERT INTO page_views (page_path, page_title, session_id, referrer, user_agent, device_type, browser, ip_hash, created_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())
        ");

        return $stmt->execute([
            $page_path,
            $page_title,
            $session_id,
            $referrer,
            substr($user_agent, 0, 500),
            $device_type,
            $browser,
            $ip_hash
        ]);
    } catch (PDOException $e) {
        error_log("Analytics tracking error: " . $e->getMessage());
        return false;
    }
}

/**
 * Get or create analytics session ID
 *
 * @return string Session ID
 */
function get_analytics_session() {
    $cookie_name = 'lj_analytics_session';

    if (isset($_COOKIE[$cookie_name])) {
        return $_COOKIE[$cookie_name];
    }

    // Generate new session ID
    $session_id = bin2hex(random_bytes(16));

    // If output already started (common when tracking from the footer), we can't set cookies.
    // Fall back to a deterministic per-day identifier so analytics still work without warnings.
    if (headers_sent()) {
        $ua = $_SERVER['HTTP_USER_AGENT'] ?? '';
        $ip = $_SERVER['REMOTE_ADDR'] ?? '';
        return substr(hash('sha256', $ip . '|' . $ua . '|' . date('Y-m-d')), 0, 64);
    }

    // Set cookie for 30 days
    setcookie($cookie_name, $session_id, [
        'expires' => time() + (30 * 24 * 60 * 60),
        'path' => '/',
        'secure' => isset($_SERVER['HTTPS']),
        'httponly' => true,
        'samesite' => 'Lax'
    ]);

    return $session_id;
}

/**
 * Detect device type from user agent
 *
 * @param string $user_agent
 * @return string 'mobile', 'tablet', or 'desktop'
 */
function detect_device_type($user_agent) {
    $user_agent = strtolower($user_agent);

    // Check for tablets first (they often contain mobile keywords too)
    $tablets = ['ipad', 'tablet', 'playbook', 'silk'];
    foreach ($tablets as $tablet) {
        if (strpos($user_agent, $tablet) !== false) {
            return 'tablet';
        }
    }

    // Check for mobile devices
    $mobiles = ['mobile', 'android', 'iphone', 'ipod', 'blackberry', 'windows phone', 'opera mini', 'opera mobi'];
    foreach ($mobiles as $mobile) {
        if (strpos($user_agent, $mobile) !== false) {
            return 'mobile';
        }
    }

    return 'desktop';
}

/**
 * Detect browser from user agent
 *
 * @param string $user_agent
 * @return string Browser name
 */
function detect_browser($user_agent) {
    $user_agent = strtolower($user_agent);

    if (strpos($user_agent, 'edg') !== false) {
        return 'Edge';
    } elseif (strpos($user_agent, 'opr') !== false || strpos($user_agent, 'opera') !== false) {
        return 'Opera';
    } elseif (strpos($user_agent, 'chrome') !== false) {
        return 'Chrome';
    } elseif (strpos($user_agent, 'safari') !== false) {
        return 'Safari';
    } elseif (strpos($user_agent, 'firefox') !== false) {
        return 'Firefox';
    } elseif (strpos($user_agent, 'msie') !== false || strpos($user_agent, 'trident') !== false) {
        return 'Internet Explorer';
    }

    return 'Other';
}

/**
 * Check if user agent is a bot
 *
 * @param string $user_agent
 * @return bool
 */
function is_bot($user_agent) {
    $user_agent = strtolower($user_agent);

    $bots = [
        'googlebot', 'bingbot', 'slurp', 'duckduckbot', 'baiduspider',
        'yandexbot', 'sogou', 'exabot', 'facebookexternalhit', 'facebot',
        'ia_archiver', 'crawler', 'spider', 'bot', 'crawl', 'curl',
        'wget', 'python', 'java', 'perl', 'ruby', 'headless'
    ];

    foreach ($bots as $bot) {
        if (strpos($user_agent, $bot) !== false) {
            return true;
        }
    }

    return false;
}

/**
 * Parse referrer source into category
 *
 * @param string $referrer
 * @return string Source category
 */
function parse_referrer_source($referrer) {
    if (empty($referrer)) {
        return 'Direct';
    }

    $referrer = strtolower($referrer);

    // Search engines
    $search_engines = ['google', 'bing', 'yahoo', 'duckduckgo', 'baidu', 'yandex'];
    foreach ($search_engines as $engine) {
        if (strpos($referrer, $engine) !== false) {
            return 'Search';
        }
    }

    // Social media
    $social = ['facebook', 'twitter', 'instagram', 'linkedin', 'pinterest', 'youtube', 'tiktok', 'reddit'];
    foreach ($social as $platform) {
        if (strpos($referrer, $platform) !== false) {
            return 'Social';
        }
    }

    // Check if it's internal (same domain)
    $site_domain = $_SERVER['HTTP_HOST'] ?? '';
    if (!empty($site_domain) && strpos($referrer, $site_domain) !== false) {
        return 'Internal';
    }

    return 'Referral';
}

/**
 * Get analytics summary for a date range
 *
 * @param string $start_date
 * @param string $end_date
 * @return array
 */
function get_analytics_summary($start_date, $end_date) {
    global $pdo;

    try {
        // Total page views
        $stmt = $pdo->prepare("
            SELECT COUNT(*) as total_views
            FROM page_views
            WHERE created_at BETWEEN ? AND ?
        ");
        $stmt->execute([$start_date . ' 00:00:00', $end_date . ' 23:59:59']);
        $total_views = $stmt->fetch(PDO::FETCH_ASSOC)['total_views'];

        // Unique visitors (by session)
        $stmt = $pdo->prepare("
            SELECT COUNT(DISTINCT session_id) as unique_visitors
            FROM page_views
            WHERE created_at BETWEEN ? AND ?
        ");
        $stmt->execute([$start_date . ' 00:00:00', $end_date . ' 23:59:59']);
        $unique_visitors = $stmt->fetch(PDO::FETCH_ASSOC)['unique_visitors'];

        // Pages per visit
        $pages_per_visit = $unique_visitors > 0 ? round($total_views / $unique_visitors, 1) : 0;

        return [
            'total_views' => $total_views,
            'unique_visitors' => $unique_visitors,
            'pages_per_visit' => $pages_per_visit
        ];
    } catch (PDOException $e) {
        error_log("Analytics summary error: " . $e->getMessage());
        return [
            'total_views' => 0,
            'unique_visitors' => 0,
            'pages_per_visit' => 0
        ];
    }
}

/**
 * Get page views by page
 *
 * @param string $start_date
 * @param string $end_date
 * @param int $limit
 * @return array
 */
function get_views_by_page($start_date, $end_date, $limit = 10) {
    global $pdo;

    try {
        $stmt = $pdo->prepare("
            SELECT page_path, page_title, COUNT(*) as views
            FROM page_views
            WHERE created_at BETWEEN ? AND ?
            GROUP BY page_path, page_title
            ORDER BY views DESC
            LIMIT ?
        ");
        $stmt->execute([$start_date . ' 00:00:00', $end_date . ' 23:59:59', $limit]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Analytics views by page error: " . $e->getMessage());
        return [];
    }
}

/**
 * Get views by device type
 *
 * @param string $start_date
 * @param string $end_date
 * @return array
 */
function get_views_by_device($start_date, $end_date) {
    global $pdo;

    try {
        $stmt = $pdo->prepare("
            SELECT device_type, COUNT(*) as views
            FROM page_views
            WHERE created_at BETWEEN ? AND ?
            GROUP BY device_type
            ORDER BY views DESC
        ");
        $stmt->execute([$start_date . ' 00:00:00', $end_date . ' 23:59:59']);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Analytics views by device error: " . $e->getMessage());
        return [];
    }
}

/**
 * Get views by browser
 *
 * @param string $start_date
 * @param string $end_date
 * @return array
 */
function get_views_by_browser($start_date, $end_date) {
    global $pdo;

    try {
        $stmt = $pdo->prepare("
            SELECT browser, COUNT(*) as views
            FROM page_views
            WHERE created_at BETWEEN ? AND ?
            GROUP BY browser
            ORDER BY views DESC
        ");
        $stmt->execute([$start_date . ' 00:00:00', $end_date . ' 23:59:59']);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Analytics views by browser error: " . $e->getMessage());
        return [];
    }
}

/**
 * Get views by referrer source
 *
 * @param string $start_date
 * @param string $end_date
 * @return array
 */
function get_views_by_source($start_date, $end_date) {
    global $pdo;

    try {
        $stmt = $pdo->prepare("
            SELECT referrer
            FROM page_views
            WHERE created_at BETWEEN ? AND ?
        ");
        $stmt->execute([$start_date . ' 00:00:00', $end_date . ' 23:59:59']);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $sources = [];
        foreach ($rows as $row) {
            $source = parse_referrer_source($row['referrer']);
            if (!isset($sources[$source])) {
                $sources[$source] = 0;
            }
            $sources[$source]++;
        }

        // Sort by count
        arsort($sources);

        // Convert to array format
        $result = [];
        foreach ($sources as $source => $count) {
            $result[] = ['source' => $source, 'views' => $count];
        }

        return $result;
    } catch (PDOException $e) {
        error_log("Analytics views by source error: " . $e->getMessage());
        return [];
    }
}

/**
 * Get daily views for a date range (for charts)
 *
 * @param string $start_date
 * @param string $end_date
 * @return array
 */
function get_daily_views($start_date, $end_date) {
    global $pdo;

    try {
        $stmt = $pdo->prepare("
            SELECT DATE(created_at) as date, COUNT(*) as views, COUNT(DISTINCT session_id) as visitors
            FROM page_views
            WHERE created_at BETWEEN ? AND ?
            GROUP BY DATE(created_at)
            ORDER BY date ASC
        ");
        $stmt->execute([$start_date . ' 00:00:00', $end_date . ' 23:59:59']);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Analytics daily views error: " . $e->getMessage());
        return [];
    }
}

/**
 * Get hourly views for today (for charts)
 *
 * @return array
 */
function get_hourly_views_today() {
    global $pdo;

    try {
        $stmt = $pdo->prepare("
            SELECT HOUR(created_at) as hour, COUNT(*) as views
            FROM page_views
            WHERE DATE(created_at) = CURDATE()
            GROUP BY HOUR(created_at)
            ORDER BY hour ASC
        ");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Analytics hourly views error: " . $e->getMessage());
        return [];
    }
}
