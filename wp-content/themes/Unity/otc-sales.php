<?php
/*
Template Name: OTC Sales Portal
*/

// Start session for standalone login if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/otc-sales-db.php';

// Handle logout
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    unset($_SESSION['unity_otc_authenticated']);
    header('Location: ' . strtok($_SERVER['REQUEST_URI'], '?'));
    exit;
}

// Check authorization:
// 1. Is user logged in as WordPress Admin?
$is_wp_admin = function_exists('current_user_can') && current_user_can('manage_options');

// 2. Or is user authenticated via standalone session?
$is_session_auth = !empty($_SESSION['unity_otc_authenticated']);

// Define password (can be customized via GU_OTC_PASSWORD constant in wp-config.php)
$portal_password = defined('GU_OTC_PASSWORD') ? GU_OTC_PASSWORD : 'unity2026';

// Handle login submission
$login_error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['otc_password'])) {
    $entered = trim($_POST['otc_password']);
    if ($entered === $portal_password) {
        $_SESSION['unity_otc_authenticated'] = true;
        $is_session_auth = true;
    } else {
        $login_error = 'Incorrect passcode. Please try again.';
    }
}

$is_authorized = $is_wp_admin || $is_session_auth;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gym Unity | OTC Sales Database</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            background: #f0f0f1;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen-Sans, Ubuntu, Cantarell, "Helvetica Neue", sans-serif;
            color: #1d2327;
        }
        .otc-login-wrap {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            box-sizing: border-box;
            background: #07131f;
        }
        .otc-login-card {
            background: #fff;
            border-radius: 8px;
            padding: 36px 32px;
            max-width: 380px;
            width: 100%;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            text-align: center;
        }
        .otc-login-logo {
            font-size: 20px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #07131f;
            margin-bottom: 6px;
        }
        .otc-login-sub {
            font-size: 13px;
            color: #646970;
            margin-bottom: 24px;
        }
        .otc-login-field {
            margin-bottom: 18px;
            text-align: left;
        }
        .otc-login-field label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 6px;
            color: #2c3338;
            text-transform: uppercase;
        }
        .otc-login-input {
            width: 100%;
            padding: 12px 14px;
            font-size: 15px;
            border: 1px solid #8c8f94;
            border-radius: 4px;
            box-sizing: border-box;
        }
        .otc-login-input:focus {
            outline: none;
            border-color: #004BA6;
            box-shadow: 0 0 0 1px #004BA6;
        }
        .otc-login-btn {
            width: 100%;
            background: #004BA6;
            color: #fff;
            border: none;
            padding: 12px;
            font-size: 14px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-radius: 4px;
            cursor: pointer;
            transition: background 0.2s;
        }
        .otc-login-btn:hover {
            background: #00387b;
        }
        .otc-login-error {
            background: #fcf0f1;
            border-left: 3px solid #d63638;
            color: #d63638;
            padding: 10px 12px;
            font-size: 13px;
            margin-bottom: 16px;
            text-align: left;
        }
        .otc-top-bar {
            background: #111;
            color: #fff;
            padding: 10px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 12px;
        }
        .otc-top-bar a {
            color: #fff;
            text-decoration: underline;
        }
    </style>
</head>
<body>

<?php if (!$is_authorized): ?>
    <div class="otc-login-wrap">
        <div class="otc-login-card">
            <div class="otc-login-logo">⚡ Gym Unity</div>
            <div class="otc-login-sub">OTC Sales Portal Login</div>

            <?php if (!empty($login_error)): ?>
                <div class="otc-login-error"><?php echo esc_html($login_error); ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="otc-login-field">
                    <label for="otc_password">Passcode</label>
                    <input type="password" id="otc_password" name="otc_password" class="otc-login-input" placeholder="Enter portal passcode" required autofocus>
                </div>
                <button type="submit" class="otc-login-btn">Log In</button>
            </form>
        </div>
    </div>
<?php else: ?>
    <div class="otc-top-bar">
        <span>Logged in as <strong><?php echo $is_wp_admin ? 'WordPress Admin' : 'Portal Manager'; ?></strong></span>
        <div>
            <?php if ($is_wp_admin): ?>
                <a href="<?php echo esc_url(admin_url()); ?>" style="margin-right:14px;">Go to WP Admin &rarr;</a>
            <?php endif; ?>
            <a href="?action=logout">Log Out</a>
        </div>
    </div>

    <?php unity_render_otc_dashboard_html(true); ?>
<?php endif; ?>

</body>
</html>
