<?php
defined('ABSPATH') || exit;
require_once ABSPATH.'wp-admin/includes/image.php';
add_role('demo_editor','Redaktion',array_fill_keys(['read','edit_pages','edit_published_pages','publish_pages','upload_files','edit_posts'],true));
$editor=wp_insert_user(['user_login'=>'redaktion','user_pass'=>wp_generate_password(40,true,true),'display_name'=>'Redaktion','role'=>'demo_editor']);
if(is_wp_error($editor))throw new Exception('Redaktion');
wp_set_current_user($editor);
update_user_meta($editor,'wp_persisted_preferences',['core/edit-post'=>['welcomeGuide'=>false,'fullscreenMode'=>false],'core/edit-site'=>['welcomeGuide'=>false]]);
update_user_meta($editor,'show_welcome_panel',0);
update_option('blog_public','0');
update_option('blogdescription','Lokale Testkopie');
update_option('default_comment_status','closed');
update_option('default_ping_status','closed');
update_option('timezone_string','Europe/Berlin');
update_option('permalink_structure','/%postname%/');
$GLOBALS['wp_rewrite']->init();
function demo_page($title,$slug,$body,$parent=0){
    $id=wp_insert_post(wp_slash(['post_type'=>'page','post_status'=>'publish','post_title'=>$title,'post_name'=>$slug,'post_parent'=>$parent,'post_content'=>$body,'post_author'=>get_current_user_id()]),true);
    if(is_wp_error($id))throw new Exception('Seite');
    return $id;
}
function demo_media($file){
    static $files=[];
    if(isset($files[$file]))return $files[$file];
    $item=wp_upload_bits(basename($file),null,file_get_contents(__DIR__.'/'.$file));
    if($item['error'])throw new Exception('Mediendatei');
    $mime=wp_check_filetype($item['file'])['type'];
    $id=wp_insert_attachment(['post_title'=>pathinfo($file,PATHINFO_FILENAME),'post_mime_type'=>$mime,'post_status'=>'inherit','post_author'=>get_current_user_id()],$item['file']);
    wp_update_attachment_metadata($id,wp_generate_attachment_metadata($id,$item['file']));
    return $files[$file]=$id;
}
add_filter('intermediate_image_sizes_advanced',static fn($sizes)=>array_intersect_key($sizes,['thumbnail'=>true]));
update_option('blogname','K-Implant');
$groups=[];
$map=[];
foreach(json_decode(file_get_contents(__DIR__.'/data.json'),true,512,JSON_THROW_ON_ERROR) as $lang=>$values){
    $language=['de'=>'Deutsch','en'=>'English','ru'=>'Русский'][$lang];
    foreach($values['pages'] as $key=>$page){
        $home=$key==='home';
        $body=$page['body']?"<!-- wp:paragraph -->\n<p>".esc_html($page['body'])."</p>\n<!-- /wp:paragraph -->":'';
        $parent=($home||$lang==='de')?0:$map[$lang]['home'];
        $id=demo_page($page['title'],$home?($lang==='de'?'start':$lang):$key,$body,$parent);
        $map[$lang][$key]=$id;
        if($page['art'])set_post_thumbnail($id,demo_media('assets/'.$page['art'].'.webp'));
        $groups[$language][$id]=$home?'Startseite':(isset($values['detail'][$key])?'Produktseite':(isset($values['groups'][$key])?'Produktgruppe':'Seite'));
    }
}
update_option('ki_pages',$map);
$front=$map['de']['home'];
update_option('show_on_front','page');
update_option('page_on_front',$front);
update_option('demo_groups',$groups);
flush_rewrite_rules(false);
