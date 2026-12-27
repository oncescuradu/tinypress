<?php
/** Sharing controls for single articles. */
defined('ABSPATH') || exit;

function tiny_share_platforms() {
 return array(
  'facebook' => 'Facebook', 'instagram' => 'Instagram', 'whatsapp' => 'WhatsApp',
  'x' => 'X', 'linkedin' => 'LinkedIn',
  'bluesky' => 'Bluesky', 'reddit' => 'Reddit', 'mastodon' => 'Mastodon', 'email' => 'Email',
 );
}

add_action('customize_register', function($manager) {
 $manager->add_section('tiny_sharing', array(
  'title' => 'Post sharing', 'panel' => 'tiny_settings', 'priority' => 35,
  'description' => 'Select sharing services for single posts.',
 ));
 $manager->add_setting('tiny_sharing_enabled', array('default' => true, 'sanitize_callback' => 'rest_sanitize_boolean'));
 $manager->add_control('tiny_sharing_enabled', array('section' => 'tiny_sharing', 'type' => 'checkbox', 'label' => 'Show sharing buttons'));
 foreach (tiny_share_platforms() as $id => $label) {
  $key = 'tiny_share_' . $id;
  $manager->add_setting($key, array('default' => true, 'sanitize_callback' => 'rest_sanitize_boolean'));
  $manager->add_control($key, array('section' => 'tiny_sharing', 'type' => 'checkbox', 'label' => $label));
 }
}, PHP_INT_MAX);

function tiny_share_url($id, $url, $title) {
 $u = rawurlencode($url);
 $t = rawurlencode($title);
 $text = rawurlencode($title . ' ' . $url);
 $urls = array(
  'facebook' => 'https://www.facebook.com/sharer/sharer.php?u=' . $u,
  'whatsapp' => 'https://wa.me/?text=' . $text,
  'x' => 'https://twitter.com/intent/tweet?text=' . $t . '&url=' . $u,
  'linkedin' => 'https://www.linkedin.com/sharing/share-offsite/?url=' . $u,

  'bluesky' => 'https://bsky.app/intent/compose?text=' . $text,
  'reddit' => 'https://www.reddit.com/submit?url=' . $u . '&title=' . $t,
  'email' => 'mailto:?subject=' . $t . '&body=' . $text,
 );
 return $urls[$id] ?? '';
}

function tiny_render_sharing() {
 if (!is_singular('post') || post_password_required() || !get_theme_mod('tiny_sharing_enabled', true)) return;
 $url = get_permalink();
 $title = wp_strip_all_tags(get_the_title());
 $buttons = '';
 $has_mastodon = false;
 foreach (tiny_share_platforms() as $id => $label) {
  if (!get_theme_mod('tiny_share_' . $id, true)) continue;
  if ($id === 'mastodon') $has_mastodon = true;
  if ($id === 'instagram' || $id === 'mastodon') {
   $hint = $id === 'instagram' ? 'Copy link for Instagram' : 'Choose your Mastodon server';
   $buttons .= '<button type="button" class="tiny-share-button" data-share-action="' . esc_attr($id) . '" title="' . esc_attr($hint) . '">' . esc_html($label) . '</button>';
  } else {
   $buttons .= '<a class="tiny-share-button" href="' . esc_url(tiny_share_url($id, $url, $title)) . '"' . ($id === 'email' ? '' : ' target="_blank" rel="noopener noreferrer"') . '>' . esc_html($label) . '</a>';
  }
 }
 if ($buttons === '') return;
 echo '<section class="tiny-post-sharing" aria-labelledby="tiny-sharing-title" data-share-url="' . esc_url($url) . '" data-share-title="' . esc_attr($title) . '">';
 echo '<h3 id="tiny-sharing-title">Share this post</h3><div class="tiny-share-buttons">' . $buttons . '</div><p class="tiny-share-status" role="status" aria-live="polite"></p>';
 if ($has_mastodon) {
  echo '<form class="tiny-mastodon-share" hidden><label for="tiny-mastodon-instance">Mastodon server</label><input id="tiny-mastodon-instance" type="text" name="instance" placeholder="mastodon.social" autocomplete="off" required><button type="submit" class="tiny-share-button">Continue</button><button type="button" data-share-action="cancel" class="tiny-share-button">Cancel</button></form>';
 }
 echo '<noscript><p>Copy the article URL to share it manually.</p></noscript></section>';
}

add_action('wp_enqueue_scripts', function() {
 if (is_singular('post') && !post_password_required() && get_theme_mod('tiny_sharing_enabled', true)) {
  wp_enqueue_script('tiny-sharing', get_template_directory_uri() . '/sharing.js', array(), wp_get_theme()->get('Version'), true);
 }
});

