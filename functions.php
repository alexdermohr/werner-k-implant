<?php
defined('ABSPATH') || exit;
add_action('after_setup_theme', static function(){
    add_theme_support('post-thumbnails');
    add_theme_support('responsive-embeds');
});

// One view of the existing page map. No separate translation records.
add_action('admin_menu', static function(){
    add_pages_page('Sprachübersicht', 'Sprachübersicht', 'edit_pages', 'ki-sprachen', 'ki_languages');
});
function ki_languages(){
    if(!current_user_can('edit_pages')) return;
    $map=get_option('ki_pages',[]);
    $languages=['de'=>'Deutsch','en'=>'Englisch','ru'=>'Russisch'];
    $slugs=[];
    foreach($languages as $code=>$label) $slugs+=($map[$code]??[]);
    $missing=isset($_GET['missing']);
    $base=admin_url('edit.php?post_type=page&page=ki-sprachen');
    ?>
    <div class="wrap"><h1>Sprachübersicht</h1>
    <p>Seitentitel öffnen die jeweilige Fassung im Editor. Änderungen bleiben in der privaten Vorschau.</p>
    <p><a class="button" href="<?=esc_url($missing?$base:add_query_arg('missing',1,$base))?>"><?=$missing?'Alle Seiten':'Nur unvollständige Sprachgruppen'?></a></p>
    <table class="widefat striped"><thead><tr>
    <?php foreach($languages as $label): ?><th scope="col"><?=esc_html($label)?></th><?php endforeach ?>
    </tr></thead><tbody>
    <?php foreach(array_keys($slugs) as $key):
        $cells=[];$incomplete=false;
        foreach($languages as $code=>$label){
            $id=(int)($map[$code][$key]??0);
            if(!$id||get_post_status($id)!=='publish'){
                $incomplete=true;
                $cells[]='<strong>Keine veröffentlichte Fassung</strong>';
            }else{
                $edit=get_edit_post_link($id,'raw');
                $title=esc_html(get_the_title($id));
                $cells[]=$edit?'<a lang="'.$code.'" href="'.esc_url($edit).'">'.$title.'</a>':$title;
            }
        }
        if(!$missing||$incomplete) echo '<tr><td>'.implode('</td><td>',$cells).'</td></tr>';
    endforeach ?>
    </tbody></table></div>
    <?php
}
