<?php /* Template Name: Locations */ get_header(); ?>
<main class="membership-page locations-page">

<?php set_query_var('hero_title', 'Locations'); ?>
<?php get_template_part('templates/hero') ?>  
<div class="membership-title-container"></div>
<?php get_template_part('templates/map') ?>
<?php get_template_part('templates/social-cta') ?>

</main>

<?php get_footer(); ?>