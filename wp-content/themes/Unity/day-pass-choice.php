<?php
/*
Template Name: Day Pass Flow
*/
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

$flow_site = '';
if (!empty($_GET['site'])) {
    $flow_site = sanitize_text_field(wp_unslash($_GET['site']));
} elseif (!empty($_GET['=site'])) {
    $flow_site = sanitize_text_field(wp_unslash($_GET['=site']));
}

$sign_up_url = home_url('/sign-up-flow/');
$day_pass_url = home_url('/daily-passes/');
if ($flow_site !== '') {
    $sign_up_url = add_query_arg('site', $flow_site, $sign_up_url);
    $day_pass_url = add_query_arg('site', $flow_site, $day_pass_url);
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title><?php bloginfo('name'); ?> | Day Pass Flow</title>
    <?php wp_head(); ?>
    <style>
        @font-face {
            font-family: 'Futura-Condensed-Extra-Bold';
            src: url('<?php echo esc_url(get_template_directory_uri()); ?>/assets/fonts/Futura-Condensed-Extra-Bold.otf') format('opentype');
            font-weight: 700;
            font-style: normal;
            font-display: swap;
        }

        :root {
            --bg: #07131f;
            --panel: rgba(7, 18, 27, 0.6);
            --panel-border: rgba(255, 255, 255, 0.18);
            --text: #f2f7fb;
            --muted: #dfeaf4;
            --primary: #004BA6;
            --primary-dark: #003d8a;
            --button-text: #051722;
        }

        * { box-sizing: border-box; }

        html, body {
            margin: 0;
            width: 100%;
            min-height: 100%;
            font-family: Arial, Helvetica, sans-serif;
            background: #07131f;
            color: var(--text);
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .flow-page {
            position: relative;
            width: 100%;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            background: #07131f;
        }

        .flow-page:after {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-repeat: repeat;
            pointer-events: none;
            z-index: 99999;
            opacity: 0.4;
            background-image: url('https://gymunity.co.uk/wp-content/themes/Unity/assets/images/Noise-Overlay.png');
        }

        .flow-page__video {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .flow-page__overlay {
            position: absolute;
            inset: 0;
            background: rgba(3, 10, 15, 0.58);
        }

        .flow-page__logo {
            position: absolute;
            top: 28px;
            left: 32px;
            z-index: 2;
        }

        .flow-page__logo img {
            display: block;
            width: auto;
            height: 48px;
        }

        .flow-page__content {
            position: relative;
            z-index: 1;
            width: min(980px, 100%);
            padding: 40px 24px;
            text-align: center;
        }

        .flow-page__options {
            display: flex;
            justify-content: space-between;
            align-items: stretch;
            gap: 18px;
            flex-wrap: wrap;
            position: relative;
            z-index: 1;
            flex-direction: row;
        }

        .flow-option {
            display: flex;
            align-items: stretch;
            justify-content: center;
            width: min(420px, 100%);
            min-height: 240px;
            padding: 0;
            border-radius: 0;
            text-decoration: none;
            transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
            border: 1px solid rgba(0,0,0,0.12);
            background: #f2f2f2d6;;
            color: #000000;
            box-sizing: border-box;
            height: 100%;
        }

        .flow-option:hover,
        .flow-option:focus {
            transform: translateY(-2px);
            box-shadow: 0 18px 36px rgba(0, 0, 0, 0.18);
        }

        .flow-option__inner {
            display: flex;
            flex-direction: column;
            width: 100%;
            padding: 20px 26px 10px;
            text-align: left;
            justify-content: space-between;
            min-height: 100%;
        }

        .flow-option__copy {
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .flow-option__label {
            margin: 0;
            font-family: 'Futura-Condensed-Extra-Bold', sans-serif;
            font-size: clamp(32px, 2vw, 36px);
            line-height: 1.1;
            letter-spacing: -0.05em;
            text-transform: uppercase;
            color: #000000;
            font-weight: 700;
        }

        .flow-option__text {
            margin: 14px 0 0;
            font-family: 'body', sans-serif;
            font-size: clamp(15px, 1.3vw, 18px);
            line-height: 1.45;
            color: #111111;
        }

        .flow-option__button {
               display: block;
    width: 100%;
    margin-top: 0px;
    margin-bottom: 18px;
    padding: 13px 20px;
    background: var(--primary);
    color: #ffffff;
    text-align: center;
    text-transform: uppercase;
    font-family: 'Futura-Condensed-Extra-Bold', sans-serif;
    font-size: clamp(18px, 1.6vw, 24px);
    letter-spacing: -0.04em;
    line-height: 1;
    box-sizing: border-box;
    font-weight: 700;
        }

        @media only screen and (min-width: 768px) and (max-width: 1366px) and (orientation: landscape) {
            .flow-page__content {
                padding: 30px 20px;
            }

            .flow-option {
                width: min(460px, 100%);
            }
        }
    </style>
</head>
<body>
    <main class="flow-page" aria-label="Choose access type">
        <a href="<?php echo esc_url(home_url('/')); ?>" class="flow-page__logo" aria-label="Home">
            <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/logo-white.png" alt="Gym Unity">
        </a>
        <video class="flow-page__video" autoplay muted loop playsinline webkit-playsinline preload="none" poster="<?php echo function_exists('get_template_directory_uri') ? esc_url(get_template_directory_uri()) . '/assets/images/hero-compressed.jpg' : ''; ?>">
            <source src="<?php echo function_exists('get_template_directory_uri') ? esc_url(get_template_directory_uri()) . '/assets/images/hero.mp4' : ''; ?>" type="video/mp4">
        </video>
        <div class="flow-page__overlay"></div>

        <div class="flow-page__content">
            <div class="flow-page__options">
                <a href="<?php echo esc_url($sign_up_url); ?>" class="flow-option flow-option--secondary" aria-label="Go to sign up">
                    <div class="flow-option__inner">
                        <div class="flow-option__copy">
                            <p class="flow-option__label">Sign Up</p>
                            <p class="flow-option__text">Select this option to sign up as a member to Gym Unity. You will be asked to provide the necessary details to continue.</p>
                        </div>
                        <span class="flow-option__button">Select</span>
                    </div>
                </a>

                <a href="<?php echo esc_url($day_pass_url); ?>" class="flow-option flow-option--primary" aria-label="Go to day pass">
                    <div class="flow-option__inner">
                        <div class="flow-option__copy">
                            <p class="flow-option__label">Day Pass</p>
                            <p class="flow-option__text">Select this option to purchase a flexi-pass, whether you require a day, week or month pass.</p>
                        </div>
                        <span class="flow-option__button">Select</span>
                    </div>
                </a>
            </div>
        </div>
    </main>

    <?php wp_footer(); ?>
</body>
</html>
