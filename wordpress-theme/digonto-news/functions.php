<?php
if (!defined('ABSPATH')) exit;

/**
 * Theme setup and assets
 */
function digonto_news_setup() {
  load_theme_textdomain('digonto-news', get_template_directory().'/languages');
  add_theme_support('title-tag');
  add_theme_support('post-thumbnails');
  add_theme_support('custom-logo', array('height'=>90,'width'=>320,'flex-height'=>true,'flex-width'=>true));
  add_theme_support('automatic-feed-links');
  add_theme_support('html5', array('search-form','comment-form','comment-list','gallery','caption','style','script'));
  add_theme_support('responsive-embeds');
  add_theme_support('align-wide');
  register_nav_menus(array('primary'=>'প্রধান মেনু','footer'=>'ফুটার মেনু'));
}
add_action('after_setup_theme','digonto_news_setup');

function digonto_news_assets() {
  wp_enqueue_style('digonto-news-style', get_stylesheet_uri(), array(), '1.2.0');
  wp_enqueue_script('digonto-news-script', get_template_directory_uri().'/assets/theme.js', array(), '1.2.0', true);
}
add_action('wp_enqueue_scripts','digonto_news_assets');

function digonto_news_excerpt($length) { return 24; }
add_filter('excerpt_length','digonto_news_excerpt');
add_filter('excerpt_more',function(){return '…';});

function digonto_news_thumb($size='large') {
  if (has_post_thumbnail()) { the_post_thumbnail($size); }
  else { echo '<div class="dn-thumb-placeholder" role="img" aria-label="'.esc_attr__('ছবি নেই','digonto-news').'"></div>'; }
}
function digonto_news_posts($args=array()) {
  return new WP_Query(wp_parse_args($args,array('post_type'=>'post','post_status'=>'publish','posts_per_page'=>4,'ignore_sticky_posts'=>true)));
}
function digonto_news_date() { echo esc_html(wp_date('l, j F Y')); }

/**
 * Central theme options. All options are available from Dashboard > Digonto News.
 */
function digonto_news_defaults() {
  return array(
    'tagline'=>'সত্য ও বস্তুনিষ্ঠ সংবাদ','ticker_enabled'=>1,'ticker_label'=>'সর্বশেষ','ticker_count'=>8,
    'lead_count'=>5,'home_categories'=>8,'category_posts'=>4,
    'latest_enabled'=>1,'latest_count'=>8,'popular_enabled'=>1,'popular_count'=>8,
    'header_ad'=>'','sidebar_ad'=>'','footer_ad'=>'',
    'contact_email'=>'','contact_phone'=>'','contact_address'=>'',
    'facebook'=>'','youtube'=>'','instagram'=>'','x_url'=>'',
    'footer_text'=>'© {year} দিগন্ত নিউজ। সর্বস্বত্ব সংরক্ষিত।',
    'blue'=>'#168fc4','blue_dark'=>'#0876a8','orange'=>'#f28b25','ink'=>'#17212b',
    'show_date'=>1,'show_header_ad'=>1,'show_sidebar'=>1
  );
}
function digonto_news_get_options() {
  return wp_parse_args((array)get_option('digonto_news_options',array()),digonto_news_defaults());
}
function digonto_news_option($key,$fallback=null) {
  $opts=digonto_news_get_options();
  return isset($opts[$key]) ? $opts[$key] : ($fallback===null ? '' : $fallback);
}

function digonto_news_sanitize_options($input) {
  $defaults=digonto_news_defaults(); $clean=array();
  foreach($defaults as $key=>$default) {
    $value=isset($input[$key]) ? $input[$key] : (in_array($key,array('ticker_enabled','latest_enabled','popular_enabled','show_date','show_header_ad','show_sidebar'),true) ? 0 : $default);
    if (in_array($key,array('ticker_enabled','latest_enabled','popular_enabled','show_date','show_header_ad','show_sidebar'),true)) {
      $clean[$key]=empty($value) ? 0 : 1;
    } elseif (in_array($key,array('ticker_count','lead_count','home_categories','category_posts','latest_count','popular_count'),true)) {
      $limits=array('ticker_count'=>array(1,20),'lead_count'=>array(1,10),'home_categories'=>array(1,20),'category_posts'=>array(1,12),'latest_count'=>array(1,20),'popular_count'=>array(1,20));
      $clean[$key]=min($limits[$key][1],max($limits[$key][0],absint($value)));
    } elseif (in_array($key,array('header_ad','sidebar_ad','footer_ad'),true)) {
      $clean[$key]=wp_kses_post($value);
    } elseif (in_array($key,array('facebook','youtube','instagram','x_url'),true)) {
      $clean[$key]=esc_url_raw($value);
    } elseif (in_array($key,array('blue','blue_dark','orange','ink'),true)) {
      $clean[$key]=sanitize_hex_color($value) ?: $default;
    } elseif ($key==='contact_email') {
      $clean[$key]=sanitize_email($value);
    } elseif ($key==='footer_text') {
      $clean[$key]=sanitize_text_field($value);
    } else {
      $clean[$key]=sanitize_text_field($value);
    }
  }
  return $clean;
}

