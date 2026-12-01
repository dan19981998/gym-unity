<?php $hero_title = get_query_var('hero_title', 'united through fitness'); ?>
<?php $hero_image = get_query_var('hero_image', ''); ?>
<?php $hero_hide_buttons = get_query_var('hero_hide_buttons', false); ?>
<?php $hero_pretitle = get_query_var('hero_pretitle', ''); ?>
<div class="hero-container">
    <div class="hero-wrapper">
    <?php if ($hero_image) : ?>
        <img class="hero-video" src="<?php echo esc_url(get_template_directory_uri() . $hero_image); ?>" alt="<?php echo esc_attr($hero_title); ?>">
    <?php else : ?>
    <video class="hero-video" autoplay muted loop playsinline webkit-playsinline preload="none" poster="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/hero-compressed.jpg">
        <source src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/hero.mp4" type="video/mp4">
    </video>
    <?php endif; ?>
        <div class="hero-content">
            <div class="main-image"></div>
            <?php if ($hero_pretitle) : ?>
            <p class="hero-pretitle"><?php echo esc_html($hero_pretitle); ?></p>
            <?php endif; ?>
            <h1 class="hero-title" data-text="<?php echo esc_attr($hero_title); ?>"><?php echo esc_html($hero_title); ?></h1>
            <p class="hero-subtitle">1 membership. 4 gyms. Start your journey at Unity.</p>
            <div class="hero-buttons">
                <a class="sweep-btn hero-button" href="https://secure.ashbournemanagement.co.uk/signup/membership?ownerGroup=gruz8" target="_blank" rel="noopener noreferrer"><span>Join Now</span></a>
                <?php if (!$hero_hide_buttons) : ?>
                <a class="sweep-btn hero-button outline" href="https://secure.ashbournemanagement.co.uk/signup/membership?ownerGroup=gruz8" target="_blank" rel="noopener noreferrer"><span>Get a flexi pass</span></a>
                <?php endif; ?>
            </div>

        </div>
    </div>
</div>
