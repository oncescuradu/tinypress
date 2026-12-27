<?php get_header(); ?>
<div class="container">
<?php while (have_posts()) : the_post(); ?>
    <header class="title">
        <?php the_title('<h1>','</h1>'); ?>
        <?php if (is_singular('post')) : ?>
            <p class="post-byline"><?php echo esc_html(get_the_date()); ?> · <?php the_author_posts_link(); ?> · <?php the_category(', '); ?></p>
        <?php endif; ?>
    </header>
    <div class="post">
        <article><?php the_content(); wp_link_pages(); the_tags('<p>Tags &middot; ', ', ', '</p>'); ?></article>
        <?php tiny_render_sharing(); ?>
    </div>
    <?php if (comments_open() || get_comments_number()) comments_template(); ?>
<?php endwhile; ?>
</div>
<?php get_footer(); ?>