function digonto_news_admin_fields() {
  return array(
    'general'=>array('title'=>'সাধারণ ও পরিচিতি','fields'=>array(
      'tagline'=>array('label'=>'লোগোর নিচের স্লোগান','type'=>'text'),
      'contact_email'=>array('label'=>'যোগাযোগের ইমেইল','type'=>'email'),
      'contact_phone'=>array('label'=>'যোগাযোগের ফোন','type'=>'text'),
      'contact_address'=>array('label'=>'অফিসের ঠিকানা','type'=>'text'),
      'show_date'=>array('label'=>'উপরের বারে তারিখ দেখান','type'=>'checkbox')
    )),
    'homepage'=>array('title'=>'হোমপেজ সেটিংস','fields'=>array(
      'lead_count'=>array('label'=>'প্রধান/লিড সংবাদ সংখ্যা','type'=>'number','min'=>1,'max'=>10),
      'home_categories'=>array('label'=>'হোমপেজে ক্যাটাগরি সংখ্যা','type'=>'number','min'=>1,'max'=>20),
      'category_posts'=>array('label'=>'প্রতি ক্যাটাগরিতে সংবাদ সংখ্যা','type'=>'number','min'=>1,'max'=>12),
      'show_sidebar'=>array('label'=>'হোমপেজ ও সংবাদ পাতায় সাইডবার দেখান','type'=>'checkbox')
    )),
    'ticker'=>array('title'=>'ব্রেকিং/সর্বশেষ সংবাদ বার','fields'=>array(
      'ticker_enabled'=>array('label'=>'সর্বশেষ সংবাদ বার চালু রাখুন','type'=>'checkbox'),
      'ticker_label'=>array('label'=>'বারের শিরোনাম','type'=>'text'),
      'ticker_count'=>array('label'=>'বারে সংবাদ সংখ্যা','type'=>'number','min'=>1,'max'=>20)
    )),
    'sidebar'=>array('title'=>'সাইডবার সেটিংস','fields'=>array(
      'latest_enabled'=>array('label'=>'সর্বশেষ সংবাদ তালিকা দেখান','type'=>'checkbox'),
      'latest_count'=>array('label'=>'সর্বশেষ সংবাদ সংখ্যা','type'=>'number','min'=>1,'max'=>20),
      'popular_enabled'=>array('label'=>'জনপ্রিয় সংবাদ তালিকা দেখান','type'=>'checkbox'),
      'popular_count'=>array('label'=>'জনপ্রিয় সংবাদ সংখ্যা','type'=>'number','min'=>1,'max'=>20)
    )),
    'ads'=>array('title'=>'বিজ্ঞাপন ব্যবস্থাপনা','fields'=>array(
      'show_header_ad'=>array('label'=>'হেডার বিজ্ঞাপন স্থান দেখান','type'=>'checkbox'),
      'header_ad'=>array('label'=>'হেডার বিজ্ঞাপন কোড/HTML','type'=>'textarea'),
      'sidebar_ad'=>array('label'=>'সাইডবার বিজ্ঞাপন কোড/HTML','type'=>'textarea'),
      'footer_ad'=>array('label'=>'ফুটার বিজ্ঞাপন কোড/HTML','type'=>'textarea')
    )),
    'social'=>array('title'=>'সামাজিক যোগাযোগমাধ্যম','fields'=>array(
      'facebook'=>array('label'=>'Facebook URL','type'=>'url'),
      'youtube'=>array('label'=>'YouTube URL','type'=>'url'),
      'instagram'=>array('label'=>'Instagram URL','type'=>'url'),
      'x_url'=>array('label'=>'X / Twitter URL','type'=>'url')
    )),
    'appearance'=>array('title'=>'রং ও ডিজাইন','fields'=>array(
      'blue'=>array('label'=>'প্রধান নীল রং','type'=>'color'),
      'blue_dark'=>array('label'=>'গাঢ় নীল রং','type'=>'color'),
      'orange'=>array('label'=>'অ্যাকসেন্ট/কমলা রং','type'=>'color'),
      'ink'=>array('label'=>'লেখার রং','type'=>'color')
    )),
    'footer'=>array('title'=>'ফুটার সেটিংস','fields'=>array(
      'footer_text'=>array('label'=>'কপিরাইট/ফুটার লেখা ({year} দিলে বর্তমান বছর বসবে)','type'=>'text')
    ))
  );
}

