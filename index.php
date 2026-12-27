<?php get_header(); ?>
<div class="container">
<?php if (is_archive()) : ?>
    <header><?php the_archive_title('<h1>','</h1>'); the_archive_description(); ?></header>
<?php elseif (is_search()) : ?>
    <header><h1>Search results for “<?php echo esc_html(get_search_query(false)); ?>”</h1></header>
<?php elseif (is_404()) : ?>
    <header class="title"><h1>Page not found</h1></header>
<?php else : ?>
    <h1 class="screen-reader-text"><?php bloginfo('name'); ?></h1>
<?php endif; ?>
<div class="posts">
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>
    <article <?php post_class(); ?>>
        <h2><a href="<?php the_permalink(); ?>"><?php echo esc_html(get_the_title() ?: get_the_date()); ?></a></h2>
        <p class="tiny-preview"><?php echo esc_html(wp_strip_all_tags(strip_shortcodes(get_the_excerpt()))); ?></p>
    </article>
<?php endwhile; else : ?>
    <article><p>No results found. Try another search.</p><?php get_search_form(); ?></article>
<?php endif; ?>
</div>
<nav class="pagination" aria-label="Posts"><?php echo paginate_links(array('prev_text'=>'‹','next_text'=>'›')); ?></nav>
</div>
<?php get_footer(); ?>
