<?php /* Template Name: Tamworth Page */ get_header(); ?>
<main class="membership-page locations-page">

<?php set_query_var('hero_title', 'Tamworth'); ?>
<?php get_template_part('templates/hero') ?>  
<div class="membership-title-container locations-border-box">
    <div class="border-box">
        <?php set_query_var('single_gym', 'Tamworth'); ?>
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
        'heading' => 'Supportive Community Atmosphere',
        'text' => 'Be part of a gym that feels welcoming, motivating, and driven. At our Tamworth location, you’ll find a strong community of like-minded members who create a positive environment where everyone feels encouraged and supported.'
    ),
    array(
        'image' => '/assets/images/locationslidehow2.png',
        'heading' => 'Cutting-Edge Gym Equipment',
        'text' => 'Train with confidence using state-of-the-art equipment from leading fitness brands, designed for performance and durability. Based in the West Midlands, our Tamworth facility is kitted out with the latest machines to help you train efficiently and comfortably.'
    ),
    array(
        'image' => '/assets/images/locationslidehow3.png',
        'heading' => 'Advanced Strength & Training Areas',
        'text' => 'Take your workouts further with a fully equipped strength zone built for progression. Our Tamworth gym features a wide range of free weights, resistance machines, and lifting platforms to support everything from beginner training to advanced strength work.'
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