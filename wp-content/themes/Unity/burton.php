<?php /* Template Name: Burton Page */ get_header(); ?>
<main class="membership-page locations-page">

<?php set_query_var('hero_title', 'Burton'); ?>
<?php get_template_part('templates/hero') ?>  
<div class="membership-title-container locations-border-box">
    <div class="border-box">
        <?php set_query_var('single_gym', 'Burton'); ?>
    </div>
    <div class="border-box"></div>
    <div class="border-box"></div>
</div>

<?php get_template_part('templates/map') ?>
<div class="membership-title-container locations-border-box">
    <div class="border-box"></div>
    <div class="border-box"></div>
    <div class="border-box"></div>
</div>
<?php set_query_var('slideshow_slides', array(
    array(
        'image' => '/assets/images/locationslidehow1.png',
        'heading' => 'Comprehensive Strength Training Setup',
        'text' => 'Build muscle and increase strength with a well-equipped weights area designed for all experience levels. Our Burton gym features a wide selection of free weights, resistance machines, and lifting stations to support structured and progressive training.'
    ),
    array(
        'image' => '/assets/images/locationslidehow2.png',
        'heading' => 'Versatile Functional Training Zone',
        'text' => 'Take your workouts beyond the basics with a flexible functional training space designed for movement and conditioning. Gym Unity Burton provides the perfect environment for circuits, bodyweight training, and mobility-focused sessions.'
    ),
    array(
        'image' => '/assets/images/locationslidehow3.png',
        'heading' => 'Dedicated Personal Training Support',
        'text' => 'Get more from your workouts with expert personal trainers who are focused on your progress. Our Burton gym offers tailored coaching, structured plans, and ongoing support to help you stay on track and build confidence in your training.'
    )
)); ?>
<?php get_template_part('templates/location-slideshow') ?>
<div class="membership-title-container locations-border-box">
    <div class="border-box">
        <h2 class="membership-title">FOUR LOCATIONS ONE MEMBERSHIP</h2>
    </div>
    <div class="border-box"></div>
    <div class="border-box"></div>
</div>
<div class="membership-container">
<?php get_template_part('templates/choosePlan') ?>
</div>
<?php get_template_part('templates/social-cta') ?>
</main>

<?php get_footer(); ?>