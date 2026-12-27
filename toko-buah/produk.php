<?php
require 'includes/init.php'; require 'includes/layout.php';
$b = q('SELECT * FROM produk WHERE id=? AND aktif=1', [(int)param('id')])->fetch();
if (!$b) { flash('Produk tidak ditemukan.', 'err'); go('index.php'); }
page_start($b['nama']); ?>
<div class="half">
  <img src="<?= url($b['gambar'] ?: 'assets/img/apel.svg') ?>" alt="<?= e($b['nama']) ?>">
  <div class="card">
    <h1><?= e($b['nama']) ?></h1>
    <p class="price mt"><?= rp($b['harga']) ?> <span class="muted">/ <?= e($b['satuan']) ?></span></p>
    <p class="mt"><?= nl2br(e($b['deskripsi'])) ?></p>
    <p class="muted mt">Stok tersedia: <?= $b['stok'] ?></p>
    <?php if ($b['stok']): ?>
    <form method="post" action="<?= url('keranjang.php') ?>"><?= csrf() ?><input type="hidden" name="aksi" value="tambah"><input type="hidden" name="id" value="<?= $b['id'] ?>">
      <label>Jumlah</label><input type="number" name="jumlah" value="1" min="1" max="<?= $b['stok'] ?>">
      <button class="btn full mt"><i class="ph ph-shopping-bag"></i>Masukkan keranjang</button></form>
    <?php endif ?>
  </div>
</div>
<?php page_end();
