<?php
$slideshow_slides = get_query_var('slideshow_slides', array(
    array(
        'image' => '/assets/images/Lichfield.jpg',
        'heading' => 'State of the Art Equipment',
        'text' => 'Train with the latest equipment from top brands, designed to help you reach your goals faster.'
    ),
    array(
        'image' => '/assets/images/dailypass.jpg',
        'heading' => 'Expert Personal Trainers',
        'text' => 'Our certified trainers are here to guide you every step of the way with tailored programmes.'
    ),
    array(
        'image' => '/assets/images/social-bk-image.jpg',
        'heading' => 'Classes for Everyone',
        'text' => 'From HIIT to yoga, we offer a wide range of classes to suit every fitness level.'
    )
));
?>
<section class="location-slideshow">
    <img class="location-slideshow__logo" src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/logo-white.png" alt="Unity">
    <?php foreach ($slideshow_slides as $i => $slide) : ?>
    <div class="location-slideshow__slide<?php echo $i === 0 ? ' active' : ''; ?>">
        <div class="location-slideshow__bg" style="background-image: url('<?php echo esc_url(get_template_directory_uri() . $slide['image']); ?>');"></div>
        <div class="location-slideshow__content">
            <h2><?php echo esc_html($slide['heading']); ?></h2>
            <p><?php echo esc_html($slide['text']); ?></p>
        </div>
    </div>
    <?php endforeach; ?>
    <div class="location-slideshow__progress">
        <?php foreach ($slideshow_slides as $i => $slide) : ?>
        <div class="location-slideshow__bar">
            <span></span>
        </div>
        <?php endforeach; ?>
    </div>
</section>
