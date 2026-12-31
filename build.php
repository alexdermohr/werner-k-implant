<?php
if(PHP_SAPI!=='cli') exit(1);
require __DIR__.'/render.php';
$target=$argv[1]??__DIR__.'/docs';
foreach(ki_data() as $lang=>$site){
    foreach($site['pages'] as $slug=>$page){
        $dest=$target.'/'.ki_path($lang,$slug);
        if(!is_dir($dest)&&!mkdir($dest,0755,true)) throw new Exception($dest);
        ob_start();
        ki_render($lang,$slug);
        $html=ob_get_clean();
        if(file_put_contents($dest.'index.html',$html)===false) throw new Exception($dest);
    }
}
touch($target.'/.nojekyll');
