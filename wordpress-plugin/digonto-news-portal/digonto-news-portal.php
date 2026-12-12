<?php
/**
 * Plugin Name: Digonto News — Account, Reporter & Newsroom
 * Description: Reader registration/accounts, representative applications and approvals, moderated news submissions, newsroom chat and news statistics for Digonto News.
 * Version: 1.0.0
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * Author: Digonto News
 * Text Domain: digonto-news
 */
if (!defined('ABSPATH')) exit;

define('DN_PORTAL_VERSION','1.0.0');

function dn_portal_activate() {
  add_role('dn_reader','দিগন্ত পাঠক',array('read'=>true));
  add_role('dn_reporter','অনুমোদিত প্রতিনিধি',array('read'=>true,'upload_files'=>true));
  dn_portal_register_types();
  dn_portal_create_pages();
  flush_rewrite_rules();
}
register_activation_hook(__FILE__,'dn_portal_activate');
function dn_portal_deactivate(){ flush_rewrite_rules(); }
function dn_portal_create_pages() {
  $pages=array(
    'register'=>array('title'=>'সদস্য নিবন্ধন','content'=>'[digonto_register]'),
    'login'=>array('title'=>'সদস্য লগইন','content'=>'[digonto_login]'),
    'account'=>array('title'=>'আমার অ্যাকাউন্ট','content'=>'[digonto_account]'),
    'news-submit'=>array('title'=>'সংবাদ জমা দিন','content'=>'[digonto_submit_news]'),
    'desk-chat'=>array('title'=>'নিউজ ডেস্ক চ্যাট','content'=>'[digonto_desk_chat]')
  );
  foreach($pages as $slug=>$page) {
    if(!get_page_by_path($slug)) wp_insert_post(array('post_type'=>'page','post_status'=>'publish','post_title'=>$page['title'],'post_name'=>$slug,'post_content'=>$page['content']));
  }
}
register_deactivation_hook(__FILE__,'dn_portal_deactivate');

function dn_portal_register_types() {
  register_post_type('dn_submission',array(
    'labels'=>array('name'=>'প্রতিনিধির সংবাদ','singular_name'=>'সংবাদ জমা','add_new_item'=>'নতুন সংবাদ জমা','edit_item'=>'সংবাদ পর্যালোচনা'),
    'public'=>false,'show_ui'=>true,'show_in_menu'=>false,'supports'=>array('title','editor','author','thumbnail','excerpt'),
    'capability_type'=>'post','map_meta_cap'=>true
  ));
  register_post_type('dn_desk_message',array(
    'labels'=>array('name'=>'ডেস্ক বার্তা','singular_name'=>'ডেস্ক বার্তা'),
    'public'=>false,'show_ui'=>false,'show_in_menu'=>false,'supports'=>array('title','editor','author')
  ));
}
add_action('init','dn_portal_register_types');

function dn_portal_admin_menu() {
  add_submenu_page('digonto-news-settings','নিবন্ধিত সদস্য','সদস্য ব্যবস্থাপনা','manage_options','dn-members','dn_portal_members_page');
  add_submenu_page('digonto-news-settings','প্রতিনিধি ব্যবস্থাপনা','প্রতিনিধি ব্যবস্থাপনা','manage_options','dn-representatives','dn_portal_representatives_page');
  add_submenu_page('digonto-news-settings','সংবাদ অনুমোদন','সংবাদ অনুমোদন','manage_options','dn-submissions','dn_portal_submissions_page');
  add_submenu_page('digonto-news-settings','সংবাদ পরিসংখ্যান','সংবাদ পরিসংখ্যান','manage_options','dn-statistics','dn_portal_statistics_page');
  add_submenu_page('digonto-news-settings','ডেস্ক চ্যাট','ডেস্ক চ্যাট','manage_options','dn-desk-chat','dn_portal_admin_chat_page');
}
add_action('admin_menu','dn_portal_admin_menu',30);

