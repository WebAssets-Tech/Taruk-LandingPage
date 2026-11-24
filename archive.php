<?php
/**
 * Archive Template
 *
 * @package WebAssets_Taruk_Travels
 */

get_header(); ?>

<main class="innerproducts" style="padding: 60px 0;">
    <div class="container">
        <div class="row">
            <div class="col-md-8 col-sm-12">
                <header class="mb-4">
                    <h1><?php the_archive_title(); ?></h1>
                    <?php the_archive_description('<p class="text-muted">', '</p>'); ?>
                </header>

                <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
                    <article <?php post_class('mb-4 pb-4 border-bottom'); ?>>
                        <?php if (has_post_thumbnail()) : ?>
                            <a href="<?php the_permalink(); ?>" class="d-block mb-3">
                                <?php the_post_thumbnail('medium_large', ['class' => 'img-fluid rounded']); ?>
                            </a>
                        <?php endif; ?>
                        <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                        <p><?php echo esc_html(wp_trim_words(get_the_excerpt(), 25, '...')); ?></p>
                        <a href="<?php the_permalink(); ?>" class="kht-card-btn-call" style="display:inline-flex;width:auto;padding:8px 18px;">
                            <?php esc_html_e('Read More', 'webassets'); ?>
                        </a>
                    </article>
                <?php endwhile; ?>
                    <div class="mt-4"><?php the_posts_pagination(); ?></div>
                <?php else : ?>
                    <p><?php esc_html_e('No posts found.', 'webassets'); ?></p>
                <?php endif; ?>
            </div>

            <div class="col-md-4 col-sm-12">
                <?php get_sidebar(); ?>
            </div>
        </div>
    </div>
</main>

<?php get_footer(); ?>
