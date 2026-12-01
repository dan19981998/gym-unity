<?php /* Template Name: Membership */ get_header(); ?>
<main class="membership-page">
<?php set_query_var('hero_title', 'Memberships'); ?>
<?php get_template_part('templates/hero') ?>  
<?php get_template_part('templates/stats') ?>
<div class="membership-container">
<?php get_template_part('templates/choosePlan') ?>
</div>
<div class="membership-title-container locations-border-box">
    <div class="border-box"></div>
    <div class="border-box"></div>
    <div class="border-box"></div>
</div>
<?php get_template_part('templates/map') ?>
<div class="membership-title-container locations-border-box ">
    <div class="border-box">
        <h2 class="membership-title">try us out before comitting</h2>
    </div>
    <div class="border-box"></div>
    <div class="border-box"></div>
</div>
<div class="membership-container">
<?php get_template_part('templates/dailypassesplan') ?>
</div>

<?php get_template_part('templates/social-cta') ?>
</main>

<?php get_footer(); ?>