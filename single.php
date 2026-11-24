<?php
/**
 * Default Single Post Template
 *
 * @package WebAssets_Taruk_Travels
 */

get_header(); ?>

<div class="inner-page-banner">
    <div class="container">
        <div class="inner-banner-content text-center text-lg-start">
            <span class="inner-banner-badge"><i class="fa-solid fa-compass"></i> <?php esc_html_e('Kashmir Travel Journal', 'webassets'); ?></span>
            <h1 class="inner-banner-title"><?php the_title(); ?></h1>
            <div class="inner-banner-meta">
                <span><i class="fa-regular fa-calendar me-1"></i> <?php echo esc_html(get_the_date()); ?></span>
                <span class="mx-2">•</span>
                <span><i class="fa-regular fa-user me-1"></i> <?php esc_html_e('Taruk Travels Editorial', 'webassets'); ?></span>
            </div>
        </div>
    </div>
</div>

<main class="innerproducts inner-page-main py-5">
    <div class="container">
        <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
            <div class="row g-4">
                <div class="col-lg-8 col-md-12">
                    <article class="page-content-card">
                        <?php if (has_post_thumbnail()) : ?>
                            <div class="mb-4">
                                <?php the_post_thumbnail('large', ['class' => 'img-fluid rounded-4 shadow-sm w-100']); ?>
                            </div>
                        <?php endif; ?>

                        <div class="single-entry-content">
                            <?php the_content(); ?>
                        </div>

                        <?php
                        if (comments_open() || get_comments_number()) {
                            comments_template();
                        }
                        ?>
                    </article>
                </div>
                <div class="col-lg-4 col-md-12">
                    <?php get_sidebar(); ?>
                </div>
            </div>
        <?php endwhile; endif; ?>
    </div>
</main>

<?php get_footer(); ?>
