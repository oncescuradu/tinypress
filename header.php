<!DOCTYPE html>
<html class="<?php echo get_theme_mod('tiny_dark') ? 'tiny-dark' : ''; ?>" data-tiny-color-mode="<?php echo get_theme_mod('tiny_dark') ? 'dark' : 'light'; ?>" <?php language_attributes(); ?>>
<head>
	<meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php bloginfo('description'); ?>">
    <?php wp_head() ?>
</head>
<body <?php body_class(); ?>>
	<?php wp_body_open(); ?>
<a class="skip-link" href="#content">Skip to content</a>
<div id="top">
		<div class="container">
			<?php $logo_url = esc_url(wp_get_attachment_image_url(get_theme_mod('custom_logo'), 'medium')); ?>
			<div class="site-branding"><a href="<?php echo esc_url(home_url('/')) ?>" class="logo">
				<?php if(!$logo_url): ?>
				<span>*</span><?php bloginfo('name'); ?>
				<?php else: ?>
				<img src="<?php echo $logo_url ?>" alt="<?php echo esc_attr(get_bloginfo('name')); ?>" />
				<?php endif; ?>
			</a>
<?php if (get_bloginfo('description')) : ?><p class="site-tagline"><?php bloginfo("description"); ?></p><?php endif; ?>
</div>
			<div class="header-actions">
				<button type="button" class="tiny-search-toggle" aria-expanded="false" aria-controls="tiny-search-panel" aria-label="Open search" hidden><svg viewBox="0 0 24 24" width="23" height="23" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true" focusable="false"><circle cx="10.8" cy="10.8" r="6.8"></circle><path d="m16 16 5 5"></path></svg></button>
				<button type="button" class="menu-btn" aria-expanded="false" aria-controls="main-menu" aria-label="Open menu" hidden><span aria-hidden="true">☰</span></button>
			</div>
		</div>
		<div id="tiny-search-panel" class="tiny-search-panel" hidden><?php get_search_form(); ?></div>
		<noscript><div class="tiny-search-panel"><?php get_search_form(); ?></div></noscript>
	</div>
	<nav id="main-menu" aria-label="Primary navigation" hidden>
		<div class="container">
			 <?php wp_nav_menu(array("theme_location"=>"main-menu","container"=>false)); ?>
			 
		</div>
		
	</nav>
    <noscript><nav class="container" aria-label="Primary navigation"><?php wp_nav_menu(array("theme_location"=>"main-menu","container"=>false)); ?></nav></noscript>
	<main id="content" tabindex="-1">