function dn_portal_notice($message,$type='success') {
  return '<div class="dn-portal-notice dn-'.$type.'">'.esc_html($message).'</div>';
}
function dn_portal_styles() {
  return '<style>
  .dn-portal{max-width:900px;margin:28px auto;padding:0 14px;color:#17212b;font-family:inherit}
  .dn-panel{background:#fff;border:1px solid #e1e9ee;border-radius:16px;padding:22px;margin:16px 0;box-shadow:0 8px 24px rgba(20,50,70,.07)}
  .dn-panel h2,.dn-panel h3{margin:0 0 14px;color:#0876a8}
  .dn-form-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px}
  .dn-field{display:flex;flex-direction:column;gap:6px;margin:10px 0}
  .dn-field input,.dn-field textarea,.dn-field select{width:100%;border:1px solid #ccd9e0;border-radius:9px;padding:11px;background:#fff;min-height:44px}
  .dn-field textarea{min-height:130px}.dn-btn{border:0;border-radius:9px;padding:11px 20px;background:#0876a8;color:#fff;font-weight:700;cursor:pointer}
  .dn-btn:hover{background:#f28b25;color:#17212b}.dn-muted{color:#687780;font-size:13px}
  .dn-portal-notice{padding:12px 15px;border-radius:9px;margin:12px 0;background:#eaf7ef;color:#145b2e}
  .dn-error{background:#fff0f0;color:#9b2020}.dn-steps{display:flex;gap:8px;margin:12px 0 18px;flex-wrap:wrap}
  .dn-step{padding:7px 12px;border-radius:20px;background:#edf4f7;color:#46606d;font-size:13px}
  .dn-step.active{background:#0876a8;color:#fff}.dn-chat-list{max-height:480px;overflow:auto;display:flex;flex-direction:column;gap:10px}
  .dn-chat-bubble{padding:12px 15px;border-radius:12px;background:#edf4f7;max-width:85%}
  .dn-chat-bubble.mine{background:#e2f3ff;align-self:flex-end}.dn-chat-meta{font-size:11px;color:#687780;margin-top:5px}
  .dn-stat-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:12px}
  .dn-stat{background:#f4f8fa;border:1px solid #e1e9ee;border-radius:12px;padding:15px}.dn-stat strong{display:block;font-size:25px;color:#0876a8}
  .dn-table{width:100%;border-collapse:collapse}.dn-table th,.dn-table td{border-bottom:1px solid #e5ebef;padding:10px;text-align:left;vertical-align:top}
  @media(max-width:650px){.dn-form-grid,.dn-stat-grid{grid-template-columns:1fr 1fr}.dn-panel{padding:15px}.dn-chat-bubble{max-width:95%}}
  </style>';
}
add_action('wp_head',function(){ if(is_singular()||is_page()) echo dn_portal_styles(); },40);

function dn_portal_handle_front_actions() {
  if (empty($_POST['dn_portal_action'])) return;
  $action=sanitize_key(wp_unslash($_POST['dn_portal_action']));
  $nonce=isset($_POST['dn_portal_nonce'])?sanitize_text_field(wp_unslash($_POST['dn_portal_nonce'])):'';
  if (!wp_verify_nonce($nonce,'dn_portal_'.$action)) return;
  $redirect=wp_get_referer() ?: home_url('/');
  $fail=function($msg) use($redirect){ wp_safe_redirect(add_query_arg('dn_notice',rawurlencode($msg),$redirect)); exit; };

  if($action==='login') {
    if(is_user_logged_in()) $fail('আপনি ইতোমধ্যে লগইন করেছেন।');
    $creds=array('user_login'=>sanitize_text_field(wp_unslash($_POST['login']??'')),'user_password'=>(string)($_POST['password']??''),'remember'=>!empty($_POST['remember']));
    $signed=wp_signon($creds,is_ssl());
    if(is_wp_error($signed)) $fail('লগইন তথ্য সঠিক নয়। আবার চেষ্টা করুন।');
    wp_safe_redirect(home_url('/account/')); exit;
  }

  if($action==='register') {
    if(is_user_logged_in()) $fail('আপনি ইতোমধ্যে লগইন করেছেন।');
    $bn=sanitize_text_field(wp_unslash($_POST['name_bn']??''));
    $en=sanitize_text_field(wp_unslash($_POST['name_en']??''));
    $phone=sanitize_text_field(wp_unslash($_POST['phone']??''));
    $email=sanitize_email(wp_unslash($_POST['email']??''));
    $pass=(string)($_POST['password']??'');
    if(!$bn||!$en||!$phone||!is_email($email)||strlen($pass)<8||empty($_POST['policy'])) $fail('সব তথ্য সঠিকভাবে পূরণ করুন। পাসওয়ার্ড কমপক্ষে ৮ অক্ষরের হতে হবে এবং নীতিমালায় সম্মতি প্রয়োজন।');
    if(email_exists($email)) $fail('এই ইমেইল দিয়ে আগে থেকেই অ্যাকাউন্ট আছে।');
    $base=sanitize_user(current(explode('@',$email)),true); if(!$base) $base='reader';
    $username=$base; $n=1; while(username_exists($username)){ $username=$base.$n; $n++; }
    $uid=wp_insert_user(array('user_login'=>$username,'user_pass'=>$pass,'user_email'=>$email,'display_name'=>$bn,'role'=>'dn_reader'));
    if(is_wp_error($uid)) $fail($uid->get_error_message());
    update_user_meta($uid,'dn_name_bn',$bn); update_user_meta($uid,'dn_name_en',$en); update_user_meta($uid,'dn_phone',$phone);
    wp_set_current_user($uid); wp_set_auth_cookie($uid,true);
    wp_safe_redirect(add_query_arg('registered','1',home_url('/account/'))); exit;
  }

  if($action==='apply_rep') {
    if(!is_user_logged_in()) $fail('প্রতিনিধি হওয়ার আবেদন করতে আগে লগইন করুন।');
    $uid=get_current_user_id();
    if(get_user_meta($uid,'dn_rep_status',true)==='pending') $fail('আপনার প্রতিনিধি হওয়ার আবেদন পর্যালোচনায় রয়েছে।');
    if(in_array('dn_reporter',(array)wp_get_current_user()->roles,true)) $fail('আপনি ইতোমধ্যে অনুমোদিত প্রতিনিধি।');
    $district=sanitize_text_field(wp_unslash($_POST['district']??''));
    $area=sanitize_text_field(wp_unslash($_POST['area']??''));
    $bio=sanitize_textarea_field(wp_unslash($_POST['bio']??''));
    if(!$district||!$area) $fail('জেলা ও কর্মএলাকা পূরণ করুন।');
    update_user_meta($uid,'dn_rep_status','pending');
    update_user_meta($uid,'dn_rep_district',$district);
    update_user_meta($uid,'dn_rep_area',$area);
    update_user_meta($uid,'dn_rep_bio',$bio);
    update_user_meta($uid,'dn_rep_applied',current_time('mysql'));
    wp_safe_redirect(add_query_arg('rep_applied','1',$redirect)); exit;
  }

  if($action==='submit_news') {
    if(!is_user_logged_in()) $fail('সংবাদ জমা দিতে লগইন করুন।');
    $user=wp_get_current_user();
    if(!in_array('dn_reporter',(array)$user->roles,true) && !current_user_can('manage_options')) $fail('শুধু অনুমোদিত প্রতিনিধি সংবাদ জমা দিতে পারবেন।');
    $title=sanitize_text_field(wp_unslash($_POST['title']??''));
    $body=wp_kses_post(wp_unslash($_POST['body']??''));
    if(!$title||!$body) $fail('সংবাদের শিরোনাম ও বিস্তারিত লিখুন।');
    $id=wp_insert_post(array('post_type'=>'dn_submission','post_status'=>'pending','post_title'=>$title,'post_content'=>$body,'post_author'=>get_current_user_id()),true);
    if(is_wp_error($id)) $fail('সংবাদ জমা হয়নি। আবার চেষ্টা করুন।');
    wp_safe_redirect(add_query_arg('news_sent','1',$redirect)); exit;
  }

  if($action==='chat_send') {
    if(!is_user_logged_in()) $fail('ডেস্কে বার্তা পাঠাতে লগইন করুন।');
    $body=sanitize_textarea_field(wp_unslash($_POST['message']??''));
    if(!$body) $fail('বার্তা লিখুন।');
    $id=wp_insert_post(array('post_type'=>'dn_desk_message','post_status'=>'publish','post_title'=>'Desk message','post_content'=>$body,'post_author'=>get_current_user_id()),true);
    if(is_wp_error($id)) $fail('বার্তা পাঠানো যায়নি।');
    update_post_meta($id,'dn_chat_user',get_current_user_id());
    update_post_meta($id,'dn_chat_sender','member');
    wp_safe_redirect(add_query_arg('message_sent','1',$redirect)); exit;
  }
}
add_action('init','dn_portal_handle_front_actions',20);

function dn_portal_render_notice() {
  if(isset($_GET['dn_notice'])) echo dn_portal_notice(sanitize_text_field(wp_unslash($_GET['dn_notice'])),'error');
  foreach(array('registered'=>'নিবন্ধন সম্পন্ন হয়েছে। আপনি এখন লগইন করেছেন।','rep_applied'=>'প্রতিনিধি হওয়ার আবেদন জমা হয়েছে। প্রশাসকের অনুমোদনের অপেক্ষায় থাকুন।','news_sent'=>'সংবাদ ডেস্কে জমা হয়েছে। অনুমোদনের আগে প্রকাশ হবে না।','message_sent'=>'আপনার বার্তা নিউজ ডেস্কে পাঠানো হয়েছে।') as $key=>$msg) {
    if(isset($_GET[$key])) echo dn_portal_notice($msg);
  }
}

function dn_portal_register_shortcode() {
  if(is_user_logged_in()) return dn_portal_account_shortcode();
  ob_start(); echo dn_portal_styles(); echo '<div class="dn-portal"><div class="dn-panel"><h2>দিগন্ত নিউজ — সদস্য নিবন্ধন</h2><div class="dn-steps"><span class="dn-step active">১. পরিচিতি</span><span class="dn-step active">২. যোগাযোগ</span><span class="dn-step active">৩. নিরাপত্তা</span></div>';
  dn_portal_render_notice();
  echo '<form method="post"><input type="hidden" name="dn_portal_action" value="register">'; wp_nonce_field('dn_portal_register','dn_portal_nonce');
  echo '<div class="dn-form-grid"><label class="dn-field">বাংলা পূর্ণ নাম<input required name="name_bn" autocomplete="name"></label><label class="dn-field">English Full Name<input required name="name_en" autocomplete="name"></label><label class="dn-field">মোবাইল নম্বর<input required name="phone" type="tel" autocomplete="tel"></label><label class="dn-field">ইমেইল<input required name="email" type="email" autocomplete="email"></label><label class="dn-field">পাসওয়ার্ড (কমপক্ষে ৮ অক্ষর)<input required name="password" type="password" minlength="8" autocomplete="new-password"></label></div><label class="dn-field"><span><input required type="checkbox" name="policy" value="1"> আমার দেওয়া তথ্য সঠিক এবং ওয়েবসাইটের নীতিমালা মেনে চলতে সম্মত।</span></label><button class="dn-btn" type="submit">নিবন্ধন সম্পন্ন করুন</button></form><p class="dn-muted">ফোন OTP বাধ্যতামূলক নয়। নিবন্ধনের পর স্বয়ংক্রিয়ভাবে অ্যাকাউন্টে প্রবেশ করবেন।</p><p>আগে সদস্য হয়েছেন? <a href="'.esc_url(home_url('/login/')).'">লগইন করুন</a></p></div></div>';
  return ob_get_clean();
}
add_shortcode('digonto_register','dn_portal_register_shortcode');

function dn_portal_login_shortcode() {
  if(is_user_logged_in()) return dn_portal_account_shortcode();
  ob_start(); echo dn_portal_styles(); echo '<div class="dn-portal"><div class="dn-panel"><h2>সদস্য লগইন</h2>'; dn_portal_render_notice();
  echo '<form method="post"><input type="hidden" name="dn_portal_action" value="login">'; wp_nonce_field('dn_portal_login','dn_portal_nonce');
  echo '<label class="dn-field">ইমেইল বা ইউজারনেম<input required name="login" autocomplete="username"></label><label class="dn-field">পাসওয়ার্ড<input required type="password" name="password" autocomplete="current-password"></label><label><input type="checkbox" name="remember" value="1"> আমাকে লগইন রাখুন</label><p><button class="dn-btn">লগইন</button></p></form><p>নতুন সদস্য? <a href="'.esc_url(home_url('/register/')).'">নিবন্ধন করুন</a></p></div></div>';
  return ob_get_clean();
}
add_shortcode('digonto_login','dn_portal_login_shortcode');

function dn_portal_account_shortcode() {
  if(!is_user_logged_in()) return '<div class="dn-portal"><div class="dn-panel"><p>আপনার অ্যাকাউন্ট দেখতে <a href="'.esc_url(wp_login_url()).'">লগইন করুন</a>।</p></div></div>';
  $u=wp_get_current_user(); $uid=$u->ID; $status=get_user_meta($uid,'dn_rep_status',true);
  ob_start(); echo dn_portal_styles(); echo '<div class="dn-portal"><div class="dn-panel"><h2>আমার অ্যাকাউন্ট</h2><p><strong>'.esc_html(get_user_meta($uid,'dn_name_bn',true)?:$u->display_name).'</strong></p><p>'.esc_html($u->user_email).' · '.esc_html(get_user_meta($uid,'dn_phone',true)).'</p><p class="dn-muted">সদস্য আইডি: '.esc_html($uid).'</p>';
  if(in_array('dn_reporter',(array)$u->roles,true)) {
    $rep_id=get_user_meta($uid,'dn_rep_id',true);
    $rep_type=get_user_meta($uid,'dn_rep_type',true);
    $rep_designation=get_user_meta($uid,'dn_rep_designation',true);
    echo '<p>'.dn_portal_notice('আপনার প্রতিনিধি অ্যাকাউন্ট অনুমোদিত।').'</p>';
    echo '<div class="dn-idcard"><div style="border:2px solid #0876a8;border-radius:14px;padding:18px;max-width:420px;background:linear-gradient(135deg,#fff,#edf7fb)"><h3 style="color:#0876a8">দিগন্ত নিউজ</h3><p><strong>'.esc_html(get_user_meta($uid,'dn_name_bn',true)?:$u->display_name).'</strong></p><p>'.esc_html($rep_designation?:$rep_type).'</p><p>প্রতিনিধি আইডি: <strong>'.esc_html($rep_id).'</strong></p><p>'.esc_html(get_user_meta($uid,'dn_rep_district',true)).' · '.esc_html(get_user_meta($uid,'dn_rep_area',true)).'</p></div><button type="button" class="dn-btn" onclick="window.print()">আইডি কার্ড প্রিন্ট / PDF</button></div>';
    echo '<style>@media print{body *{visibility:hidden!important}.dn-idcard,.dn-idcard *{visibility:visible!important}.dn-idcard{position:absolute;left:0;top:0;width:100%}.dn-idcard button{display:none!important}}</style>';
  }
  elseif($status==='pending') echo dn_portal_notice('প্রতিনিধি হওয়ার আবেদন পর্যালোচনায় রয়েছে।');
  elseif($status==='rejected') echo dn_portal_notice('আপনার আগের আবেদন অনুমোদিত হয়নি। নতুন করে আবেদন করতে পারেন।','error');
  else { echo '<h3>প্রতিনিধি হতে আবেদন</h3><form method="post"><input type="hidden" name="dn_portal_action" value="apply_rep">'; wp_nonce_field('dn_portal_apply_rep','dn_portal_nonce'); echo '<div class="dn-form-grid"><label class="dn-field">জেলা<input required name="district"></label><label class="dn-field">কর্মএলাকা/উপজেলা<input required name="area"></label></div><label class="dn-field">নিজের পরিচিতি<textarea name="bio"></textarea></label><button class="dn-btn">আবেদন জমা দিন</button></form>'; }
  if(in_array('dn_reporter',(array)$u->roles,true)) echo '<p><a class="dn-btn" href="'.esc_url(get_permalink(get_page_by_path('news-submit'))?:home_url('/news-submit/')).'">সংবাদ জমা দিন</a></p>';
  echo '<p><a href="'.esc_url(wp_logout_url(home_url('/'))).'">লগআউট</a></p></div></div>';
  return ob_get_clean();
}
add_shortcode('digonto_account','dn_portal_account_shortcode');

function dn_portal_submit_shortcode() {
  if(!is_user_logged_in()||(!in_array('dn_reporter',(array)wp_get_current_user()->roles,true)&&!current_user_can('manage_options'))) return '<div class="dn-portal"><div class="dn-panel">সংবাদ জমা দিতে অনুমোদিত প্রতিনিধি হিসেবে লগইন করুন।</div></div>';
  ob_start(); echo dn_portal_styles(); echo '<div class="dn-portal"><div class="dn-panel"><h2>সংবাদ জমা দিন</h2>'; dn_portal_render_notice(); echo '<form method="post"><input type="hidden" name="dn_portal_action" value="submit_news">'; wp_nonce_field('dn_portal_submit_news','dn_portal_nonce'); echo '<label class="dn-field">সংবাদের শিরোনাম<input required name="title"></label><label class="dn-field">সংবাদের বিস্তারিত<textarea required name="body"></textarea></label><button class="dn-btn">সম্পাদকের কাছে পাঠান</button><p class="dn-muted">আপনার সংবাদ প্রশাসকের অনুমোদনের পর প্রকাশিত হবে।</p></form></div></div>';
  return ob_get_clean();
}
add_shortcode('digonto_submit_news','dn_portal_submit_shortcode');

function dn_portal_chat_shortcode() {
  if(!is_user_logged_in()) return '<div class="dn-portal"><div class="dn-panel">ডেস্কে যোগাযোগ করতে <a href="'.esc_url(wp_login_url()).'">লগইন করুন</a>।</div></div>';
  $uid=get_current_user_id(); $messages=get_posts(array('post_type'=>'dn_desk_message','post_status'=>'publish','numberposts'=>100,'meta_key'=>'dn_chat_user','meta_value'=>$uid,'orderby'=>'date','order'=>'ASC'));
  ob_start(); echo dn_portal_styles(); echo '<div class="dn-portal"><div class="dn-panel"><h2>নিউজ ডেস্কের সঙ্গে যোগাযোগ</h2><div class="dn-chat-list">';
  foreach($messages as $m){$mine=get_post_meta($m->ID,'dn_chat_sender',true)==='member'; echo '<div class="dn-chat-bubble '.($mine?'mine':'').'">'.esc_html($m->post_content).'<div class="dn-chat-meta">'.($mine?'আপনি':'নিউজ ডেস্ক').' · '.esc_html(get_the_date('d M, g:i a',$m)).'</div></div>';}
  if(!$messages) echo '<p class="dn-muted">এখনো কোনো বার্তা নেই। নিচে বার্তা লিখে ডেস্কে যোগাযোগ করুন।</p>';
  echo '</div><form method="post"><input type="hidden" name="dn_portal_action" value="chat_send">'; wp_nonce_field('dn_portal_chat_send','dn_portal_nonce'); echo '<label class="dn-field">বার্তা<textarea required name="message"></textarea></label><button class="dn-btn">বার্তা পাঠান</button></form></div></div>';
  return ob_get_clean();
}
add_shortcode('digonto_desk_chat','dn_portal_chat_shortcode');

function dn_portal_members_page() {
  if(!current_user_can('manage_options')) return;
  $users=get_users(array('role__in'=>array('dn_reader','dn_reporter'),'number'=>200,'orderby'=>'registered','order'=>'DESC'));
  echo '<div class="wrap"><h1>নিবন্ধিত সদস্য ব্যবস্থাপনা</h1><p>পাঠক ও প্রতিনিধির অ্যাকাউন্ট তালিকা। WordPress-এর Users অংশ থেকে প্রয়োজন হলে সদস্যের অ্যাকাউন্ট সম্পাদনা করুন।</p><table class="widefat striped"><thead><tr><th>নাম</th><th>মোবাইল</th><th>ইমেইল</th><th>অ্যাকাউন্ট</th><th>নিবন্ধন</th></tr></thead><tbody>';
  foreach($users as $u) echo '<tr><td>'.esc_html(get_user_meta($u->ID,'dn_name_bn',true)?:$u->display_name).'</td><td>'.esc_html(get_user_meta($u->ID,'dn_phone',true)).'</td><td>'.esc_html($u->user_email).'</td><td>'.(in_array('dn_reporter',(array)$u->roles,true)?'অনুমোদিত প্রতিনিধি':'পাঠক').'</td><td>'.esc_html(mysql2date('d-m-Y',$u->user_registered)).'</td></tr>';
  echo '</tbody></table></div>';
}

function dn_portal_representatives_page() {
  if(!current_user_can('manage_options')) return;
  if(isset($_POST['dn_rep_decision'],$_POST['user_id'])&&check_admin_referer('dn_rep_decision_action')) {
    $uid=absint($_POST['user_id']); $user=get_user_by('id',$uid);
    if($user) {
      if($_POST['dn_rep_decision']==='approve') {
        $user->set_role('dn_reporter'); update_user_meta($uid,'dn_rep_status','approved');
        $type=sanitize_text_field(wp_unslash($_POST['rep_type']??'উপজেলা প্রতিনিধি'));
        $designation=sanitize_text_field(wp_unslash($_POST['rep_designation']??''));
        $custom_id=sanitize_text_field(wp_unslash($_POST['rep_custom_id']??''));
        update_user_meta($uid,'dn_rep_type',$type);
        update_user_meta($uid,'dn_rep_designation',$designation);
        if($custom_id) update_user_meta($uid,'dn_rep_id',$custom_id);
        elseif(!get_user_meta($uid,'dn_rep_id',true)) update_user_meta($uid,'dn_rep_id','DN'.str_pad((string)$uid,5,'0',STR_PAD_LEFT));
      } elseif($_POST['dn_rep_decision']==='reject') update_user_meta($uid,'dn_rep_status','rejected');
    }
  }
  $users=get_users(array('meta_key'=>'dn_rep_status','meta_value'=>'pending','number'=>200));
  echo '<div class="wrap"><h1>প্রতিনিধি ব্যবস্থাপনা</h1><p>প্রতিনিধি আবেদনের যাচাই ও অনুমোদন এখান থেকে করুন।</p><table class="widefat striped"><thead><tr><th>নাম</th><th>ফোন/ইমেইল</th><th>জেলা/এলাকা</th><th>পরিচিতি</th><th>সিদ্ধান্ত</th></tr></thead><tbody>';
  foreach($users as $u) {
    echo '<tr><td>'.esc_html(get_user_meta($u->ID,'dn_name_bn',true)?:$u->display_name).'</td><td>'.esc_html(get_user_meta($u->ID,'dn_phone',true)).'<br>'.esc_html($u->user_email).'</td><td>'.esc_html(get_user_meta($u->ID,'dn_rep_district',true)).' / '.esc_html(get_user_meta($u->ID,'dn_rep_area',true)).'</td><td>'.esc_html(get_user_meta($u->ID,'dn_rep_bio',true)).'</td><td><form method="post">';
    wp_nonce_field('dn_rep_decision_action');
    echo '<input type="hidden" name="user_id" value="'.esc_attr($u->ID).'"><select name="rep_type"><option>উপজেলা প্রতিনিধি</option><option>জেলা প্রতিনিধি</option><option>স্টাফ রিপোর্টার</option><option>বিশেষ প্রতিনিধি</option></select><p><input name="rep_designation" placeholder="পদবি (ঐচ্ছিক)"></p><p><input name="rep_custom_id" placeholder="কাস্টম আইডি (ঐচ্ছিক)"></p><button class="button button-primary" name="dn_rep_decision" value="approve">অনুমোদন</button> <button class="button" name="dn_rep_decision" value="reject">প্রত্যাখ্যান</button></form></td></tr>';
  }
  if(!$users) echo '<tr><td colspan="5">অপেক্ষমাণ কোনো আবেদন নেই।</td></tr>';
  echo '</tbody></table><h2>অনুমোদিত প্রতিনিধি</h2>';
  $approved=get_users(array('role'=>'dn_reporter','number'=>300));
  echo '<table class="widefat striped"><thead><tr><th>প্রতিনিধি আইডি</th><th>নাম</th><th>ধরন/পদবি</th><th>জেলা</th><th>এলাকা</th><th>ইমেইল</th></tr></thead><tbody>';
  foreach($approved as $u) echo '<tr><td>'.esc_html(get_user_meta($u->ID,'dn_rep_id',true)).'</td><td>'.esc_html(get_user_meta($u->ID,'dn_name_bn',true)?:$u->display_name).'</td><td>'.esc_html(get_user_meta($u->ID,'dn_rep_type',true)).' '.esc_html(get_user_meta($u->ID,'dn_rep_designation',true)).'</td><td>'.esc_html(get_user_meta($u->ID,'dn_rep_district',true)).'</td><td>'.esc_html(get_user_meta($u->ID,'dn_rep_area',true)).'</td><td>'.esc_html($u->user_email).'</td></tr>';
  echo '</tbody></table></div>';
}

function dn_portal_submissions_page() {
  if(!current_user_can('manage_options')) return;
  if(isset($_POST['dn_publish_submission'],$_POST['submission_id'])&&check_admin_referer('dn_publish_submission_action')) {
    $sid=absint($_POST['submission_id']); $submission=get_post($sid);
    if($submission && $submission->post_type==='dn_submission' && current_user_can('edit_post',$sid)) {
      set_post_type($sid,'post');
      wp_update_post(array('ID'=>$sid,'post_status'=>'publish'));
    }
  }
  $items=get_posts(array('post_type'=>'dn_submission','post_status'=>array('pending','publish','draft'),'numberposts'=>100,'orderby'=>'date','order'=>'DESC'));
  echo '<div class="wrap"><h1>প্রতিনিধিদের জমা দেওয়া সংবাদ</h1><table class="widefat striped"><thead><tr><th>শিরোনাম</th><th>প্রতিনিধি</th><th>তারিখ</th><th>অবস্থা</th><th>ব্যবস্থা</th></tr></thead><tbody>';
  foreach($items as $p) {
    $edit=get_edit_post_link($p->ID); $approve=admin_url('post.php?post='.$p->ID.'&action=edit');
    echo '<tr><td>'.esc_html($p->post_title).'</td><td>'.esc_html(get_the_author_meta('display_name',$p->post_author)).'</td><td>'.esc_html(get_the_date('d-m-Y',$p)).'</td><td>'.esc_html(get_post_status_object($p->post_status)->label).'</td><td><a class="button" href="'.esc_url($edit?:$approve).'">সম্পাদনা</a> ';
    if($p->post_status==='pending') { echo '<form method="post" style="display:inline">'; wp_nonce_field('dn_publish_submission_action'); echo '<input type="hidden" name="submission_id" value="'.esc_attr($p->ID).'"><button class="button button-primary" name="dn_publish_submission" value="1">প্রকাশ করুন</button></form>'; }
    echo '</td></tr>';
  }
  if(!$items) echo '<tr><td colspan="5">কোনো সংবাদ জমা হয়নি।</td></tr>';
  echo '</tbody></table><p class="description">প্রকাশের আগে সংবাদ সম্পাদনা করে প্রয়োজনীয় ছবি ও ক্যাটাগরি যোগ করুন।</p></div>';
}

function dn_portal_statistics_page() {
  if(!current_user_can('manage_options')) return;
  global $wpdb;
  $published=(int)$wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->posts} WHERE post_type='post' AND post_status='publish'");
  $pending=(int)$wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->posts} WHERE post_type IN ('post','dn_submission') AND post_status='pending'");
  $draft=(int)$wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->posts} WHERE post_type='post' AND post_status='draft'");
  $readers=count(get_users(array('role'=>'dn_reader','fields'=>'ID')));
  $reporters=count(get_users(array('role'=>'dn_reporter','fields'=>'ID')));
  $views=(int)$wpdb->get_var("SELECT SUM(CAST(pm.meta_value AS UNSIGNED)) FROM {$wpdb->postmeta} pm INNER JOIN {$wpdb->posts} p ON p.ID=pm.post_id WHERE pm.meta_key='dn_views' AND p.post_type='post'");
  echo '<div class="wrap"><h1>সংবাদ পরিসংখ্যান</h1><div class="dn-stat-grid">';
  foreach(array('প্রকাশিত সংবাদ'=>$published,'অনুমোদনের অপেক্ষায়'=>$pending,'খসড়া সংবাদ'=>$draft,'মোট পাঠক'=>$readers,'অনুমোদিত প্রতিনিধি'=>$reporters,'সংবাদ দেখা হয়েছে'=>$views) as $label=>$number) echo '<div class="dn-stat"><strong>'.number_format_i18n($number).'</strong>'.esc_html($label).'</div>';
  echo '</div><h2>সর্বাধিক পঠিত সংবাদ</h2><table class="widefat striped"><thead><tr><th>শিরোনাম</th><th>দেখা হয়েছে</th></tr></thead><tbody>';
  $top=get_posts(array('post_type'=>'post','post_status'=>'publish','numberposts'=>15,'meta_key'=>'dn_views','orderby'=>'meta_value_num','order'=>'DESC'));
  foreach($top as $p) echo '<tr><td><a href="'.esc_url(get_edit_post_link($p->ID)).'">'.esc_html($p->post_title).'</a></td><td>'.number_format_i18n((int)get_post_meta($p->ID,'dn_views',true)).'</td></tr>';
  if(!$top) echo '<tr><td colspan="2">এখনো পাঠসংখ্যার তথ্য নেই।</td></tr>';
  echo '</tbody></table><p class="description">পাঠসংখ্যা এই প্লাগইন সক্রিয় হওয়ার পর থেকে গণনা হবে; ক্যাশিং/বট ফিল্টার অনুযায়ী প্রকৃত পাঠকের সংখ্যা ভিন্ন হতে পারে।</p></div>';
}

function dn_portal_admin_chat_page() {
  if(!current_user_can('manage_options')) return;
  if(isset($_POST['dn_admin_reply'],$_POST['user_id'])&&check_admin_referer('dn_admin_chat_reply')) {
    $uid=absint($_POST['user_id']); $body=sanitize_textarea_field(wp_unslash($_POST['dn_admin_reply']));
    if($uid&&$body) {
      $id=wp_insert_post(array('post_type'=>'dn_desk_message','post_status'=>'publish','post_title'=>'Desk reply','post_content'=>$body,'post_author'=>get_current_user_id()));
      if($id&&!is_wp_error($id)){update_post_meta($id,'dn_chat_user',$uid);update_post_meta($id,'dn_chat_sender','desk');}
    }
  }
  $messages=get_posts(array('post_type'=>'dn_desk_message','post_status'=>'publish','numberposts'=>300,'orderby'=>'date','order'=>'DESC'));
  $threads=array(); foreach($messages as $m){$uid=(int)get_post_meta($m->ID,'dn_chat_user',true); if($uid&&!isset($threads[$uid])) $threads[$uid]=$m;}
  echo '<div class="wrap"><h1>নিউজ ডেস্ক — সদস্য বার্তা</h1>';
  if(!$threads) echo '<p>এখনো কোনো বার্তা নেই।</p>';
  foreach($threads as $uid=>$latest) {
    $u=get_user_by('id',$uid); if(!$u) continue;
    $all=get_posts(array('post_type'=>'dn_desk_message','post_status'=>'publish','numberposts'=>100,'meta_key'=>'dn_chat_user','meta_value'=>$uid,'orderby'=>'date','order'=>'ASC'));
    echo '<div class="card" style="max-width:900px;padding:16px;margin:16px 0"><h2>'.esc_html(get_user_meta($uid,'dn_name_bn',true)?:$u->display_name).' — '.esc_html(get_user_meta($uid,'dn_phone',true)).'</h2><div style="max-height:280px;overflow:auto">';
    foreach($all as $m) echo '<p><strong>'.(get_post_meta($m->ID,'dn_chat_sender',true)==='desk'?'ডেস্ক':'সদস্য').':</strong> '.esc_html($m->post_content).' <small>'.esc_html(get_the_date('d-m-Y H:i',$m)).'</small></p>';
    echo '</div><form method="post">'; wp_nonce_field('dn_admin_chat_reply'); echo '<input type="hidden" name="user_id" value="'.esc_attr($uid).'"><textarea class="large-text" rows="3" name="dn_admin_reply" required placeholder="ডেস্কের উত্তর লিখুন"></textarea><p><button class="button button-primary">উত্তর পাঠান</button></p></form></div>';
  }
  echo '</div>';
}

function dn_portal_admin_styles() {
  $screen=get_current_screen();
  if($screen && strpos($screen->id,'dn-statistics')!==false) echo '<style>.dn-stat-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:14px;margin:20px 0}.dn-stat{background:#fff;border:1px solid #dfe7ec;border-radius:10px;padding:18px}.dn-stat strong{display:block;font-size:28px;color:#0876a8;margin-bottom:5px}</style>';
}
add_action('admin_head','dn_portal_admin_styles');

function dn_portal_count_views() {
  if(is_singular('post') && !is_preview() && !is_user_logged_in()) {
    $id=get_queried_object_id(); if($id) {
      $count=(int)get_post_meta($id,'dn_views',true);
      update_post_meta($id,'dn_views',$count+1);
    }
  }
}
add_action('template_redirect','dn_portal_count_views',20);

/**
 * Add helper links and document the required shortcodes.
 */
function dn_portal_dashboard_links($content) {
  if(!is_page()||!in_the_loop()||!is_main_query()) return $content;
  return $content;
}
add_filter('the_content','dn_portal_dashboard_links',20);
