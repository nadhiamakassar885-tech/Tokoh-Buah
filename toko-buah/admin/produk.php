<?php
require '_boot.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)post('id');
    if (post('aksi') === 'hapus') {
        q('DELETE FROM produk WHERE id=?', [$id]); flash('Produk dihapus.');
    } else {
        try {
            $harga = (int)post('harga'); $stok = (int)post('stok');
            if (!post('nama') || $harga < 1 || $stok < 0) throw new RuntimeException('Nama, harga, dan stok harus valid.');
            $data = [(int)post('kategori_id') ?: null, post('nama'), post('deskripsi'), $harga, post('satuan') ?: 'kg', $stok, isset($_POST['aktif']) ? 1 : 0];
            $img = upload('gambar', 'produk');
            if ($id) q('UPDATE produk SET kategori_id=?,nama=?,deskripsi=?,harga=?,satuan=?,stok=?,aktif=? WHERE id=?', [...$data, $id]);
            else { q('INSERT INTO produk (kategori_id,nama,deskripsi,harga,satuan,stok,aktif) VALUES (?,?,?,?,?,?,?)', $data); $id = (int)$db->lastInsertId(); }
            if ($img) q('UPDATE produk SET gambar=? WHERE id=?', [$img, $id]);
            flash('Produk disimpan.');
        } catch (RuntimeException $ex) { flash($ex->getMessage(), 'err'); }
    }
    go('admin/produk.php');
}
$f = q('SELECT * FROM produk WHERE id=?', [(int)param('edit')])->fetch()
  ?: ['id'=>0,'kategori_id'=>0,'nama'=>'','deskripsi'=>'','harga'=>'','satuan'=>'kg','stok'=>'','aktif'=>1];
admin_start('Kelola Produk'); ?>
<form method="post" enctype="multipart/form-data" class="card"><?= csrf() ?><input type="hidden" name="id" value="<?= $f['id'] ?>">
  <h3><?= $f['id'] ? 'Edit produk' : 'Tambah produk' ?></h3>
  <div class="stats">
    <div><label>Nama</label><input name="nama" required maxlength="120" value="<?= e($f['nama']) ?>"></div>
    <div><label>Kategori</label><select name="kategori_id"><option value="">Tanpa kategori</option>
      <?php foreach (q('SELECT * FROM kategori ORDER BY nama') as $k): ?><option value="<?= $k['id'] ?>" <?= $k['id'] == $f['kategori_id'] ? 'selected' : '' ?>><?= e($k['nama']) ?></option><?php endforeach ?></select></div>
    <div><label>Harga (Rp)</label><input type="number" name="harga" min="1" required value="<?= e($f['harga']) ?>"></div>
    <div><label>Satuan</label><input name="satuan" maxlength="20" value="<?= e($f['satuan']) ?>"></div>
    <div><label>Stok</label><input type="number" name="stok" min="0" required value="<?= e($f['stok']) ?>"></div>
    <div><label>Foto (JPG/PNG/WEBP)</label><input type="file" name="gambar" accept="image/*"></div>
  </div>
  <label>Deskripsi</label><textarea name="deskripsi" rows="2"><?= e($f['deskripsi']) ?></textarea>
  <label><input type="checkbox" name="aktif" <?= $f['aktif'] ? 'checked' : '' ?>> Tampilkan di toko</label>
  <div class="row mt"><button class="btn"><i class="ph ph-floppy-disk"></i>Simpan</button><?php if ($f['id']): ?><a class="btn ghost" href="produk.php">Batal</a><?php endif ?></div>
</form>
<h2>Daftar produk</h2>
<div class="table"><table><tr><th>Foto</th><th>Nama</th><th>Harga</th><th>Stok</th><th>Status</th><th>Aksi</th></tr>
<?php foreach (q('SELECT * FROM produk ORDER BY id DESC') as $b): ?>
<tr><td><img src="<?= url($b['gambar'] ?: 'assets/img/apel.svg') ?>" alt=""></td><td><?= e($b['nama']) ?></td><td><?= rp($b['harga']) ?></td><td><?= $b['stok'] ?> <?= e($b['satuan']) ?></td><td><?= $b['aktif'] ? 'Tampil' : 'Disembunyikan' ?></td>
<td><div class="row"><a class="btn ghost sm" href="?edit=<?= $b['id'] ?>" title="Edit"><i class="ph ph-pencil-simple"></i></a>
<form method="post" onsubmit="return confirm('Hapus produk ini?')"><?= csrf() ?><input type="hidden" name="aksi" value="hapus"><input type="hidden" name="id" value="<?= $b['id'] ?>"><button class="btn red sm" title="Hapus"><i class="ph ph-trash"></i></button></form></div></td></tr>
<?php endforeach ?></table></div>
<?php admin_end();
