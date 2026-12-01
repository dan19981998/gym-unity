<?php /* Template Name: Fradley Page */ get_header(); ?>
<main class="membership-page locations-page">

<?php set_query_var('hero_title', 'Fradley'); ?>
<?php get_template_part('templates/hero') ?>  
<div class="membership-title-container locations-border-box">
    <div class="border-box">
        <?php set_query_var('single_gym', 'Fradley'); ?>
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
        'heading' => 'Modern Cardio Training Zone',
        'text' => 'Boost your fitness with a dedicated cardio space fitted with high-quality treadmills, bikes, and rowing machines. Located in the West Midlands, our Fradley gym offers the perfect setup to improve endurance, burn calories, and keep your workouts engaging.'
    ),
    array(
        'image' => '/assets/images/locationslidehow2.png',
        'heading' => 'High-Energy Group Fitness Classes',
        'text' => 'Stay motivated with a wide range of instructor-led fitness classes suitable for all abilities. At our Fradley gym, you’ll find everything from high-intensity sessions to strength and conditioning classes, all designed to keep your routine fresh and engaging.'
    ),
    array(
        'image' => '/assets/images/locationslidehow3.png',
        'heading' => 'Dedicated Boxing & Combat Training Area',
        'text' => 'Take your training up a level with a fully equipped boxing zone featuring punch bags and a professional-standard ring. Our Fradley facility gives you the space to build power, improve technique, and add a new dimension to your workouts.'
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