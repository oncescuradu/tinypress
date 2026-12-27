<?php
defined('ABSPATH') || exit;
require_once __DIR__ . '/sharing.php';

add_action('after_setup_theme', function () {
    foreach (array('title-tag','automatic-feed-links','post-thumbnails','responsive-embeds') as $feature) {
        add_theme_support($feature);
    }
    add_theme_support('custom-logo', array('flex-width'=>true,'flex-height'=>true));
    add_theme_support('html5', array('search-form','gallery','caption','style','script','comment-form','comment-list'));
    register_nav_menus(array('main-menu'=>'Primary navigation','social'=>'Social links'));
});

function tinypress_sizes() {
    return array('body'=>16,'title'=>44,'h1'=>40,'h2'=>32,'h3'=>26,'h4'=>22,'h5'=>18,'h6'=>16);
}

function tinypress_limit($value) {
    return max(1,min(100,absint($value)));
}

add_action('pre_get_posts', function ($query) {
    if (!is_admin() && $query->is_main_query() && $query->is_home() && ! $query->is_feed()) {
        $query->set('posts_per_page',tinypress_limit(get_theme_mod('tiny_count',get_option('posts_per_page'))));
    }
});

add_action('customize_register', function ($manager) {
    $manager->add_panel('tiny_settings',array('title'=>'TinyPress'));
    $manager->add_section('tiny_general',array('title'=>'Layout and footer','panel'=>'tiny_settings'));
    $fields = array(
        'dark'=>array('Dark mode','checkbox',false,'rest_sanitize_boolean'),
        'winter'=>array('Winter decorations','checkbox',false,'rest_sanitize_boolean'),
        'count'=>array('Posts per page (1–100)','number',get_option('posts_per_page'),'tinypress_limit'),
        'weight'=>array('Heading weight (100–900)','number',700,'absint'),
        'copyright'=>array('Footer text','textarea','','sanitize_textarea_field'),
        'credit'=>array('Design credit','text','Designed by Caslay Family','sanitize_text_field'),
    );
    foreach (tinypress_sizes() as $name=>$default) {
        $fields[$name] = array(ucfirst($name).' size in pixels (12–80)','number',$default,'absint');
    }
    foreach ($fields as $key=>list($label,$type,$default,$sanitize)) {
        $manager->add_setting('tiny_'.$key,array('default'=>$default,'sanitize_callback'=>$sanitize));
        $manager->add_control('tiny_'.$key,array('label'=>$label,'section'=>'tiny_general','type'=>$type));
    }
});

add_action('wp_enqueue_scripts', function () {
    $version = wp_get_theme(get_template())->get('Version');
    wp_enqueue_style('tinypress',get_template_directory_uri().'/style.css',array(),$version);
    $css = '--tiny-heading-weight:'.max(100,min(900,absint(get_theme_mod('tiny_weight',700)))).';';
    foreach (tinypress_sizes() as $name=>$default) {
        $size = max(12,min(80,absint(get_theme_mod('tiny_'.$name,$default))));
        $css .= "--tiny-{$name}-size:{$size}px;";
    }
    wp_add_inline_style('tinypress',':root{'.$css.'}');
    if (get_theme_mod('tiny_winter')) {
        wp_enqueue_style('tinypress-winter',get_template_directory_uri().'/winter.css',array('tinypress'),$version);
    }
    wp_enqueue_script('tinypress',get_template_directory_uri().'/navigation.js',array(),$version,true);
    if (is_singular() && comments_open() && get_option('thread_comments')) {
        wp_enqueue_script('comment-reply');
    }
});
