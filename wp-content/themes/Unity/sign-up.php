<?php
/*
Template Name: Sign Up Placeholder
*/
get_header();
?>

<style>
    body.page-id-9677,
    .page-id-9677 {
        height: 100vh;
        overflow: hidden;
    }

    .page-id-9677 .membership-page {
        position: relative;
        min-height: 100vh;
        height: 100vh;
        overflow: hidden;
        background: #07131f;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .page-id-9677 .membership-page__video {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        filter: brightness(0.55) saturate(0.9);
    }

    .page-id-9677 .membership-page__overlay {
        position: absolute;
        inset: 0;
        background: rgba(3, 10, 15, 0.58);
    }

    .page-id-9677 .site-header {
        display:none;
    }

    .page-id-9677 .membership-container {
        background-color:transparent;
        margin: 0 40px!important;
        width: min(1200px, calc(100% - 80px));
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .page-id-9677 .membership-page .membership-wrapper {
        justify-content: center;
    }

    .page-id-9677 .membership-title {
        color:white;
    }

    .page-id-9677 footer  {
        display:none;
    }

    .page-id-9677 .membership-title-container  {
        margin-top: -85px!important;
    }

    .page-id-9677 .membership-page .membership-container,
    .page-id-9677 .membership-page .membership-title-container,
    .page-id-9677 .membership-page .membership-wrapper,
    .page-id-9677 .membership-page .membership-card,
    .page-id-9677 .membership-page .membership-card * {
        position: relative;
        z-index: 1;
    }

    .page-id-9677 .back-button {
        position: absolute;
        top: 26px;
        left: 26px;
        z-index: 2;
        width: 46px;
        height: 46px;
        border-radius: 50%;
        border: 2px solid rgba(255, 255, 255, 0.9);
        background: rgba(255, 255, 255, 0.08);
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        font-size: 26px;
        line-height: 1;
        font-weight: 700;
        backdrop-filter: blur(6px);
    }

    .page-id-9677 .back-button:before {
           content: '\2039';
    transform: translateX(-1px);
    font-size: 48px;
    line-height: 9;
    padding-bottom: 7px;
    }

    .page-id-9677 .back-button:hover {
        background: rgba(255, 255, 255, 0.15);
    }

    .page-id-9677 .membership-page:after,
    .page-id-9677:after {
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
</style>

<div class="page-id-9677">
    <main class="membership-page">
        <video class="membership-page__video" autoplay muted loop playsinline webkit-playsinline preload="none" poster="<?php echo function_exists('get_template_directory_uri') ? esc_url(get_template_directory_uri()) . '/assets/images/hero-compressed.jpg' : ''; ?>">
            <source src="<?php echo function_exists('get_template_directory_uri') ? esc_url(get_template_directory_uri()) . '/assets/images/hero.mp4' : ''; ?>" type="video/mp4">
        </video>
        <div class="membership-page__overlay"></div>

        <div class="membership-container">
            <?php get_template_part('templates/choosePlan'); ?>
        </div>
    </main>
</div>

<?php get_footer(); ?>
