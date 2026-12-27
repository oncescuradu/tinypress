<?php defined('ABSPATH') || exit; ?>
<form class="tiny-search-form" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
 <label><span class="screen-reader-text"><?php esc_html_e('Search site', 'tinypress'); ?></span><input type="search" name="s" value="<?php echo esc_attr(get_search_query(false)); ?>" placeholder="Search posts and pages" required></label>
 <button type="submit">Search</button>
</form>

