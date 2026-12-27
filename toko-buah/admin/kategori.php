<?php
require '_boot.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)post('id'); $nama = post('nama');
    if (post('aksi') === 'hapus') { q('DELETE FROM kategori WHERE id=?', [$id]); flash('Kategori dihapus.'); }
    elseif ($nama === '' || q('SELECT 1 FROM kategori WHERE nama=? AND id<>?', [$nama, $id])->fetch()) flash('Nama kosong atau sudah dipakai.', 'err');
    else { $id ? q('UPDATE kategori SET nama=? WHERE id=?', [$nama, $id]) : q('INSERT INTO kategori (nama) VALUES (?)', [$nama]); flash('Kategori disimpan.'); }
    go('admin/kategori.php');
}
admin_start('Kelola Kategori'); ?>
<form method="post" class="card row"><?= csrf() ?><input name="nama" placeholder="Nama kategori baru" required maxlength="60" style="flex:1;width:auto"><button class="btn"><i class="ph ph-plus"></i>Tambah</button></form>
<div class="table mt"><table><tr><th>Nama kategori</th><th>Aksi</th></tr>
<?php foreach (q('SELECT * FROM kategori ORDER BY nama') as $k): ?>
<tr><td><form method="post" class="row" id="k<?= $k['id'] ?>"><?= csrf() ?><input type="hidden" name="id" value="<?= $k['id'] ?>"><input name="nama" value="<?= e($k['nama']) ?>" required maxlength="60"></form></td>
<td><div class="row"><button class="btn ghost sm" form="k<?= $k['id'] ?>"><i class="ph ph-floppy-disk"></i>Simpan</button>
<form method="post" onsubmit="return confirm('Hapus kategori ini?')"><?= csrf() ?><input type="hidden" name="aksi" value="hapus"><input type="hidden" name="id" value="<?= $k['id'] ?>"><button class="btn red sm"><i class="ph ph-trash"></i></button></form></div></td></tr>
<?php endforeach ?></table></div>
<?php admin_end();
