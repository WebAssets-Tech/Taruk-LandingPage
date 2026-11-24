<?php
/**
 * Native WordPress Comments Template
 *
 * @package WebAssets_Taruk_Travels
 */

if (post_password_required()) {
    return;
}

if (!function_exists('webassets_custom_comment')) {
    function webassets_custom_comment($comment, $args, $depth) {
        ?>
        <li <?php comment_class('webassets-comment-item'); ?> id="comment-<?php comment_ID(); ?>">
            <div class="webassets-comment-avatar">
                <?php echo get_avatar($comment, 56); ?>
            </div>
            <div class="webassets-comment-body">
                <div class="webassets-comment-meta">
                    <strong><?php comment_author_link(); ?></strong>
                    <span class="text-muted" style="font-size: 12px; margin-left: 8px;">
                        <?php echo esc_html(get_comment_date() . ' ' . get_comment_time()); ?>
                    </span>
                </div>
                <?php if ($comment->comment_approved === '0') : ?>
                    <p class="text-warning"><em><?php esc_html_e('Your comment is awaiting moderation.', 'webassets'); ?></em></p>
                <?php endif; ?>
                <div class="webassets-comment-text mt-2">
                    <?php comment_text(); ?>
                </div>
                <div class="webassets-comment-reply mt-2">
                    <?php
                    comment_reply_link(array_merge($args, [
                        'depth'     => $depth,
                        'max_depth' => $args['max_depth'],
                    ]));
                    ?>
                </div>
            </div>
        </li>
        <?php
    }
}
?>

<div id="comments" class="webassets-comments-area">
    <?php if (have_comments()) : ?>
        <h3 class="mb-4">
            <?php
            printf(
                esc_html(_n('%1$s Comment', '%1$s Comments', get_comments_number(), 'webassets')),
                number_format_i18n(get_comments_number())
            );
            ?>
        </h3>

        <ol class="webassets-comment-list">
            <?php
            wp_list_comments([
                'style'    => 'ol',
                'callback' => 'webassets_custom_comment',
            ]);
            ?>
        </ol>

        <?php the_comments_pagination(); ?>
    <?php endif; ?>

    <?php
    comment_form([
        'class_submit' => 'kht-btn-grand-gold',
        'label_submit' => __('Post Comment', 'webassets'),
    ]);
    ?>
</div>
