<?php /* Template Name: About */ get_header(); ?>
<main class="about-page membership-page">

<?php set_query_var('hero_title', 'About Us'); ?>
<?php set_query_var('hero_image', '/assets/images/hero-history.jpg'); ?>
<?php set_query_var('hero_hide_buttons', true); ?>
<?php get_template_part('templates/hero') ?>
<!-- <?php get_template_part('templates/history-text') ?> -->
<?php get_template_part('templates/timeline') ?>
<div class="membership-title-container locations-border-box">
    <div class="border-box">
        <h2 class="membership-title">need to know's</h2>
    </div>
    <div class="border-box"></div>
    <div class="border-box"></div>
</div>
<?php get_template_part('templates/aboutinfo') ?>
<div class="membership-title-container locations-border-box">
        <h2 class="membership-title">GET ACCESS TO ALL four of OUR CLUBS</h2>
    </div>
</div>
<?php get_template_part('templates/allclubs') ?>
<?php get_template_part('templates/map') ?>
<?php get_template_part('templates/social-cta') ?>

</main>

<?php get_footer(); ?>