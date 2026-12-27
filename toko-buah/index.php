<?php
require 'includes/init.php'; require 'includes/layout.php';
$cari = param('q'); $kat = (int)param('kategori');
$sql = 'SELECT p.*, k.nama kategori FROM produk p LEFT JOIN kategori k ON k.id=p.kategori_id WHERE p.aktif=1'; $p = [];
if ($cari !== '') { $sql .= ' AND p.nama LIKE ?'; $p[] = "%$cari%"; }
if ($kat) { $sql .= ' AND p.kategori_id=?'; $p[] = $kat; }
$produk = q("$sql ORDER BY p.id DESC", $p)->fetchAll();
page_start('Beranda'); ?>
<section class="hero">
  <div><h1><?= e(toko('slogan')) ?></h1><p>Dipilih setiap hari dan diantar langsung ke pintu Anda. Bayar di tempat atau transfer bank.</p>
    <a class="btn orange" href="#katalog">Belanja sekarang <i class="ph ph-arrow-right"></i></a></div>
  <div class="pics"><?php foreach (['mangga','stroberi','alpukat','jeruk'] as $g): ?><img src="<?= url("assets/img/$g.svg") ?>" alt="<?= $g ?>"><?php endforeach ?></div>
</section>
<section class="perks">
  <div><i class="ph ph-leaf"></i><span><b>Selalu segar</b><br><span class="muted">Disortir setiap hari</span></span></div>
  <div><i class="ph ph-truck"></i><span><b>Diantar ke rumah</b><br><span class="muted">Ongkir <?= rp(toko('ongkir')) ?></span></span></div>
  <div><i class="ph ph-shield-check"></i><span><b>Bayar mudah</b><br><span class="muted">COD atau transfer</span></span></div>
</section>
<h2 id="katalog">Katalog Buah</h2>
<form class="filters" action="#katalog">
  <input name="q" placeholder="Cari buah..." value="<?= e($cari) ?>">
  <select name="kategori"><option value="">Semua kategori</option>
  <?php foreach (q('SELECT * FROM kategori ORDER BY nama') as $k): ?><option value="<?= $k['id'] ?>" <?= $kat === (int)$k['id'] ? 'selected' : '' ?>><?= e($k['nama']) ?></option><?php endforeach ?>
  </select>
  <button class="btn"><i class="ph ph-magnifying-glass"></i>Cari</button>
</form>
<div class="grid">
<?php foreach ($produk as $b): ?>
  <article class="product">
    <a href="<?= url('produk.php?id=' . $b['id']) ?>"><img src="<?= url($b['gambar'] ?: 'assets/img/apel.svg') ?>" alt="<?= e($b['nama']) ?>"></a>
    <div class="body">
      <span class="muted"><?= e($b['kategori'] ?? 'Lainnya') ?> · Stok <?= $b['stok'] ?></span>
      <h3><a href="<?= url('produk.php?id=' . $b['id']) ?>"><?= e($b['nama']) ?></a></h3>
      <div class="price"><?= rp($b['harga']) ?> <span class="muted">/ <?= e($b['satuan']) ?></span></div>
      <form method="post" action="<?= url('keranjang.php') ?>"><?= csrf() ?><input type="hidden" name="aksi" value="tambah"><input type="hidden" name="id" value="<?= $b['id'] ?>">
        <button class="btn full" <?= $b['stok'] ? '' : 'disabled' ?>><i class="ph ph-shopping-bag"></i><?= $b['stok'] ? 'Tambah' : 'Stok habis' ?></button></form>
    </div>
  </article>
<?php endforeach ?>
</div>
<?php if (!$produk): ?><div class="card">Buah tidak ditemukan.</div><?php endif;
page_end();
