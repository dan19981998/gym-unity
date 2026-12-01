<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">

  <link rel="stylesheet" href="<?php echo esc_url(get_template_directory_uri()); ?>/assets/min/min.css?v=<?php echo filemtime(get_template_directory() . '/assets/min/min.css'); ?>">
  <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />

  <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>

  <?php if (is_front_page()) : ?>
  <div class="announcement-bar">
    <p>Book a free guided tour &amp; taster session at any of our 4 clubss. <a href="#" class="request-tour-btn">Request now &rarr;</a></p>
  </div>
  <?php endif; ?>

  <header class="site-header">
    <div class="site-header__inner">
      <a href="<?php echo esc_url(home_url('/')); ?>" class="site-logo">
        <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/logo.png" alt="Logo" loading="lazy">
      </a>

      <button class="nav-toggle" aria-label="Open Menu">
        <span></span>
        <span></span>
        <span></span>
      </button>

      <nav class="primary-nav" aria-label="Primary Navigation">
        <?php
          wp_nav_menu([
            'menu'        => 'Main',
            'container'   => false,
            'menu_id'     => 'menu-main',
            'menu_class'  => '',
            'fallback_cb' => false,
            'depth'       => 3,
          ]);
        ?>

        <div class="mobile-nav-cta-container">
          <div class="text-scroll">
            <p>
              <span>15 years of building community</span>
              <span>4 clubs 1 membership</span>
              <span>15 years of building community</span>
              <span>4 clubs 1 membership</span>
              <span>15 years of building community</span>
              <span>4 clubs 1 membership</span>
              <span>15 years of building community</span>
              <span>4 clubs 1 membership</span>
              <span>15 years of building community</span>
              <span>4 clubs 1 membership</span>
              <span>15 years of building community</span>
              <span>4 clubs 1 membership</span>
            </p>
          </div>

          <div class="mobile-nav-cta">
            <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/logo-white.png" alt="Logo" loading="lazy">
            <h2>follow us on social media</h2>
            <p>Keep up to date with all four clubs and marketing news through our Instagram.</p>
            <a href="https://www.instagram.com/gymunity_/" target="_blank" rel="noopener noreferrer" class="mobile-nav-cta__btn">FOLLOW US</a>
          </div>
        </div>
      </nav>
    </div>
  </header>