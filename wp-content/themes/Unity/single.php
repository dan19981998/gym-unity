<?php get_header(); ?>

<?php while (have_posts()) : the_post(); ?>
<main class="membership-page help-page blog-single">

    <?php
    set_query_var('hero_title', get_the_title());
    set_query_var('hero_image', '/assets/images/helphero.jpg');
    set_query_var('hero_hide_buttons', true);
    get_template_part('templates/hero');
    ?>

    <article class="blog-post">
        <div class="blog-post__inner">
            <div class="blog-post__meta">
                <span class="blog-post__date"><?php echo get_the_date(); ?></span>
                <span class="blog-post__author"><?php the_author(); ?></span>
            </div>
            <div class="blog-post__content">
                <?php the_content(); ?>
            </div>
        </div>
    </article>

    <?php
    $categories = get_the_category();
    if ($categories) :
        $cat_ids = wp_list_pluck($categories, 'term_id');
        $related = new WP_Query([
            'category__in'        => $cat_ids,
            'post__not_in'        => [get_the_ID()],
            'posts_per_page'      => 3,
            'ignore_sticky_posts' => 1,
        ]);

        if ($related->have_posts()) :
    ?>
        <section class="related-blogs">
            <div class="related-blogs__inner">
                <h2 class="related-blogs__title">Related Blogs</h2>
                <div class="blog-grid blog-grid--related">
                    <?php while ($related->have_posts()) : $related->the_post(); ?>
                        <article class="blog-card">
                            <a href="<?php the_permalink(); ?>" class="blog-card__image">
                                <?php if (has_post_thumbnail()) : ?>
                                    <?php the_post_thumbnail('medium_large'); ?>
                                <?php else : ?>
                                    <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/helphero.jpg'); ?>" alt="<?php the_title_attribute(); ?>">
                                <?php endif; ?>
                            </a>
                            <div class="blog-card__content">
                                <span class="blog-card__date"><?php echo get_the_date(); ?></span>
                                <h2 class="blog-card__title">
                                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                </h2>
                                <p class="blog-card__excerpt"><?php echo wp_trim_words(get_the_excerpt(), 20); ?></p>
                                <a href="<?php the_permalink(); ?>" class="blog-card__link">Read More</a>
                            </div>
                        </article>
                    <?php endwhile; ?>
                </div>
            </div>
        </section>
    <?php
        endif;
        wp_reset_postdata();
    endif;
    ?>

    <?php get_template_part('templates/social-cta'); ?>

</main>
<?php endwhile; ?>

<?php get_footer(); ?>
