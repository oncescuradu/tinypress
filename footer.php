</main>
<footer class="site-footer">
<?php if (has_nav_menu('social')) : ?>
<div class="container tiny-social"><nav aria-label="Social links">
<?php wp_nav_menu(array('theme_location'=>'social','depth'=>1,'container'=>false)); ?>
</nav></div>
<?php endif; ?>
<div class="container site-info">
<p><?php echo nl2br(esc_html(get_theme_mod('tiny_copyright',''))); ?></p>
<p><?php echo esc_html(get_theme_mod('tiny_credit','Designed by Caslay Family')); ?></p>
</div>
</footer>
<?php wp_footer(); ?>
</body></html>
