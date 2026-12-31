<?php
defined('ABSPATH') || exit;
require_once __DIR__.'/render.php';
$ids=get_option('ki_pages',[]);
foreach($ids as $language=>$map){
    $slug=array_search(get_queried_object_id(),$map,true);
    if($slug!==false && is_page()){
        ki_render($language,$slug,$ids);
        return;
    }
}
status_header(404);
echo '<a href="'.esc_url(home_url('/')).'">K-implant · Home</a>';