function digonto_news_register_settings() {
  register_setting('digonto_news_settings_group','digonto_news_options',array('sanitize_callback'=>'digonto_news_sanitize_options'));
}
add_action('admin_init','digonto_news_register_settings');

function digonto_news_add_admin_menu() {
  add_menu_page('দিগন্ত নিউজ সেটিংস','দিগন্ত নিউজ','manage_options','digonto-news-settings','digonto_news_settings_page','dashicons-admin-customizer',58);
}
add_action('admin_menu','digonto_news_add_admin_menu');

function digonto_news_settings_page() {
  if (!current_user_can('manage_options')) return;
  $options=digonto_news_get_options(); $sections=digonto_news_admin_fields();
  echo '<div class="wrap"><h1>দিগন্ত নিউজ — থিম সেটিংস</h1><p>ওয়েবসাইটের বিভিন্ন অংশের লেখা, সংবাদ সংখ্যা, বিজ্ঞাপন, সামাজিক লিংক ও রং এখান থেকে নিয়ন্ত্রণ করুন।</p><form method="post" action="options.php">';
  settings_fields('digonto_news_settings_group');
  foreach($sections as $section_id=>$section) {
    echo '<div class="card" style="max-width:100%;padding:16px 20px;margin:18px 0"><h2>'.esc_html($section['title']).'</h2><table class="form-table"><tbody>';
    foreach($section['fields'] as $key=>$field) {
      $type=$field['type']; $value=isset($options[$key])?$options[$key]:'';
      echo '<tr><th scope="row"><label for="dn-opt-'.esc_attr($key).'">'.esc_html($field['label']).'</label></th><td>';
      $name='digonto_news_options['.$key.']'; $id='dn-opt-'.$key;
      if($type==='checkbox') {
        echo '<input type="checkbox" id="'.esc_attr($id).'" name="'.esc_attr($name).'" value="1" '.checked($value,1,false).' />';
      } elseif($type==='textarea') {
        echo '<textarea class="large-text" rows="5" id="'.esc_attr($id).'" name="'.esc_attr($name).'">'.esc_textarea($value).'</textarea><p class="description">শুধু অনুমোদিত HTML সংরক্ষণ করা হবে।</p>';
      } else {
        $extra='';
        if(isset($field['min'])) $extra.=' min="'.esc_attr($field['min']).'"';
        if(isset($field['max'])) $extra.=' max="'.esc_attr($field['max']).'"';
        echo '<input class="'.($type==='color'?'':'regular-text').'" type="'.esc_attr($type).'" id="'.esc_attr($id).'" name="'.esc_attr($name).'" value="'.esc_attr($value).'"'.$extra.' />';
      }
      echo '</td></tr>';
    }
    echo '</tbody></table></div>';
  }
  submit_button('সব সেটিংস সংরক্ষণ করুন');
  echo '</form></div>';
}

function digonto_news_customizer($wp_customize) {
  $wp_customize->add_section('digonto_header_options',array('title'=>'দিগন্ত নিউজ: পরিচিতি','priority'=>35));
  $wp_customize->add_setting('digonto_tagline_text',array('default'=>'সত্য ও বস্তুনিষ্ঠ সংবাদ','sanitize_callback'=>'sanitize_text_field'));
  $wp_customize->add_control('digonto_tagline_text',array('label'=>'লোগোর নিচের স্লোগান (পুরোনো Customizer)','section'=>'digonto_header_options','type'=>'text'));
}
add_action('customize_register','digonto_news_customizer');

function digonto_news_body_classes($classes) { if(is_front_page()) $classes[]='dn-home'; return $classes; }
add_filter('body_class','digonto_news_body_classes');

function digonto_news_custom_css() {
  $o=digonto_news_get_options();
  echo '<style id="digonto-news-custom-colors">:root{--dn-blue:'.esc_attr($o['blue']).';--dn-blue-dark:'.esc_attr($o['blue_dark']).';--dn-orange:'.esc_attr($o['orange']).';--dn-ink:'.esc_attr($o['ink']).';}</style>';
}
add_action('wp_head','digonto_news_custom_css',30);
