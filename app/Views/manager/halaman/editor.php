<?= $this->extend('manager/layout') ?>
<?= $this->section('title') ?>Page Editor<?= $this->endSection() ?>
<?= $this->section('content') ?>
<style>
.ppid-editor{display:grid;grid-template-columns:minmax(0,1fr) 290px;gap:1rem;align-items:start}.ppid-canvas{min-height:520px;background:#f8f9fc;border:1px solid #e5e7eb;border-radius:.65rem;padding:1rem}.ppid-block{background:#fff;border:1px solid #dfe3eb;border-radius:.55rem;margin-bottom:1rem;overflow:hidden}.ppid-block-head{display:flex;align-items:center;justify-content:space-between;gap:.5rem;padding:.65rem .85rem;background:#f8f9fc;border-bottom:1px solid #e5e7eb}.ppid-block-body{padding:1rem}.ppid-rich{min-height:150px;border:1px solid #d0d5dd;border-radius:.4rem;padding:.85rem;background:#fff;outline:none}.ppid-rich:focus{border-color:#696cff;box-shadow:0 0 0 .15rem rgba(105,108,255,.15)}.ppid-rich img{max-width:100%;height:auto}.ppid-rich figure{margin:1rem 0}.ppid-rich figure.align-left{text-align:left}.ppid-rich figure.align-center{text-align:center}.ppid-rich figure.align-right{text-align:right}.ppid-rich figcaption{color:#697a8d;font-size:.875rem;margin-top:.35rem}.ppid-rich figure.float-left,.ppid-rich figure.shape-left{float:left;max-width:50%;margin:0 1rem 1rem 0}.ppid-rich figure.float-right,.ppid-rich figure.shape-right{float:right;max-width:50%;margin:0 0 1rem 1rem}.ppid-rich figure.shape-left,.ppid-rich figure.shape-right{shape-outside:margin-box}.editor-media-preview-image{width:46px;height:40px;object-fit:cover;border-radius:.25rem}.inline-image-dialog{width:min(520px,calc(100% - 2rem))}.ppid-toolbar{display:flex;gap:.35rem;flex-wrap:wrap;margin-bottom:.5rem}.ppid-rich .ppid-indent-1{margin-inline-start:2rem}.ppid-rich .ppid-indent-2{margin-inline-start:4rem}.ppid-rich .ppid-indent-3{margin-inline-start:6rem}.ppid-side{position:sticky;top:1rem}@media(max-width:991px){.ppid-editor{grid-template-columns:1fr}.ppid-side{position:static}}
</style>
<div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4"><div><div class="text-muted small mb-1"><a href="<?= site_url('manager/halaman') ?>">Halaman</a> / Editor</div><h4 class="fw-bold mb-1"><?= esc($page['judul']) ?></h4><p class="text-muted mb-0">Susun konten halaman dengan blok. Perubahan disimpan per blok.</p></div><div class="d-flex flex-wrap gap-2"><a class="btn btn-outline-secondary" href="<?= site_url('manager/halaman/'.$page['id'].'/preview') ?>" target="_blank" rel="noopener">Pratinjau</a><?php if ($page['status'] === 'publish'): ?><form method="post" action="<?= site_url('manager/halaman/'.$page['id'].'/unpublish') ?>" onsubmit="return confirm('Tarik halaman ini dari publikasi? Halaman akan kembali menjadi draft.');"><?= csrf_field() ?><button class="btn btn-outline-warning" type="submit">Tarik publikasi</button></form><?php else: ?><form method="post" action="<?= site_url('manager/halaman/'.$page['id'].'/publish') ?>" onsubmit="return confirm('Terbitkan halaman ini agar dapat diakses pengunjung?');"><?= csrf_field() ?><button class="btn btn-success" type="submit">Terbitkan</button></form><?php endif ?><a class="btn btn-outline-secondary" href="<?= site_url('manager/halaman') ?>">Kembali</a></div></div>
<?php if(session('message')): ?><div class="alert alert-success"><?= esc(session('message')) ?></div><?php endif ?><?php if(session('error')): ?><div class="alert alert-danger"><?= esc(session('error')) ?></div><?php endif ?>
<div class="ppid-editor"><main class="ppid-canvas"><div class="d-flex justify-content-between align-items-center mb-3"><strong>Canvas halaman</strong><span class="badge bg-label-primary"><?= count($blocks) ?> blok</span></div>
<?php if(!$blocks): ?><div class="text-center text-muted py-5">Belum ada blok. Tambahkan Teks Kaya untuk mulai menyusun halaman.</div><?php endif ?>
<?php foreach($blocks as $position=>$block): ?><section class="ppid-block"><div class="ppid-block-head"><div><span class="badge bg-label-<?= $block['aktif']?'success':'secondary' ?>"><?= $block['jenis_blok']==='teks_kaya'?'Teks Kaya':'Objek' ?></span> <span class="small text-muted">Blok #<?= (int)$block['id'] ?> · Urutan <?= (int)$block['urutan'] ?></span></div><div class="d-flex gap-1">
<?php foreach(['up'=>'↑','down'=>'↓'] as $direction=>$symbol): ?><form method="post" action="<?= site_url('manager/halaman/'.$page['id'].'/editor') ?>"><?= csrf_field() ?><input type="hidden" name="action" value="move"><input type="hidden" name="block_id" value="<?= (int)$block['id'] ?>"><input type="hidden" name="direction" value="<?= $direction ?>"><button class="btn btn-sm btn-outline-secondary" <?= ($direction==='up'&&$position===0)||($direction==='down'&&$position===count($blocks)-1)?'disabled':'' ?>><?= $symbol ?></button></form><?php endforeach ?>
</div></div><div class="ppid-block-body">
<?php if($block['jenis_blok']==='teks_kaya'): ?><form method="post" action="<?= site_url('manager/halaman/'.$page['id'].'/editor') ?>" class="rich-form"><?= csrf_field() ?><input type="hidden" name="action" value="save_text"><input type="hidden" name="block_id" value="<?= (int)$block['id'] ?>"><div class="ppid-toolbar" role="toolbar" aria-label="Pemformatan teks">
<?php foreach([['bold','Tebal'],['italic','Miring'],['underline','Garis bawah'],['strikeThrough','Coret'],['inlineCode','Kode'],['subscript','Subskrip'],['superscript','Superskrip'],['insertUnorderedList','• Daftar'],['insertOrderedList','1. Daftar'],['undo','Urungkan'],['redo','Ulangi']] as $tool): ?><button type="button" class="btn btn-sm btn-outline-secondary" data-command="<?= $tool[0] ?>"><?= $tool[1] ?></button><?php endforeach ?>
<?php foreach(['h1'=>'H1','h2'=>'H2','h3'=>'H3','h4'=>'H4','h5'=>'H5','h6'=>'H6','blockquote'=>'Kutipan'] as $tag=>$label): ?><button type="button" class="btn btn-sm btn-outline-secondary" data-command="formatBlock" data-value="<?= $tag ?>"><?= $label ?></button><?php endforeach ?>
<?php foreach(['left'=>'Rata kiri','center'=>'Tengah','right'=>'Rata kanan','justify'=>'Rata kanan-kiri'] as $align=>$label): ?><button type="button" class="btn btn-sm btn-outline-secondary" data-command="align" data-value="<?= $align ?>"><?= $label ?></button><?php endforeach ?><button type="button" class="btn btn-sm btn-outline-secondary" data-command="indent" data-value="in">Tambah inden</button><button type="button" class="btn btn-sm btn-outline-secondary" data-command="indent" data-value="out">Kurangi inden</button>
<button type="button" class="btn btn-sm btn-outline-secondary" data-command="separator">Garis pemisah</button><button type="button" class="btn btn-sm btn-outline-secondary" data-command="insertTable">＋ Tabel</button>
<button type="button" class="btn btn-sm btn-outline-secondary" data-command="createLink">Tautan</button></div><div class="ppid-rich" contenteditable="true" role="textbox" aria-multiline="true"><?= $block['konten'] ?></div><textarea name="konten" class="d-none"></textarea><div class="d-flex justify-content-end mt-2"><button class="btn btn-primary btn-sm">Simpan Teks</button></div></form>
<?php else: ?><div class="fw-semibold mb-1"><?= esc($block['objek_nama'] ?? ('Instance Library #' . (int) $block['objek_id'])) ?></div><p class="text-muted small mb-0">Jenis: <?= esc($block['jenis_objek_nama'] ?? 'Objek Library') ?>. Menghapus blok tidak menghapus instance.</p><?php if (isset($block['jenis_objek_aktif']) && (int) $block['jenis_objek_aktif'] !== 1): ?><div class="alert alert-warning py-2 px-3 small mt-2 mb-0">Jenis Objek ini dinonaktifkan. Blok tidak ditampilkan pada halaman publik sampai jenisnya diaktifkan kembali.</div><?php endif ?><a class="btn btn-sm btn-outline-primary mt-2" href="<?= site_url('manager/objek/'.(int)$block['objek_id'].'/edit') ?>">Buka Objek</a><?php endif ?>
<div class="d-flex justify-content-between align-items-center border-top mt-3 pt-3"><form method="post" action="<?= site_url('manager/halaman/'.$page['id'].'/editor') ?>"><?= csrf_field() ?><input type="hidden" name="action" value="toggle"><input type="hidden" name="block_id" value="<?= (int)$block['id'] ?>"><input type="hidden" name="aktif" value="<?= $block['aktif']?'0':'1' ?>"><button class="btn btn-sm btn-outline-secondary"><?= $block['aktif']?'Sembunyikan':'Tampilkan' ?></button></form><form method="post" action="<?= site_url('manager/halaman/'.$page['id'].'/editor') ?>" onsubmit="return confirm('Hapus blok ini dari halaman? Instance Library tidak dihapus.');"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="block_id" value="<?= (int)$block['id'] ?>"><button class="btn btn-sm btn-outline-danger">Hapus blok</button></form></div></div></section><?php endforeach ?>
<?php if (!empty($deletedBlocks)): ?>
<section class="card mt-3">
    <div class="card-header"><strong>Blok terhapus</strong></div>
    <div class="card-body">
        <?php foreach ($deletedBlocks as $deletedBlock): ?>
        <div class="d-flex justify-content-between align-items-center gap-3 py-2 border-bottom">
            <div>
                <strong><?= $deletedBlock['jenis_blok'] === 'teks_kaya' ? 'Teks Kaya' : 'Objek Library' ?></strong>
                <div class="small text-muted">Blok #<?= (int) $deletedBlock['id'] ?> · Urutan <?= (int) $deletedBlock['urutan'] ?></div>
            </div>
            <form method="post" action="<?= site_url('manager/halaman/' . $page['id'] . '/editor') ?>">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="restore">
                <input type="hidden" name="block_id" value="<?= (int) $deletedBlock['id'] ?>">
                <button class="btn btn-sm btn-outline-primary">Pulihkan</button>
            </form>
        </div>
        <?php endforeach ?>
    </div>
</section>
<?php endif ?>
</main>
<aside class="ppid-side"><div class="card mb-3"><div class="card-header"><strong>Tambah blok</strong></div><div class="card-body"><form method="post" action="<?= site_url('manager/halaman/'.$page['id'].'/editor') ?>"><?= csrf_field() ?><input type="hidden" name="action" value="add_text"><button class="btn btn-primary w-100">＋ Teks Kaya</button></form><hr><button type="button" class="btn btn-outline-primary w-100" id="open-object-picker" <?= !$objects?'disabled':'' ?>>Pilih dari Library</button>
<a class="btn btn-sm btn-outline-primary w-100 mt-2" href="<?= site_url('manager/objek/new?halaman_id='.(int)$page['id']) ?>">Buat instance Objek baru</a>
<?php if(!$objects): ?><p class="small text-muted mt-2 mb-0">Belum ada instance Objek aktif yang tersedia di Library. Anda dapat membuat instance baru dari tombol di atas.</p><?php endif ?></div></div>
<div class="card mb-3"><div class="card-header d-flex justify-content-between align-items-center"><strong>Media Library</strong><a class="small" href="<?= site_url('manager/media') ?>" target="_blank" rel="noopener">Kelola</a></div><div class="card-body">
<p class="small text-muted">Pilih gambar yang sudah tersimpan atau unggah gambar baru tanpa meninggalkan editor.</p>
<form id="inline-media-upload" class="border rounded p-2 mb-3" action="<?= site_url('manager/media/upload') ?>" method="post" enctype="multipart/form-data"><?= csrf_field() ?><div class="mb-2"><label class="form-label small" for="inline-media-file">Unggah gambar baru</label><input class="form-control form-control-sm" type="file" name="media" id="inline-media-file" accept="image/jpeg,image/png,image/gif,image/webp" required><div class="form-text">JPG, PNG, GIF, WebP · Maksimal 5 MB.</div></div><div class="mb-2"><label class="form-label small" for="inline-media-title">Nama media</label><input class="form-control form-control-sm" type="text" name="judul" id="inline-media-title" maxlength="200"></div><div class="mb-2"><label class="form-label small" for="inline-media-alt">Teks alternatif</label><input class="form-control form-control-sm" type="text" name="teks_alt" id="inline-media-alt" maxlength="255" required></div><button class="btn btn-sm btn-primary w-100" type="submit">Unggah dan sisipkan</button><p id="inline-media-upload-status" class="small mt-2 mb-0" role="status" aria-live="polite"></p></form>
<label class="form-label small mb-1" for="media-picker-search">Cari gambar tersimpan</label><input type="search" class="form-control form-control-sm mb-2" id="media-picker-search" name="q" placeholder="Cari nama atau teks alternatif..." autocomplete="off" aria-label="Cari gambar Media Library">
<div class="d-grid gap-2" id="media-picker-results" data-search-url="<?= esc($mediaSearchUrl, 'attr') ?>" aria-live="polite"><p class="small text-muted mb-0">Memuat gambar...</p></div>
<button type="button" class="btn btn-sm btn-outline-secondary w-100 mt-2 d-none" id="media-picker-more">Muat gambar berikutnya</button>
</div></div><div class="card"><div class="card-header"><strong>Pengaturan halaman</strong></div><div class="card-body small"><div class="mb-2"><span class="text-muted">Slug</span><div>/<?= esc($page['slug']) ?></div></div><div class="mb-2"><span class="text-muted">Status publikasi</span><div><span class="badge bg-label-<?= $page['status'] === 'publish' ? 'success' : 'warning' ?>"><?= esc(ucfirst($page['status'])) ?></span></div></div><div class="mb-2"><span class="text-muted">Template</span><div><?= esc(match ($page['rezim'] === 'landing' ? 'landing' : ($page['template'] ?? 'default')) { 'landing' => 'Landing Page', 'article' => 'Artikel', 'wide' => 'Lebar', default => 'Standar' }) ?></div></div><div><span class="text-muted">Jenis</span><div><?= $page['rezim'] === 'landing' ? 'Landing Page' : 'Halaman dinamis' ?></div></div><a class="btn btn-sm btn-outline-secondary mt-3 w-100" href="<?= site_url('manager/halaman/'.$page['id'].'/edit') ?>">Edit metadata</a></div></div></aside></div>
<dialog id="inline-image-dialog" class="inline-image-dialog border-0 rounded-3 shadow-lg p-0">
    <form id="inline-image-form" class="p-4">
        <div class="d-flex justify-content-between align-items-center mb-3"><h5 class="mb-0">Sisipkan gambar</h5><button type="button" class="btn-close" id="inline-image-cancel" aria-label="Tutup"></button></div>
        <div class="mb-3"><label class="form-label" for="inline-image-alt">Teks alternatif</label><input class="form-control" id="inline-image-alt" maxlength="255" required></div>
        <div class="mb-3"><label class="form-label" for="inline-image-caption">Caption <span class="text-muted">(opsional)</span></label><input class="form-control" id="inline-image-caption" maxlength="255"></div>
        <div class="mb-3"><label class="form-label" for="inline-image-alignment">Perataan gambar</label><select class="form-select" id="inline-image-alignment"><option value="left">Rata kiri</option><option value="center" selected>Tengah</option><option value="right">Rata kanan</option></select></div>
        <div class="mb-3"><label class="form-label" for="inline-image-width">Lebar gambar</label><select class="form-select" id="inline-image-width"><option value="auto" selected>Otomatis (ukuran asli)</option><option value="320">Kecil — 320 px</option><option value="480">Sedang — 480 px</option><option value="640">Besar — 640 px</option><option value="custom">Isi lebar sendiri</option></select><input class="form-control mt-2 d-none" id="inline-image-width-custom" type="number" min="1" max="1080" step="1" placeholder="Lebar dalam piksel"></div>
        <div class="mb-4"><label class="form-label" for="inline-image-flow">Alur teks</label><select class="form-select" id="inline-image-flow"><option value="normal" selected>Normal — teks di bawah gambar</option><option value="wrap-left">Teks mengalir di sisi kanan gambar</option><option value="wrap-right">Teks mengalir di sisi kiri gambar</option><option value="shape-left">Mengikuti kontur — gambar di kiri</option><option value="shape-right">Mengikuti kontur — gambar di kanan</option></select><div class="form-text">Mode kontur membutuhkan PNG/WebP transparan. Untuk gambar tanpa transparansi, gunakan mode mengikuti kotak.</div></div>
        <div class="d-flex justify-content-end gap-2"><button type="button" class="btn btn-outline-secondary" id="inline-image-cancel-2">Batal</button><button type="submit" class="btn btn-primary">Sisipkan gambar</button></div>
    </form>
</dialog>
<style>
#inline-image-dialog::backdrop{background:rgba(15,23,42,.45)}
.ppid-rich figure.wrap-left{float:left;max-width:48%;margin:.25rem 1.25rem .8rem 0;text-align:left}
.ppid-rich figure.wrap-right{float:right;max-width:48%;margin:.25rem 0 .8rem 1.25rem;text-align:right}
.ppid-rich figure.wrap-left img,.ppid-rich figure.wrap-right img{max-width:100%;height:auto}
.ppid-rich figure.wrap-left+*,.ppid-rich figure.wrap-right+*{margin-top:.25rem}
.ppid-rich figure.shape-left,.ppid-rich figure.shape-right{max-width:48%;margin:.25rem 1.25rem .8rem 0;shape-margin:12px}
.ppid-rich figure.shape-left{float:left}.ppid-rich figure.shape-right{float:right;margin:.25rem 0 .8rem 1.25rem}
.ppid-rich figure.shape-left img,.ppid-rich figure.shape-right img{max-width:100%;height:auto}
@media(max-width:640px){.ppid-rich figure.shape-left,.ppid-rich figure.shape-right{float:none;max-width:100%;margin:1rem auto;text-align:center;shape-outside:none!important}}
@media(max-width:640px){.ppid-rich figure.wrap-left,.ppid-rich figure.wrap-right{float:none;max-width:100%;margin:1rem auto;text-align:center}}
</style>
<script>
document.querySelectorAll('.rich-form').forEach(function(form){
    const editor=form.querySelector('[contenteditable=true]');
    const output=form.querySelector('textarea[name=konten]');
    const historyButtons={undo:form.querySelector('[data-command="undo"]'),redo:form.querySelector('[data-command="redo"]')};
    const history=[editor.innerHTML];
    let historyIndex=0;
    let restoringHistory=false;
    function updateHistoryButtons(){
        if(historyButtons.undo)historyButtons.undo.disabled=historyIndex<=0;
        if(historyButtons.redo)historyButtons.redo.disabled=historyIndex>=history.length-1;
    }
    function recordEditorChange(){
        if(restoringHistory)return;
        const snapshot=editor.innerHTML;
        if(snapshot===history[historyIndex])return;
        history.splice(historyIndex+1);
        history.push(snapshot);
        if(history.length>100)history.shift();
        historyIndex=history.length-1;
        updateHistoryButtons();
    }
    function restoreEditorHistory(direction){
        const nextIndex=historyIndex+(direction==='undo'?-1:1);
        if(nextIndex<0||nextIndex>=history.length)return;
        historyIndex=nextIndex;
        restoringHistory=true;
        editor.innerHTML=history[historyIndex];
        editor.focus();
        const range=document.createRange();
        range.selectNodeContents(editor);
        range.collapse(false);
        const selection=window.getSelection();
        selection.removeAllRanges();
        selection.addRange(range);
        restoringHistory=false;
        editor.dispatchEvent(new Event('input',{bubbles:true}));
        updateHistoryButtons();
    }
    editor.addEventListener('input',recordEditorChange);
    editor.addEventListener('keydown',function(event){
        if(!(event.ctrlKey||event.metaKey)||event.altKey)return;
        const key=event.key.toLowerCase();
        if(key==='z'){
            event.preventDefault();
            restoreEditorHistory(event.shiftKey?'redo':'undo');
        }else if(key==='y'){
            event.preventDefault();
            restoreEditorHistory('redo');
        }
    });
    updateHistoryButtons();
    function currentRange(){
        const selection=window.getSelection();
        if(!selection||selection.rangeCount===0)return null;
        const range=selection.getRangeAt(0);
        return editor.contains(range.commonAncestorContainer)?range:null;
    }
    // Accept formatted Word/Excel HTML, then rebuild it through a strict semantic allowlist.
    editor.addEventListener('dragover',function(event){event.preventDefault();});
    editor.addEventListener('drop',function(event){event.preventDefault();});
    function safePasteUrl(value){
        const url=String(value||'').trim();
        return /^(https?:\/\/|mailto:|\/[^/]|#)/i.test(url) ? url : '';
    }
    function officePasteFragment(html){
        const parsed=new DOMParser().parseFromString('<!doctype html><body>'+html,'text/html');
        const allowed=new Set(['P','BR','HR','STRONG','B','EM','I','U','S','DEL','SUB','SUP','CODE','H1','H2','H3','H4','H5','H6','UL','OL','LI','BLOCKQUOTE','A','TABLE','CAPTION','THEAD','TBODY','TFOOT','TR','TH','TD','COLGROUP','COL']);
        const discard=new Set(['SCRIPT','STYLE','IFRAME','OBJECT','EMBED','SVG','MATH','META','LINK','XML']);
        function sanitize(parent){
            Array.from(parent.childNodes).forEach(function(node){
                if(node.nodeType===Node.COMMENT_NODE){node.remove();return;}
                if(node.nodeType!==Node.ELEMENT_NODE)return;
                const tag=node.tagName;
                if(discard.has(tag)){node.remove();return;}
                if(tag==='DIV'){
                    const paragraph=document.createElement('p');
                    while(node.firstChild)paragraph.appendChild(node.firstChild);
                    node.replaceWith(paragraph);sanitize(paragraph);return;
                }
                if(tag==='SPAN'){
                    const style=(node.getAttribute('style')||'').toLowerCase();
                    const names=[];
                    if(/font-weight\s*:\s*(bold|[6-9]00)/.test(style))names.push('strong');
                    if(/font-style\s*:\s*italic/.test(style))names.push('em');
                    if(/text-decoration[^;]*underline/.test(style))names.push('u');
                    let content=node;
                    names.forEach(function(name){
                        const wrapper=document.createElement(name);
                        while(content.firstChild)wrapper.appendChild(content.firstChild);
                        content.appendChild(wrapper);content=wrapper;
                    });
                    const fragment=document.createDocumentFragment();
                    while(node.firstChild)fragment.appendChild(node.firstChild);
                    node.replaceWith(fragment);sanitize(parent);return;
                }
                if(tag==='B'||tag==='I'||tag==='STRIKE'){
                    const semantic=document.createElement(tag==='B'?'strong':tag==='I'?'em':'s');
                    while(node.firstChild)semantic.appendChild(node.firstChild);
                    node.replaceWith(semantic);sanitize(semantic);return;
                }
                if(!allowed.has(tag)){
                    const fragment=document.createDocumentFragment();
                    while(node.firstChild)fragment.appendChild(node.firstChild);
                    node.replaceWith(fragment);sanitize(parent);return;
                }
                Array.from(node.attributes).forEach(function(attribute){
                    const name=attribute.name.toLowerCase(),value=attribute.value;
                    const keep=(tag==='A'&&name==='href'&&safePasteUrl(value))
                        ||(tag==='A'&&name==='title')
                        ||(['P','H1','H2','H3','H4','H5','H6'].includes(tag)&&name==='align'&&/^(left|center|right|justify)$/i.test(value))
                        ||(tag==='TABLE'&&name==='summary')
                        ||(['TH','TD'].includes(tag)&&['colspan','rowspan'].includes(name)&&/^\d{1,2}$/.test(value)&&Number(value)>0)
                        ||(tag==='TH'&&name==='scope'&&/^(row|col|rowgroup|colgroup)$/i.test(value))
                        ||(tag==='COL'&&name==='span'&&/^\d{1,2}$/.test(value));
                    if(!keep)node.removeAttribute(attribute.name);
                });
                sanitize(node);
            });
        }
        sanitize(parsed.body);
        const fragment=document.createDocumentFragment();
        while(parsed.body.firstChild){
            fragment.appendChild(document.importNode(parsed.body.firstChild,true));
            parsed.body.firstChild.remove();
        }
        return fragment;
    }
    editor.addEventListener('paste',function(event){
        event.preventDefault();
        const clipboard=event.clipboardData;
        if(!clipboard)return;
        const range=currentRange();
        if(!range)return;
        const html=clipboard.getData('text/html');
        const plainText=clipboard.getData('text/plain').replace(/\r\n?/g,'\n');
        const fragment=html?officePasteFragment(html):document.createDocumentFragment();
        if(!html&&plainText!==''){
            plainText.split('\n').forEach(function(line,index){
                if(index>0)fragment.appendChild(document.createElement('br'));
                fragment.appendChild(document.createTextNode(line));
            });
        }
        if(!fragment.childNodes.length)return;
        range.deleteContents();
        const marker=document.createElement('span');
        marker.appendChild(fragment);
        const last=marker.lastChild;
        range.insertNode(marker);
        while(marker.firstChild)marker.parentNode.insertBefore(marker.firstChild,marker);
        marker.remove();
        if(last&&last.parentNode){
            const nextRange=document.createRange();
            nextRange.setStartAfter(last);nextRange.collapse(true);
            const selection=window.getSelection();
            selection.removeAllRanges();selection.addRange(nextRange);
        }
        editor.dispatchEvent(new Event('input',{bubbles:true}));
    });
    function selectNodeContents(node){
        const range=document.createRange();
        range.selectNodeContents(node);
        const selection=window.getSelection();
        selection.removeAllRanges();
        selection.addRange(range);
    }
    function closestBlock(node){
        node=node&&node.nodeType===Node.ELEMENT_NODE?node:node&&node.parentElement;
        while(node&&node!==editor&&!/^(P|H1|H2|H3|H4|H5|H6|LI|BLOCKQUOTE)$/.test(node.tagName))node=node.parentElement;
        return node===editor?null:node;
    }
    function wrapInline(tag,attributes){
        const range=currentRange();
        if(!range)return;
        if(closestBlock(range.startContainer)!==closestBlock(range.endContainer)){
            window.alert('Format teks hanya dapat diterapkan dalam satu paragraf atau blok.');
            return;
        }
        const wrapper=document.createElement(tag);
        Object.keys(attributes||{}).forEach(function(key){wrapper.setAttribute(key,attributes[key]);});
        if(range.collapsed){
            wrapper.appendChild(document.createElement('br'));
            range.insertNode(wrapper);
            selectNodeContents(wrapper);
            return;
        }
        wrapper.appendChild(range.extractContents());
        range.insertNode(wrapper);
        selectNodeContents(wrapper);
    }
    function formatBlock(tag){
        const range=currentRange();
        if(!range)return;
        let node=range.startContainer.nodeType===Node.ELEMENT_NODE?range.startContainer:range.startContainer.parentElement;
        while(node&&node!==editor&&!/^(P|H1|H2|H3|H4|H5|H6|BLOCKQUOTE|LI)$/.test(node.tagName))node=node.parentElement;
        if(node&&node!==editor){
            if(node.tagName==='LI'){
                window.alert('Ubah format judul di luar daftar terlebih dahulu.');
                return;
            }
            if(closestBlock(range.startContainer)!==closestBlock(range.endContainer)){
                window.alert('Format blok hanya dapat diterapkan pada satu blok.');
                return;
            }
            const replacement=document.createElement(tag);
            while(node.firstChild)replacement.appendChild(node.firstChild);
            node.replaceWith(replacement);
            selectNodeContents(replacement);
        }else{
            const replacement=document.createElement(tag);
            if(!range.collapsed)replacement.appendChild(range.extractContents());
            else replacement.appendChild(document.createElement('br'));
            range.insertNode(replacement);
            selectNodeContents(replacement);
        }
    }
    function makeList(tag){
        const range=currentRange();
        if(!range||range.collapsed)return;
        const fragment=range.extractContents();
        const fallback=fragment.cloneNode(true);
        const list=document.createElement(tag);
        const blockTags=['P','H1','H2','H3','H4','H5','H6','BLOCKQUOTE','LI'];
        let lineNodes=[];
        function flushLine(){
            const item=document.createElement('li');
            lineNodes.forEach(function(node){item.appendChild(node);});
            lineNodes=[];
            if(item.textContent.trim()||item.querySelector('img,hr'))list.appendChild(item);
        }
        Array.from(fragment.childNodes).forEach(function(node){
            if(node.nodeType===Node.ELEMENT_NODE&&blockTags.includes(node.tagName)){
                flushLine();
                const item=document.createElement('li');
                while(node.firstChild)item.appendChild(node.firstChild);
                if(item.textContent.trim()||item.querySelector('img,hr'))list.appendChild(item);
            }else if(node.nodeType===Node.ELEMENT_NODE&&node.tagName==='BR'){
                // A BR created by multiline plain-text paste is a line boundary,
                // not a standalone list item.
                flushLine();
            }else if(node.nodeType===Node.TEXT_NODE){
                const parts=node.textContent.split(/\r\n|\r|\n/);
                parts.forEach(function(part,index){
                    if(part!=='')lineNodes.push(document.createTextNode(part));
                    if(index<parts.length-1)flushLine();
                });
            }else{
                lineNodes.push(node);
            }
        });
        flushLine();
        if(!list.childNodes.length){
            // Preserve the original selection if it contains no listable content.
            range.insertNode(fallback);
            return;
        }
        range.insertNode(list);
        selectNodeContents(list);
    }
    function makeLink(){
        const range=currentRange();
        if(!range||range.collapsed)return;
        const url=window.prompt('URL tautan (http/https/mailto atau tautan internal):');
        if(!url)return;
        const trimmed=url.trim();
        if(!/^(https?:\/\/|mailto:|\/(?!\/)|#)/i.test(trimmed)){
            window.alert('Skema tautan tidak diizinkan.');
            return;
        }
        wrapInline('a',{href:trimmed});
    }
    function alignBlock(alignment){
        const range=currentRange();
        if(!range)return;
        let node=range.startContainer.nodeType===Node.ELEMENT_NODE?range.startContainer:range.startContainer.parentElement;
        while(node&&node!==editor&&!/^(P|H1|H2|H3|H4|H5|H6|BLOCKQUOTE)$/.test(node.tagName))node=node.parentElement;
        if(node&&node!==editor)node.setAttribute('align',alignment);
        else{
            formatBlock('p');
            const updated=currentRange();
            if(!updated)return;
            node=updated.startContainer.nodeType===Node.ELEMENT_NODE?updated.startContainer:updated.startContainer.parentElement;
            while(node&&node!==editor&&!/^(P|H1|H2|H3|H4|H5|H6|BLOCKQUOTE)$/.test(node.tagName))node=node.parentElement;
            if(node&&node!==editor)node.setAttribute('align',alignment);
        }
    }
    function indentBlock(direction){
        const range=currentRange();
        if(!range)return;
        let node=range.startContainer.nodeType===Node.ELEMENT_NODE?range.startContainer:range.startContainer.parentElement;
        while(node&&node!==editor&&!/^(P|H1|H2|H3|H4|H5|H6|LI|BLOCKQUOTE)$/.test(node.tagName))node=node.parentElement;
        if(node&&node.tagName==='LI'){
            const parentList=node.parentElement;
            if(direction==='in'){
                let previous=node.previousElementSibling;
                while(previous&&previous.tagName!=='LI')previous=previous.previousElementSibling;
                if(!previous)return;
                let nested=Array.from(previous.children).find(function(child){return child.tagName===parentList.tagName;});
                if(!nested){nested=document.createElement(parentList.tagName.toLowerCase());previous.appendChild(nested);}
                nested.appendChild(node);
            }else{
                const parentItem=parentList.parentElement;
                const outerList=parentItem&&parentItem.parentElement;
                if(!parentItem||parentItem.tagName!=='LI'||!outerList||! /^(UL|OL)$/.test(outerList.tagName))return;
                parentItem.after(node);
                if(!parentList.querySelector('li'))parentList.remove();
            }
            selectNodeContents(node);
            return;
        }
        if(!node||node===editor){
            formatBlock('p');
            const updated=currentRange();
            if(!updated)return;
            node=updated.startContainer.nodeType===Node.ELEMENT_NODE?updated.startContainer:updated.startContainer.parentElement;
            while(node&&node!==editor&&!/^(P|H1|H2|H3|H4|H5|H6|BLOCKQUOTE)$/.test(node.tagName))node=node.parentElement;
        }
        if(!node||node===editor)return;
        const levels=['ppid-indent-1','ppid-indent-2','ppid-indent-3'];
        const current=levels.findIndex(function(level){return node.classList.contains(level);});
        if(direction==='in'&&current<2){
            if(current>=0)node.classList.remove(levels[current]);
            node.classList.add(levels[current+1]);
        }else if(direction==='out'&&current>=0){
            node.classList.remove(levels[current]);
            if(current>0)node.classList.add(levels[current-1]);
        }
        selectNodeContents(node);
    }
    function insertTable(){
        const range=currentRange();
        if(!range){window.alert('Letakkan kursor pada posisi tabel akan disisipkan.');return;}
        const rowInput=window.prompt('Jumlah baris tabel (1–20):','3');
        if(rowInput===null)return;
        const rows=Number.parseInt(rowInput,10);
        if(!Number.isInteger(rows)||rows<1||rows>20){window.alert('Jumlah baris harus 1 sampai 20.');return;}
        const colInput=window.prompt('Jumlah kolom tabel (1–10):','3');
        if(colInput===null)return;
        const cols=Number.parseInt(colInput,10);
        if(!Number.isInteger(cols)||cols<1||cols>10){window.alert('Jumlah kolom harus 1 sampai 10.');return;}
        const table=document.createElement('table');
        table.className='table table-bordered';
        const thead=document.createElement('thead');
        const headerRow=document.createElement('tr');
        for(let col=0;col<cols;col++){
            const cell=document.createElement('th');
            cell.setAttribute('scope','col');
            cell.textContent='Judul '+(col+1);
            headerRow.appendChild(cell);
        }
        thead.appendChild(headerRow);
        table.appendChild(thead);
        const tbody=document.createElement('tbody');
        for(let row=0;row<rows;row++){
            const tr=document.createElement('tr');
            for(let col=0;col<cols;col++){
                const td=document.createElement('td');
                td.appendChild(document.createElement('br'));
                tr.appendChild(td);
            }
            tbody.appendChild(tr);
        }
        table.appendChild(tbody);
        range.deleteContents();
        range.insertNode(table);
        const firstCell=tbody.querySelector('td');
        const cellRange=document.createRange();
        cellRange.selectNodeContents(firstCell);
        cellRange.collapse(true);
        const selection=window.getSelection();
        selection.removeAllRanges();
        selection.addRange(cellRange);
        editor.dispatchEvent(new Event('input',{bubbles:true}));
    }
    function insertSeparator(){
        const range=currentRange();
        if(!range)return;
        const separator=document.createElement('hr');
        range.deleteContents();
        range.insertNode(separator);
        range.setStartAfter(separator);
        range.collapse(true);
        const selection=window.getSelection();
        selection.removeAllRanges();
        selection.addRange(range);
    }
    form.querySelectorAll('[data-command]').forEach(function(button){
        button.addEventListener('mousedown',function(event){event.preventDefault();});
        button.addEventListener('click',function(){
            const command=button.dataset.command;
            if(command==='undo'||command==='redo'){
                restoreEditorHistory(command);
                return;
            }
            editor.focus();
            if(command==='bold')wrapInline('strong');
            else if(command==='italic')wrapInline('em');
            else if(command==='underline')wrapInline('u');
            else if(command==='strikeThrough')wrapInline('s');
            else if(command==='inlineCode')wrapInline('code');
            else if(command==='subscript')wrapInline('sub');
            else if(command==='superscript')wrapInline('sup');
            else if(command==='insertUnorderedList')makeList('ul');
            else if(command==='insertOrderedList')makeList('ol');
            else if(command==='formatBlock')formatBlock(button.dataset.value||'p');
            else if(command==='align')alignBlock(button.dataset.value||'left');
            else if(command==='indent')indentBlock(button.dataset.value||'in');
            else if(command==='separator')insertSeparator();
            else if(command==='insertTable')insertTable();
            else if(command==='createLink')makeLink();
            editor.dispatchEvent(new Event('input',{bubbles:true}));
        });
    });
    form.addEventListener('submit',function(){output.value=editor.innerHTML;});
});
const mediaPicker=document.getElementById('media-picker-results');
const mediaSearch=document.getElementById('media-picker-search');
const mediaMore=document.getElementById('media-picker-more');
let mediaPage=1;
let mediaHasMore=false;
let mediaLoading=false;
let mediaRefreshPending=false;
let mediaQuery='';
let mediaSearchTimer=null;
let lastRichEditor=null;
let lastRichRange=null;

function rememberRichSelection(editor){
    const selection=window.getSelection();
    if(!selection||selection.rangeCount===0)return;
    const range=selection.getRangeAt(0);
    if(editor.contains(range.commonAncestorContainer)){
        lastRichEditor=editor;
        lastRichRange=range.cloneRange();
    }
}
document.querySelectorAll('.rich-form [contenteditable=true]').forEach(function(editor){
    ['focus','keyup','mouseup','input'].forEach(function(eventName){
        editor.addEventListener(eventName,function(){rememberRichSelection(editor);});
    });
});
document.addEventListener('selectionchange',function(){
    document.querySelectorAll('.rich-form [contenteditable=true]').forEach(function(editor){
        rememberRichSelection(editor);
    });
});

function renderMediaPickerItems(items,append){
    if(!append)mediaPicker.replaceChildren();
    if(!items.length&&!append){
        const empty=document.createElement('p');
        empty.className='small text-muted mb-0';
        empty.textContent=mediaQuery?'Tidak ada gambar yang cocok.':'Belum ada gambar. Unggah melalui Media Library.';
        mediaPicker.appendChild(empty);
        return;
    }
    items.forEach(function(item){
        const button=document.createElement('button');
        button.type='button';
        button.className='btn btn-outline-secondary text-start d-flex align-items-center gap-2 insert-media';
        button.dataset.mediaId=String(item.id);
        button.dataset.mediaSrc=item.url;
        button.dataset.mediaAlt=item.alt||'';
        button.addEventListener('mousedown',function(event){event.preventDefault();});
        const image=document.createElement('img');
        image.src=item.url;
        image.alt='';
        image.loading='lazy';
        image.className='editor-media-preview-image';
        const title=document.createElement('span');
        title.className='small text-truncate';
        title.textContent=item.title;
        button.append(image,title);
        mediaPicker.appendChild(button);
    });
}
async function loadMediaPicker(reset){
    if(mediaLoading){
        if(reset)mediaRefreshPending=true;
        return;
    }
    if(reset){mediaPage=1;mediaHasMore=false;}
    mediaLoading=true;
    const requestedQuery=mediaQuery;
    mediaMore.disabled=true;
    mediaMore.classList.add('d-none');
    if(reset){
        mediaPicker.replaceChildren();
        const loading=document.createElement('p');
        loading.className='small text-muted mb-0';
        loading.textContent='Memuat gambar...';
        mediaPicker.appendChild(loading);
    }
    try{
        const url=new URL(mediaPicker.dataset.searchUrl,window.location.href);
        url.searchParams.set('q',requestedQuery);
        url.searchParams.set('page',String(mediaPage));
        const response=await fetch(url.toString(),{headers:{'Accept':'application/json'}});
        if(!response.ok)throw new Error('Permintaan gambar gagal.');
        const payload=await response.json();
        if(requestedQuery!==mediaQuery){
            mediaRefreshPending=true;
            return;
        }
        renderMediaPickerItems(payload.items||[],!reset);
        mediaHasMore=Boolean(payload.has_more);
        mediaMore.classList.toggle('d-none',!mediaHasMore);
        mediaPage=(payload.page||mediaPage)+1;
    }catch(error){
        mediaPicker.replaceChildren();
        const message=document.createElement('p');
        message.className='small text-danger mb-0';
        message.textContent='Daftar gambar gagal dimuat. Periksa koneksi lalu coba lagi.';
        mediaPicker.appendChild(message);
    }finally{
        mediaLoading=false;
        mediaMore.disabled=false;
        if(mediaRefreshPending){
            mediaRefreshPending=false;
            loadMediaPicker(true);
        }
    }
}
const inlineUploadForm=document.getElementById('inline-media-upload');
if(inlineUploadForm){
    inlineUploadForm.addEventListener('submit',async function(event){
        event.preventDefault();
        const fileInput=document.getElementById('inline-media-file');
        const altInput=document.getElementById('inline-media-alt');
        const status=document.getElementById('inline-media-upload-status');
        const submit=inlineUploadForm.querySelector('button[type=submit]');
        if(!fileInput.files||!fileInput.files.length||!altInput.value.trim()){status.textContent='Pilih gambar dan isi teks alternatif.';return;}
        const payload=new FormData(inlineUploadForm);
        submit.disabled=true;status.className='small mt-2 mb-0 text-muted';status.textContent='Mengunggah gambar...';
        try{
            const response=await fetch(inlineUploadForm.action,{method:'POST',body:payload,headers:{'Accept':'application/json'},credentials:'same-origin'});
            const result=await response.json();
            if(result.csrf_name&&result.csrf_hash){document.querySelectorAll('input[name="'+result.csrf_name+'"]'.replace(/"/g,'')).forEach(function(input){input.value=result.csrf_hash;});}
            if(!response.ok||!result.item)throw new Error(result.error||'Gambar gagal diunggah.');
            mediaQuery='';if(mediaSearch)mediaSearch.value='';
            renderMediaPickerItems([result.item],false);
            const insertedButton=mediaPicker.querySelector('.insert-media');
            if(insertedButton)insertedButton.click();
            status.className='small mt-2 mb-0 text-success';status.textContent='Gambar berhasil diunggah. Lengkapi pengaturan lalu sisipkan.';
            inlineUploadForm.reset();
        }catch(error){
            status.className='small mt-2 mb-0 text-danger';status.textContent=error.message||'Unggah gagal. Periksa file dan coba lagi.';
        }finally{submit.disabled=false;}
    });
}
if(mediaPicker&&mediaSearch&&mediaMore){
    mediaSearch.addEventListener('input',function(){
        mediaQuery=mediaSearch.value.trim();
        clearTimeout(mediaSearchTimer);
        mediaSearchTimer=setTimeout(function(){loadMediaPicker(true);},250);
    });
    mediaMore.addEventListener('click',function(){loadMediaPicker(false);});
    mediaPicker.addEventListener('click',function(event){
        const button=event.target.closest('.insert-media');
        if(!button)return;
        const editor=lastRichEditor||document.querySelector('.rich-form [contenteditable=true]');
        if(!editor){window.alert('Buka blok Teks Kaya terlebih dahulu.');return;}
        editor.focus();
        const range=lastRichRange&&editor.contains(lastRichRange.commonAncestorContainer)?lastRichRange.cloneRange():null;
        const dialog=document.getElementById('inline-image-dialog');
        const form=document.getElementById('inline-image-form');
        const widthSelect=document.getElementById('inline-image-width');
        const customWidth=document.getElementById('inline-image-width-custom');
        const altField=document.getElementById('inline-image-alt');
        const captionField=document.getElementById('inline-image-caption');
        const alignmentField=document.getElementById('inline-image-alignment');
        const flowField=document.getElementById('inline-image-flow');
        const closeDialog=function(){if(dialog.open)dialog.close();};
        document.getElementById('inline-image-cancel').onclick=closeDialog;
        document.getElementById('inline-image-cancel-2').onclick=closeDialog;
        widthSelect.onchange=function(){customWidth.classList.toggle('d-none',widthSelect.value!=='custom');if(widthSelect.value==='custom')customWidth.focus();};
        altField.value=button.dataset.mediaAlt||'';
        captionField.value='';
        alignmentField.value='center';
        widthSelect.value='auto';
        customWidth.value='';
        customWidth.classList.add('d-none');
        flowField.value='normal';
        form.onsubmit=function(submitEvent){
            submitEvent.preventDefault();
            const altInput=altField.value.trim();
            if(!altInput){altField.focus();return;}
            let width=null;
            if(widthSelect.value==='custom'){
                width=Number.parseInt(customWidth.value,10);
                if(!Number.isInteger(width)||width<1||width>1080){customWidth.focus();window.alert('Lebar harus antara 1 sampai 1080 piksel.');return;}
            }else if(widthSelect.value!=='auto'){
                width=Number.parseInt(widthSelect.value,10);
            }
            const figure=document.createElement('figure');
            const flow=flowField.value;
            figure.className='align-'+alignmentField.value+(flow==='normal'?'':' '+flow);
            const image=document.createElement('img');
            image.src=button.dataset.mediaSrc;
            image.alt=altInput.slice(0,255);
            image.dataset.mediaId=button.dataset.mediaId;
            if(width!==null)image.width=width;
            figure.appendChild(image);
            if(captionField.value.trim()){
                const figcaption=document.createElement('figcaption');
                figcaption.textContent=captionField.value.trim().slice(0,255);
                figure.appendChild(figcaption);
            }
            if(range){
                range.deleteContents();
                range.insertNode(figure);
                range.setStartAfter(figure);
                range.collapse(true);
                const selection=window.getSelection();
                selection.removeAllRanges();
                selection.addRange(range);
                lastRichRange=range.cloneRange();
            }else{
                editor.appendChild(figure);
                lastRichRange=null;
            }
            lastRichEditor=editor;
            editor.dispatchEvent(new Event('input',{bubbles:true}));
            closeDialog();
        };
        dialog.showModal();
    });
    loadMediaPicker(true);
}
</script>
<dialog id="object-picker-dialog" class="object-picker-dialog border-0 rounded-3 shadow-lg p-0">
    <div class="object-picker-shell">
        <div class="d-flex justify-content-between align-items-center p-3 border-bottom">
            <div><h5 class="mb-0">Pilih Objek dari Library</h5><p class="small text-muted mb-0">Cari berdasarkan nama atau jenis Objek.</p></div>
            <button type="button" class="btn-close" id="close-object-picker" aria-label="Tutup"></button>
        </div>
        <form method="post" action="<?= site_url('manager/halaman/'.$page['id'].'/editor') ?>" id="object-picker-form">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="attach_object">
            <div class="p-3 border-bottom">
                <label class="form-label small" for="object-picker-search">Cari Objek</label>
                <input type="search" class="form-control" id="object-picker-search" placeholder="Ketik nama atau jenis objek..." autocomplete="off">
                <div class="small text-muted mt-2"><span id="object-picker-count"><?= count($objects) ?></span> objek tersedia</div>
            </div>
            <div class="object-picker-list p-2" id="object-picker-list" role="radiogroup" aria-label="Daftar Objek">
                <?php foreach($objects as $object): ?>
                <label class="object-picker-item d-flex align-items-start gap-2 p-2 rounded" data-search="<?= esc(mb_strtolower($object['nama'].' '.$object['jenis_nama'].' '.$object['kode']), 'attr') ?>">
                    <input class="form-check-input mt-1" type="radio" name="objek_id" value="<?= (int)$object['id'] ?>" required>
                    <span class="flex-grow-1"><strong class="d-block"><?= esc($object['nama']) ?></strong><span class="small text-muted"><?= esc($object['jenis_nama']) ?> · <?= esc($object['kode']) ?></span></span>
                </label>
                <?php endforeach ?>
                <p class="small text-muted text-center py-4 d-none" id="object-picker-empty">Objek tidak ditemukan.</p>
            </div>
            <div class="d-flex justify-content-between align-items-center gap-2 p-3 border-top">
                <button type="button" class="btn btn-outline-secondary" id="cancel-object-picker">Batal</button>
                <button type="submit" class="btn btn-primary" id="confirm-object-picker" disabled>Tambahkan Objek</button>
            </div>
        </form>
    </div>
</dialog>
<style>
.object-picker-dialog{width:min(620px,calc(100% - 1.5rem));max-width:620px;max-height:min(82vh,760px);overflow:hidden}
.object-picker-dialog::backdrop{background:rgba(15,23,42,.52)}
.object-picker-shell{display:flex;flex-direction:column;max-height:min(82vh,760px);background:#fff}
.object-picker-list{overflow-y:auto;min-height:180px;max-height:48vh}
.object-picker-item{cursor:pointer;border:1px solid transparent;margin:0}
.object-picker-item:hover{background:#f5f6ff;border-color:#e0e1ff}
.object-picker-item:has(input:checked){background:#f0f0ff;border-color:#696cff}
@media(max-width:576px){.object-picker-list{max-height:52vh}}
</style>
<script>
(function(){
    const dialog=document.getElementById('object-picker-dialog');
    if(!dialog)return;
    const open=document.getElementById('open-object-picker');
    const search=document.getElementById('object-picker-search');
    const list=document.getElementById('object-picker-list');
    const count=document.getElementById('object-picker-count');
    const empty=document.getElementById('object-picker-empty');
    const submit=document.getElementById('confirm-object-picker');
    const close=()=>dialog.close();
    open?.addEventListener('click',()=>{dialog.showModal();search.value='';filterItems();setTimeout(()=>search.focus(),50);});
    document.getElementById('close-object-picker')?.addEventListener('click',close);
    document.getElementById('cancel-object-picker')?.addEventListener('click',close);
    function filterItems(){
        const query=search.value.trim().toLocaleLowerCase();
        let visible=0;
        list.querySelectorAll('.object-picker-item').forEach(item=>{
            const match=item.dataset.search.includes(query);
            item.classList.toggle('d-none',!match);
            if(match)visible++;
        });
        count.textContent=String(visible);
        empty.classList.toggle('d-none',visible!==0);
    }
    search.addEventListener('input',filterItems);
    list.addEventListener('change',event=>{
        if(event.target.matches('input[name="objek_id"]'))submit.disabled=false;
    });
    dialog.addEventListener('click',event=>{if(event.target===dialog)close();});
})();
</script>

<?= $this->endSection() ?>
