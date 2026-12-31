import io,zipfile,json,re
from pathlib import Path
def pack(files):
    out=io.BytesIO()
    with zipfile.ZipFile(out,'w') as archive:
        for name,value in sorted(files.items()):
            assert not name.startswith('/') and '..' not in name
            data=value.encode() if isinstance(value,str) else value
            assert not re.search(rb'(?i)\.ts\.net|127\.0\.0\.1|/home/alex|WP_PASSWORD|ECKEL_OWNER|KI_OWNER|BEGIN PRIVATE KEY|github_pat_|Tailscale-User|wp-config\.php',data),name
            archive.writestr(zipfile.ZipInfo(name),data,compress_type=zipfile.ZIP_DEFLATED)
    return out.getvalue()
def bundle(files):
    blueprint={'landingPage':'/wp-admin/admin.php?page=redaktion','preferredVersions':{'php':'8.3','wp':'latest'},'features':{'networking':False},'steps':[
        {'step':'installTheme','themeData':{'resource':'bundled','path':'atelier.zip'},'options':{'activate':True}},
        {'step':'runPHP','code':"<?php require '/wordpress/wp-load.php'; require get_stylesheet_directory().'/setup.php';",'progress':{'caption':'Seiten und Musterbilder einrichten'}},
        {'step':'setSiteLanguage','language':'de_DE'},
        {'step':'login','username':'redaktion'}]}
    archive=pack({'blueprint.json':json.dumps(blueprint,ensure_ascii=False,indent=2),'atelier.zip':pack({'atelier/'+k:v for k,v in files.items()})})
    target=Path('docs/redaktion.zip')
    target.write_bytes(archive)
    print(target,len(archive),'bytes')
files={name:Path(name).read_bytes() for name in ('style.css','index.php','data.json')}
directory=Path('playground')
files['setup.php']=(directory/'setup.php').read_text()
files['functions.php']=Path('functions.php').read_text().replace('Änderungen bleiben in der privaten Vorschau.','Änderungen bleiben in dieser Testkopie.')+'\n'+(directory/'overview.php').read_text().removeprefix('<?php\n')
for f in ['k.svg','site.css','ui.js','team.webp','studio.webp','gold.webp']:
    files['assets/'+f]=(Path('docs/assets')/f).read_bytes()
renderer=Path('render.php').read_text()
renderer,count=re.subn(r'<form class="editor".*?</form>',"""<a class="editor" style="padding:10px 16px" href="<?=esc_url(get_edit_post_link(get_queried_object_id(),'raw'))?>">Seite bearbeiten ↗</a>""",renderer,flags=re.S)
assert count==1 and 'kimplant_edit' not in renderer
files['render.php']=renderer
bundle(files)
