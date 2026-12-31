<?php
defined('ABSPATH') || exit;
add_filter('pre_wp_mail','__return_false');
add_filter('show_admin_bar','__return_false');
add_filter('load_remote_block_patterns','__return_false');
add_action('admin_menu',static function(){
    if(!current_user_can('manage_options')){
        foreach(['edit.php','edit-comments.php','tools.php'] as $menu) remove_menu_page($menu);
    }
    add_menu_page('Redaktion','Redaktion','edit_pages','redaktion','demo_overview','dashicons-edit-page',2);
},90);
function demo_overview(){
    if(!current_user_can('edit_pages'))return;
    $groups=get_option('demo_groups',[]);
    ?>
    <div class="wrap"><h1><?=esc_html(get_bloginfo('name'))?> · Redaktion</h1>
    <p>Wähle eine Seite, ändere Text oder Bild und klicke auf <strong>Speichern</strong>. Über „Seite anzeigen“ siehst du das Ergebnis.</p>
    <p>Diese Testkopie läuft nur in diesem Browser. Zum Zurücksetzen den Tab schließen und die Demo erneut starten. Bitte nur Testdateien verwenden.</p>
    <p><a class="button button-primary" href="<?=esc_url(admin_url('edit.php?post_type=page&page=ki-sprachen'))?>">Sprachübersicht öffnen →</a></p>
    <p>Zum Ausprobieren eignen sich die Startseite und die Produktseite „4Fit Primär-Allergieknie“. Ändere das Beitragsbild oder den Text und vergleiche die Sprachfassungen. Menü und Produktzuordnung sind vorgegeben.</p>
    <?php foreach($groups as $title=>$rows): ?>
    <h2><?=esc_html($title)?></h2>
    <table class="widefat striped" style="max-width:900px"><tbody>
    <?php foreach($rows as $id=>$hint): ?>
    <tr><td><strong><a href="<?=esc_url(get_edit_post_link($id,'raw'))?>"><?=esc_html(get_the_title($id))?></a></strong><br><?=esc_html($hint)?></td>
    <td style="width:100px"><a class="button button-primary" href="<?=esc_url(get_edit_post_link($id,'raw'))?>">Bearbeiten</a><br><a href="<?=esc_url(get_permalink($id))?>">Ansehen →</a></td></tr>
    <?php endforeach ?>
    </tbody></table>
    <?php endforeach ?></div>
    <?php
}
