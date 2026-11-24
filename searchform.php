<?php
/**
 * Custom Search Form Template
 *
 * @package WebAssets_Taruk_Travels
 */
?>
<form role="search" method="get" class="webassets-search-form" action="<?php echo esc_url(home_url('/')); ?>">
    <div class="webassets-search-input-wrap">
        <i class="fa-solid fa-magnifying-glass search-icon"></i>
        <input type="search" class="form-control webassets-search-input" placeholder="<?php esc_attr_e('Search Kashmir packages...', 'webassets'); ?>" value="<?php echo esc_attr(get_search_query()); ?>" name="s" required>
        <button type="submit" class="webassets-search-btn" aria-label="<?php esc_attr_e('Search', 'webassets'); ?>">
            <span><?php esc_html_e('Search', 'webassets'); ?></span>
        </button>
    </div>
</form>
