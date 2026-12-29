<?php
if (!defined('LJ_LAWN_SERVICE')) exit;
// Load integration settings from database (with fallback to config constants)
require_once __DIR__ . '/../settings.php';
$_footer_tawk_id = get_setting('tawk_to_widget_id', defined('TAWK_TO_WIDGET_ID') ? TAWK_TO_WIDGET_ID : '');
$_footer_ga_id = get_setting('google_analytics_id', defined('GOOGLE_ANALYTICS_ID') ? GOOGLE_ANALYTICS_ID : '');
?>

<!-- Tawk.to Live Chat Widget -->
<?php if (!empty($_footer_tawk_id)): ?>
<script type="text/javascript">
    var Tawk_API = Tawk_API || {};
    var Tawk_LoadStart = new Date();

    <?php if (function_exists('is_logged_in') && is_logged_in()): ?>
    // Set visitor information if user is logged in
    <?php
    $user = get_current_user_data();
    if ($user):
    ?>
    Tawk_API.visitor = <?= json_encode([
        'name' => $user['first_name'] . ' ' . $user['last_name'],
        'email' => $user['email'],
    ], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    <?php endif; ?>
    <?php endif; ?>

    (function() {
        var s1 = document.createElement("script"), s0 = document.getElementsByTagName("script")[0];
        s1.async = true;
        s1.src = 'https://embed.tawk.to/<?php echo htmlspecialchars($_footer_tawk_id); ?>/default';
        s1.charset = 'UTF-8';
        s1.setAttribute('crossorigin', '*');
        s0.parentNode.insertBefore(s1, s0);
    })();
</script>
<?php endif; ?>

<!-- Google Analytics 4 -->
<?php if (!empty($_footer_ga_id)): ?>
<script async src="https://www.googletagmanager.com/gtag/js?id=<?php echo htmlspecialchars($_footer_ga_id); ?>"></script>
<script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());
    gtag('config', '<?php echo htmlspecialchars($_footer_ga_id); ?>');
</script>
<?php endif; ?>
