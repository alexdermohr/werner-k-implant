<?php
function ki_path($l,$s){return ($l==='de'?'':"$l/").($s==='home'?'':"$s/");}
function ki_data(){
    static $data;
    return $data??=json_decode(file_get_contents(__DIR__.'/data.json'),true,512,JSON_THROW_ON_ERROR);
}
function ki_render($lang,$slug,$ids=[]){
    $all=ki_data();
    ['pages'=>$pages,'groups'=>$groups,'detail'=>$detail,'legal'=>$legal]=$all[$lang];
    $t=fn(...$strings)=>$strings[array_search($lang,['de','en','ru'])];
    $h=fn($s)=>htmlspecialchars($s,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');
    $root=str_repeat('../',substr_count(ki_path($lang,$slug),'/'))?:'./';
    $assets=$ids?get_stylesheet_directory_uri().'/assets/':$root.'assets/';
    $url=static function($s,$l=null)use($lang,$all,$root,$ids,$h,$detail){
        $l??=$lang;
        if(!isset($all[$l]['pages'][$s])) $s=$detail[$s]??'home';
        return $h($ids?get_permalink($ids[$l][$s]):$root.ki_path($l,$s));
    };
    $name=fn($s)=>$h($ids?get_the_title($ids[$lang][$s]):$pages[$s]['title']);
    $site='https://www.k-implant.de/';
    $outside=fn($p)=>$h($site.$p);
    $nav=['produkte','patienten','aktuelles','unternehmen'];
    $p=$pages[$slug];
    $group=$detail[$slug]??(isset($groups[$slug])?$slug:'');
    $section=$group?'produkte':$slug;
    $art=$ids?get_the_post_thumbnail_url($ids[$lang][$slug],'full'):($p['art']?$assets.$p['art'].'.webp':'');
    $body=$ids?apply_filters('the_content',get_post_field('post_content',$ids[$lang][$slug])):($p['body']?'<p>'.$h($p['body']).'</p>':'');
    $study=$t('Designstudie','Design study','Дизайн-концепция');
    $symbol=$t('KI-Symbolbilder · Keine Produktabbildungen','AI illustrations · No actual products shown','Иллюстрации ИИ · Условные изображения');
    $more=$t('Alle Produkte','All products','Вся продукция');
    $search=$t('Suche','Search','Поиск');
    $country=$t('Standort wählen','Select location','Выбрать страну');
    $region=$outside($lang==='de'?'':$lang.'/');
    $home=$t('Startseite','Home','Главная');
    $original=$t('Beim Hersteller ansehen','View on manufacturer’s site','На сайте производителя');
    $logo='<a class="brand" href="'.$url('home').'" aria-label="K-implant · '.$home.'"><svg viewBox="0 0 124 56" aria-hidden="true"><path fill="currentColor" d="M1 1h11v22L33 1h14L24 25l24 29H33L12 28v26H1Z"/><g fill="none" stroke="currentColor" stroke-width="1.6"><path d="M53 2h41v31H53zM57 30L67 6h12l-9 12 13 12H71l-6-6-3 6ZM80 6h10M78 13h12M79 20h11M85 27h5"/></g><text x="52" y="51" fill="currentColor" font-family="Arial,sans-serif" font-size="17">implant</text></svg></a>';
    $link=static function($pair)use($url,$name,$outside,$h){
        [$path,$title]=$pair;
        if($path[0]==='@'){
            $s=substr($path,1);
            return '<a href="'.$url($s).'">'.$name($s).'<b>→</b></a>';
        }
        return '<a rel="external noreferrer" href="'.$outside($path).'">'.$h($title).'<b>↗</b></a>';
    };
    $list=static function($keys)use($url,$name,$group){
        foreach($keys as $s)echo '<a '.($group===$s?'class="active" ':'').'href="'.$url($s).'">'.$name($s).'<b>→</b></a>';
    };
?>
<!doctype html>
<html lang="<?=$lang?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex,nofollow,noarchive">
<meta name="referrer" content="same-origin">
<title><?=$name($slug)?> · K-implant · <?=$study?></title>
<link rel="icon" href="<?=$assets?>k.svg">
<link rel="stylesheet" href="<?=$assets?>site.css">
<script defer src="<?=$assets?>ui.js"></script>
</head>
<body>
<a class="skip" href="#main"><?=$t('Zum Inhalt','Skip to content','К содержанию')?></a>
<header>
<div class="utility"><div class="wrap flex">
<span class="flag"><?=$study?></span>
<?php if(!$ids): ?><a class="wp-start" target="_blank" rel="noopener noreferrer" href="https://playground.wordpress.net/?mode=seamless&amp;storage=temp&amp;blueprint-url=https://alexdermohr.github.io/werner-k-implant/redaktion.zip" title="<?=$t('Neue WordPress-Testkopie öffnen','Open a fresh WordPress copy','Открыть тестовую копию WordPress')?>">WordPress <span><?=$t('ausprobieren','demo','демо')?></span> ↗</a><?php endif ?>
<a class="loc" href="<?=$region?>"><?=$country?> ↗</a>
<a href="<?=$url('kontakt')?>"><?=$name('kontakt')?></a>
<button id="find" aria-label="<?=$search?>"><svg viewBox="0 0 24 24" width="19" height="19" fill="none" stroke="currentColor" stroke-width="2"><circle cx="10" cy="10" r="7"/><path d="m15 15 7 7"/></svg><span><?=$search?></span></button>
<div class="langs"><?php foreach($all as $l=>$siteData): ?><a href="<?=$url($slug,$l)?>" hreflang="<?=$l?>" lang="<?=$l?>" <?=$l===$lang?'aria-current="true"':''?>><?=strtoupper($l)?></a><?php endforeach ?></div>
</div></div>
<div class="wrap mast flex"><?=$logo?>
<button class="menu" aria-controls="sections" aria-expanded="false"><?=$t('Menü','Menu','Меню')?> <i></i></button>
<nav id="sections" aria-label="<?=$t('Hauptmenü','Main menu','Меню')?>">
<?php foreach($nav as $s): ?>
<div class="navitem <?=$s===$section?'selected':''?>"><a href="<?=$url($s)?>"><?=$name($s)?></a>
<?php if($s==='produkte'): ?><button id="expand" aria-label="<?=$more?>" aria-controls="dropdown" aria-expanded="false"><span></span></button><?php endif ?>
</div>
<?php endforeach ?>
<div id="dropdown" hidden><div class="wrap grid links"><?php $list(array_keys($groups)) ?></div></div>
</nav>
</div>
</header>
<main id="main">
<?php if($slug==='home'): ?>
<section class="hero">
<?php if($art): ?><img src="<?=$h($art)?>" fetchpriority="high" alt=""><?php endif ?>
<div class="wrap">
<div class="eyebrow">K-implant GmbH</div>
<h1><?=$name('home')?></h1>
<a class="cta" href="<?=$url('produkte')?>"><?=$t('Produkte entdecken','Explore products','Смотреть продукцию')?> <b>→</b></a>
</div></section>
<section class="wrap overview">
<div class="lead"><?=$body?></div>
<div class="showcase">
<figure><img src="<?=$assets?>studio.webp" width="1983" height="793" alt=""><figcaption><?=$symbol?></figcaption></figure>
<div class="links"><?php $list(['knie','huefte','schulter']) ?><a class="all" href="<?=$url('produkte')?>"><?=$more?> <b>→</b></a></div>
</div></section>
<section class="band"><div class="wrap"><div class="eyebrow">K-implant</div><h2><?=$name('patienten')?></h2>
<a class="cta" href="<?=$url('patienten')?>"><?=$t('Zum Patientenbereich','For patients','Для пациентов')?> <b>→</b></a></div></section>
<?php else: ?>
<div class="wrap inside">
<div class="trail"><a href="<?=$url('home')?>"><?=$home?></a>
<?php if($group): ?> / <a href="<?=$url('produkte')?>"><?=$name('produkte')?></a><?php endif ?>
<?php if(isset($detail[$slug])): ?> / <a href="<?=$url($group)?>"><?=$name($group)?></a><?php endif ?>
 / <?=$name($slug)?></div>
<div class="<?=$group?'columns':'plain'?>">
<?php if($group): ?><aside><a class="eyebrow" href="<?=$url('produkte')?>"><?=$more?></a><div class="links"><?php $list(array_keys($groups)) ?></div></aside><?php endif ?>
<article>
<?php if($group): ?><div class="eyebrow"><?=$name(isset($detail[$slug])?$group:'produkte')?></div><?php endif ?>
<h1><?=$name($slug)?></h1>
<div class="copy"><?=$body?></div>
<?php if($art): ?><figure><img class="banner" src="<?=$h($art)?>" alt=""><figcaption><?=$symbol?></figcaption></figure><?php endif ?>
<?php if($slug==='produkte'): ?>
<button class="finder" data-search><?=$t('Produkt suchen','Find a product','Найти изделие')?> <b>→</b></button>
<div class="grid links"><?php $list(array_keys($groups)) ?></div>
<?php else: ?>
<?php if($slug==='kontakt'): ?><a class="phone" href="tel:+495131484260">+49 5131 484 260</a><?php endif ?>
<p class="note"><?=$t('↗ führt zu K-implant. Dort wählen Sie bei Bedarf zuerst Ihren Standort.','↗ opens K-implant’s website. You may first be asked to choose your location.','↗ открывает сайт K-implant. Сначала может потребоваться выбор страны.')?></p>
<div class="links entries">
<?php foreach($p['links'] as $entry)echo $link(isset($detail[$slug])&&$entry[0][0]!=='@'?[$entry[0],$original]:$entry); ?>
<?php if(isset($groups[$slug]))echo $link([$groups[$slug],$original]); ?>
</div>
<?php if(isset($detail[$slug])): ?>
<a class="cta" href="<?=$url('kontakt')?>"><?=$name('kontakt')?> <b>→</b></a>
<h2><?=$name($group)?></h2><div class="links"><?php foreach($pages[$group]['links'] as $entry)if($entry[0]!=='@'.$slug)echo $link($entry) ?></div>
<?php endif ?>
<?php endif ?>
</article></div></div>
<?php endif ?>
</main>
<footer><div class="wrap foot">
<div><?=$logo?><p>K-implant GmbH<br>Andreaestraße 52<br>30826 Garbsen</p></div>
<div><a href="<?=$url('kontakt')?>"><?=$name('kontakt')?> →</a><a href="<?=$region?>"><?=$country?> ↗</a><a href="<?=$url('unternehmen')?>"><?=$name('unternehmen')?> →</a></div>
<div><a href="<?=$url('aktuelles')?>"><?=$name('aktuelles')?> →</a><p><?=$t('Veranstaltungsarchiv','Event archive','Архив мероприятий')?> 2026<br>Minden · Berlin</p></div>
</div>
<div class="bottom"><div class="wrap flex"><span><?=$study?> · <?=$symbol?></span><span>k-implant.de &nbsp; <a href="<?=$outside($legal[0])?>"><?=$t('Impressum','Imprint','Выходные данные')?> ↗</a> &nbsp; <a href="<?=$outside($legal[1])?>"><?=$t('Datenschutz','Privacy','Конфиденциальность')?> ↗</a></span></div></div>
</footer>
<dialog id="searchbox" aria-label="<?=$search?>">
<div class="dialogtop flex"><input autofocus type="search" aria-label="<?=$search?>" placeholder="<?=$t('Produkte und Seiten suchen','Search products and pages','Поиск по сайту')?>"><button aria-label="<?=$t('Schließen','Close','Закрыть')?>">×</button></div>
<div class="results links"><?php
foreach($pages as $key=>$entry){
    if($key==='home')continue;
    $terms=$entry['body']??'';
    if($ids){
        $id=$ids[$lang][$key];
        $terms=get_post_status($id)==='publish'&&!post_password_required($id)
            ?wp_strip_all_tags(strip_shortcodes(get_post_field('post_content',$id))):'';
    }
    echo '<a href="'.$url($key).'" data-terms="'.$h($terms).'">'.$name($key).'<b>→</b></a>';
}
foreach($groups as $key=>$v)foreach($pages[$key]['links'] as $pair)if($pair[0][0]!=='@') echo $link($pair);
?><p hidden role="status"><?=$t('Keine Treffer. Versuchen Sie einen kürzeren Suchbegriff.','No results. Try a shorter search term.','Ничего не найдено. Сократите запрос.')?></p></div>
</dialog>
<?php if($ids): ?>
<form class="editor" method="post" action="<?=esc_url(home_url('/'))?>"><input type="hidden" name="ticket" value="<?=esc_attr(wp_create_nonce('kimplant-edit'))?>"><button name="kimplant_edit" value="<?=get_queried_object_id()?>">Seite bearbeiten ↗</button></form>
<?php endif ?>
</body></html>
<?php }
