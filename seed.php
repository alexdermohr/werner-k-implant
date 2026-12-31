<?php
// Only for an empty, isolated local preview with its own access guard.
if(PHP_SAPI!=='cli'||!getenv('KI_OWNER')) exit(1);
define('WP_INSTALLING',true);
require 'wp-load.php';
require_once ABSPATH.'wp-admin/includes/upgrade.php';
if(is_blog_installed()||wp_get_environment_type()!=='local'||!file_exists(WPMU_PLUGIN_DIR.'/preview.php')) exit(2);
wp_install('K-implant · Studie','verwaltung','demo@example.invalid',false,'',wp_generate_password(60,true,true),'de_DE');
foreach(['WPLANG'=>'de_DE','blog_public'=>'0','blogdescription'=>'Private Vorschau','default_comment_status'=>'closed','default_ping_status'=>'closed','permalink_structure'=>'/%postname%/','timezone_string'=>'Europe/Berlin'] as $k=>$v) update_option($k,$v);
$GLOBALS['wp_rewrite']->init();
wp_installing(false);
wp_set_current_user(1);
switch_theme('kimplant');
WP_Theme_JSON_Resolver::get_user_data_from_wp_global_styles(wp_get_theme(),true);
add_role('kimplant_redaktion','Produktredaktion',array_fill_keys(['read','edit_pages','edit_published_pages','publish_pages','upload_files'],true));
$editor=wp_insert_user(['user_login'=>'redaktion','user_pass'=>wp_generate_password(60,true,true),'display_name'=>'Produktredaktion','role'=>'kimplant_redaktion','user_email'=>'redaktion@example.invalid']);
if(is_wp_error($editor)) exit(3);
update_user_meta($editor,'wp_persisted_preferences',['core/edit-post'=>['welcomeGuide'=>false,'fullscreenMode'=>false],'core/edit-site'=>['welcomeGuide'=>false]]);
foreach(get_posts(['post_type'=>['page','post'],'post_status'=>'any','numberposts'=>-1]) as $demo) wp_update_post(['ID'=>$demo->ID,'post_status'=>'draft']);
require_once ABSPATH.'wp-admin/includes/image.php';
$theme=get_theme_root().'/kimplant';
foreach(['team','studio','gold'] as $art){
    $upload=wp_upload_bits("$art.webp",null,file_get_contents("$theme/assets/$art.webp"));
    if($upload['error']) throw new Exception($upload['error']);
    $id=wp_insert_attachment(['post_author'=>$editor,'post_title'=>"Symbolbild · $art",'post_mime_type'=>'image/webp','post_status'=>'inherit'],$upload['file']);
    wp_update_attachment_metadata($id,wp_generate_attachment_metadata($id,$upload['file']));
    $media[$art]=$id;
}
foreach(json_decode(file_get_contents("$theme/data.json"),true,512,JSON_THROW_ON_ERROR) as $lang=>$values){
    foreach($values['pages'] as $key=>$page){
        $home=$key==='home';
        $id=wp_insert_post(['post_type'=>'page','post_status'=>'publish','post_author'=>$editor,
          'post_title'=>$page['title'],'post_name'=>$home?($lang==='de'?'start':$lang):$key,
          'post_parent'=>($home||$lang==='de')?0:$map[$lang]['home'],
          'post_content'=>$page['body']?"<!-- wp:paragraph -->\n<p>".esc_html($page['body'])."</p>\n<!-- /wp:paragraph -->":''],true);
        if(is_wp_error($id)) throw new Exception($id->get_error_message());
        $map[$lang][$key]=$id;
        if($page['art']) set_post_thumbnail($id,$media[$page['art']]);
    }
}
update_option('ki_pages',$map);
update_option('page_on_front',$map['de']['home']);
update_option('show_on_front','page');
flush_rewrite_rules(false);
echo json_encode(array_map('count',$map));
