<?php /* Template Name: Lichfield Page */ get_header(); ?>
<main class="membership-page locations-page">

<?php set_query_var('hero_title', 'Lichfield'); ?>
<?php get_template_part('templates/hero') ?>  
<div class="membership-title-container locations-border-box">
    <div class="border-box">
        <?php set_query_var('single_gym', 'Lichfield'); ?>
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
        'heading' => 'State of the Art Equipment',
        'text' => 'Train with the latest equipment from top brands like Hammer Strength, Life Fitness and Nautilus, designed to help you reach your goals faster. Our Lichfield club is fully kitted out for strength, cardio and functional training. '
    ),
    array(
        'image' => '/assets/images/locationslidehow2.png',
        'heading' => 'Wide Range of Group Fitness Classes',
        'text' => 'Stay motivated and see real results with a variety of expert-led group fitness classes designed for all levels. From high-intensity HIIT to strength, cardio, and functional sessions, our Lichfield gym offers a supportive and energetic environment to help you stay consistent and reach your goals faster.'
    ),
    array(
        'image' => '/assets/images/locationslidehow3.png',
        'heading' => 'Expert Personal Training Support',
        'text' => 'Take your training to the next level with dedicated personal trainers who are focused on your progress. Based in the West Midlands, our experienced coaches provide tailored workout plans, accountability, and expert guidance to help you build confidence, stay consistent, and get real, lasting results.'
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