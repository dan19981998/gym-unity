<?php /* Template Name: Blog */

get_header();

$paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
$blog_query = new WP_Query([
    'post_type'      => 'post',
    'posts_per_page' => 9,
    'paged'          => $paged,
]);
?>
<main class="membership-page help-page">

    <?php set_query_var('hero_title', 'Blog'); ?>
    <?php set_query_var('hero_image', '/assets/images/helphero.jpg'); ?>
    <?php set_query_var('hero_hide_buttons', true); ?>
    <?php get_template_part('templates/hero') ?>  

    <section class="blog-grid-section">
        <div class="blog-grid-section__inner">
            <?php if ($blog_query->have_posts()) : ?>
                <div class="blog-grid">
                    <?php while ($blog_query->have_posts()) : $blog_query->the_post(); ?>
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

                <div class="blog-pagination">
                    <?php
                    echo paginate_links([
                        'total'     => $blog_query->max_num_pages,
                        'current'   => $paged,
                        'mid_size'  => 2,
                        'prev_text' => '&larr;',
                        'next_text' => '&rarr;',
                    ]);
                    ?>
                </div>
            <?php else : ?>
                <p class="blog-grid__empty">No posts found.</p>
            <?php endif; ?>
        </div>
    </section>

    <?php get_template_part('templates/social-cta'); ?>

</main>
<?php
wp_reset_postdata();
get_footer();
?>
