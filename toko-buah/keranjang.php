<?php
require 'includes/init.php'; require 'includes/layout.php';
wajib_pelanggan();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = post('aksi'); $id = (int)post('id');
    if ($aksi === 'tambah') {
        $stok = (int)q('SELECT stok FROM produk WHERE id=? AND aktif=1', [$id])->fetchColumn();
        $n = min($stok, ($_SESSION['cart'][$id] ?? 0) + max(1, (int)post('jumlah')));
        if ($n > 0) { $_SESSION['cart'][$id] = $n; flash('Ditambahkan ke keranjang.'); } else flash('Stok habis.', 'err');
    } elseif ($aksi === 'ubah') {
        foreach ((array)($_POST['qty'] ?? []) as $pid => $n) {
            if ((int)$n > 0) $_SESSION['cart'][(int)$pid] = (int)$n; else unset($_SESSION['cart'][(int)$pid]);
        }
        if (post('lanjut')) go('checkout.php');
    } elseif ($aksi === 'hapus') unset($_SESSION['cart'][$id]);
    go('keranjang.php');
}
$items = []; $sub = 0;
foreach ($_SESSION['cart'] ?? [] as $id => $n) {
    $b = q('SELECT * FROM produk WHERE id=? AND aktif=1 AND stok>0', [$id])->fetch();
    if (!$b) { unset($_SESSION['cart'][$id]); continue; }
    $_SESSION['cart'][$id] = $b['jumlah'] = min($n, (int)$b['stok']);
    $sub += $b['harga'] * $b['jumlah']; $items[] = $b;
}
page_start('Keranjang'); ?>
<h2>Keranjang Belanja</h2>
<?php if (!$items): ?>
  <div class="card">Keranjang masih kosong. <a href="<?= url('index.php') ?>#katalog">Mulai belanja</a></div>
<?php else: ?>
<form method="post" id="hapus"><?= csrf() ?><input type="hidden" name="aksi" value="hapus"></form>
<div class="split">
  <form method="post" id="cart"><?= csrf() ?><input type="hidden" name="aksi" value="ubah">
    <div class="table"><table><tr><th>Produk</th><th>Harga</th><th>Jumlah</th><th>Subtotal</th><th></th></tr>
    <?php foreach ($items as $b): ?>
      <tr><td><b><?= e($b['nama']) ?></b></td><td><?= rp($b['harga']) ?></td>
        <td><input type="number" name="qty[<?= $b['id'] ?>]" value="<?= $b['jumlah'] ?>" min="0" max="<?= $b['stok'] ?>"></td>
        <td><?= rp($b['harga'] * $b['jumlah']) ?></td>
        <td><button class="btn red sm" form="hapus" name="id" value="<?= $b['id'] ?>" title="Hapus"><i class="ph ph-trash"></i></button></td></tr>
    <?php endforeach ?>
    </table></div>
    <button class="btn ghost mt"><i class="ph ph-arrows-clockwise"></i>Perbarui jumlah</button>
  </form>
  <div class="card"><h3>Ringkasan</h3>
    <p class="row between mt"><span>Subtotal</span><b><?= rp($sub) ?></b></p>
    <p class="row between"><span>Ongkir</span><b><?= rp(toko('ongkir')) ?></b></p>
    <p class="row between price mt"><span>Total</span><span><?= rp($sub + (int)toko('ongkir')) ?></span></p>
    <button class="btn orange full mt" form="cart" name="lanjut" value="1">Checkout <i class="ph ph-arrow-right"></i></button>
  </div>
</div>
<?php endif; page_end();
