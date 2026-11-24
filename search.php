<?php
/**
 * Search Results Template
 *
 * @package WebAssets_Taruk_Travels
 */

get_header(); ?>

<main class="innerproducts" style="padding: 60px 0;">
    <div class="container">
        <div class="row">
            <div class="col-md-8 col-sm-12">
                <h1 class="mb-4">
                    <?php printf(esc_html__('Search Results for: %s', 'webassets'), '<span>' . esc_html(get_search_query()) . '</span>'); ?>
                </h1>

                <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
                    <article <?php post_class('mb-4 pb-4 border-bottom'); ?>>
                        <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                        <p><?php echo esc_html(wp_trim_words(get_the_excerpt(), 25, '...')); ?></p>
                        <a href="<?php the_permalink(); ?>"><?php esc_html_e('View Details →', 'webassets'); ?></a>
                    </article>
                <?php endwhile; ?>
                    <div class="mt-4"><?php the_posts_pagination(); ?></div>
                <?php else : ?>
                    <p><?php esc_html_e('Sorry, no matching packages or pages were found. Please try another search.', 'webassets'); ?></p>
                    <?php get_search_form(); ?>
                <?php endif; ?>
            </div>
            <div class="col-md-4 col-sm-12">
                <?php get_sidebar(); ?>
            </div>
        </div>
    </div>
</main>

<?php get_footer(); ?>
