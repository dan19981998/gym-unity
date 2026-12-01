<?php /* Template Name: Home Page */ get_header(); ?>
<main>

<?php get_template_part('templates/hero') ?>  
<div class="membership-container">
<?php get_template_part('templates/choosePlan') ?>
<?php get_template_part('templates/tour-cta') ?>
<?php get_template_part('templates/dailypassesplan') ?>
</div>
<?php get_template_part('templates/locations') ?>
<?php get_template_part('templates/text-scroll') ?>
<?php get_template_part('templates/map') ?>
<?php get_template_part('templates/stats') ?>
<?php get_template_part('templates/timeline') ?>
<?php get_template_part('templates/social-cta') ?>
</main>

<?php get_footer(); ?>