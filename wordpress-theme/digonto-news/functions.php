<?php
if (!defined('ABSPATH')) exit;
function digonto_news_setup() {
  load_theme_textdomain('digonto-news', get_template_directory().'/languages');
  add_theme_support('title-tag'); add_theme_support('post-thumbnails');
  add_theme_support('custom-logo', array('height'=>90,'width'=>320,'flex-height'=>true,'flex-width'=>true));
  add_theme_support('automatic-feed-links');
  add_theme_support('html5', array('search-form','comment-form','comment-list','gallery','caption','style','script'));
  add_theme_support('responsive-embeds'); add_theme_support('align-wide');
  register_nav_menus(array('primary'=>'প্রধান মেনু','footer'=>'ফুটার মেনু'));
}
add_action('after_setup_theme','digonto_news_setup');
function digonto_news_assets() {
  wp_enqueue_style('digonto-news-style', get_stylesheet_uri(), array(), '1.1.0');
  wp_enqueue_script('digonto-news-script', get_template_directory_uri().'/assets/theme.js', array(), '1.1.0', true);
}
add_action('wp_enqueue_scripts','digonto_news_assets');
function digonto_news_excerpt($length) { return 24; }
add_filter('excerpt_length','digonto_news_excerpt');
add_filter('excerpt_more',function(){return '…';});
function digonto_news_thumb($size='large') { if (has_post_thumbnail()) { the_post_thumbnail($size); } else { echo '<div class="dn-thumb-placeholder" role="img" aria-label="'.esc_attr__('ছবি নেই','digonto-news').'"></div>'; } }
function digonto_news_posts($args=array()) { return new WP_Query(wp_parse_args($args,array('post_type'=>'post','post_status'=>'publish','posts_per_page'=>4,'ignore_sticky_posts'=>true))); }
function digonto_news_date() { echo esc_html(wp_date('l, j F Y')); }
function digonto_news_customize($wp_customize) {
  $wp_customize->add_section('digonto_header_options',array('title'=>'দিগন্ত নিউজ: হেডার ও হোমপেজ','priority'=>35));
  $wp_customize->add_setting('digonto_tagline_text',array('default'=>'সত্য ও বস্তুনিষ্ঠ সংবাদ','sanitize_callback'=>'sanitize_text_field'));
  $wp_customize->add_control('digonto_tagline_text',array('label'=>'লোগোর নিচের স্লোগান','section'=>'digonto_header_options','type'=>'text'));
  $wp_customize->add_setting('digonto_header_ad_text',array('default'=>'বিজ্ঞাপনের স্থান','sanitize_callback'=>'sanitize_text_field'));
  $wp_customize->add_control('digonto_header_ad_text',array('label'=>'হেডার বিজ্ঞাপন লেখ','section'=>'digonto_header_options','type'=>'text'));
  $wp_customize->add_setting('digonto_home_categories',array('default'=>8,'sanitize_callback'=>function($v){return min(12,max(1,absint($v)));}));
  $wp_customize->add_control('digonto_home_categories',array('label'=>'হোমপেজে ক্যাটাগরি সংখ্যা (১–১২)','section'=>'digonto_header_options','type'=>'number','input_attrs'=>array('min'=>1,'max'=>12)));
}
add_action('customize_register','digonto_news_customize');
function digonto_news_body_classes($classes){ if(is_front_page()) $classes[]='dn-home'; return $classes; }
add_filter('body_class','digonto_news_body_classes');
