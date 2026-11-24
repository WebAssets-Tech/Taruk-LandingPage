<?php
/**
 * Default Static Page Template
 *
 * @package WebAssets_Taruk_Travels
 */

get_header(); ?>

<div class="inner-page-banner">
    <div class="container">
        <div class="inner-banner-content text-center text-lg-start">
            <span class="inner-banner-badge"><i class="fa-solid fa-sparkles"></i> <?php esc_html_e('Taruk Travels Kashmir', 'webassets'); ?></span>
            <h1 class="inner-banner-title"><?php the_title(); ?></h1>
            <nav aria-label="breadcrumb" class="inner-breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Home', 'webassets'); ?></a></li>
                    <li class="breadcrumb-item active" aria-current="page"><?php the_title(); ?></li>
                </ol>
            </nav>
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

                        <div class="page-entry-content">
                            <?php the_content(); ?>
                        </div>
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
