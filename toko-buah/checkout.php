<?php
require 'includes/init.php'; require 'includes/layout.php';
$u = wajib_pelanggan();
$cart = $_SESSION['cart'] ?? [];
if (!$cart) go('keranjang.php');
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $metode = post('metode');
        if (!post('penerima') || !post('telepon') || !post('alamat') || !in_array($metode, ['COD', 'Transfer'], true)) throw new RuntimeException('Lengkapi data pengiriman.');
        $db->beginTransaction();
        $items = []; $sub = 0;
        foreach ($cart as $id => $n) {
            // FOR UPDATE mencegah stok terjual dua kali
            $b = q('SELECT * FROM produk WHERE id=? AND aktif=1 FOR UPDATE', [$id])->fetch();
            if (!$b || $b['stok'] < $n) throw new RuntimeException('Stok ' . ($b['nama'] ?? 'produk') . ' tidak mencukupi. Periksa keranjang.');
            $items[] = [$b, $n]; $sub += $b['harga'] * $n;
        }
        $ongkir = (int)toko('ongkir');
        q('INSERT INTO pesanan (user_id,penerima,telepon,alamat,catatan,metode,ongkir,total) VALUES (?,?,?,?,?,?,?,?)',
          [$u['id'], post('penerima'), post('telepon'), post('alamat'), post('catatan'), $metode, $ongkir, $sub + $ongkir]);
        $pid = (int)$db->lastInsertId();
        foreach ($items as [$b, $n]) {
            q('INSERT INTO pesanan_item (pesanan_id,produk_id,nama,harga,jumlah) VALUES (?,?,?,?,?)', [$pid, $b['id'], $b['nama'], $b['harga'], $n]);
            q('UPDATE produk SET stok=stok-? WHERE id=?', [$n, $b['id']]);
        }
        $db->commit();
        unset($_SESSION['cart']);
        flash('Pesanan berhasil dibuat.'); go("pesanan.php?id=$pid");
    } catch (RuntimeException $ex) {
        if ($db->inTransaction()) $db->rollBack();
        $err = $ex instanceof PDOException ? 'Pesanan gagal disimpan, coba lagi.' : $ex->getMessage();
    }
}
page_start('Checkout'); ?>
<h2>Checkout</h2>
<?php if ($err): ?><div class="alert err"><i class="ph ph-warning-circle"></i><?= e($err) ?></div><?php endif ?>
<form method="post" class="card auth"><?= csrf() ?>
  <label>Nama penerima</label><input name="penerima" required maxlength="100" value="<?= e($u['nama']) ?>">
  <label>No. HP</label><input name="telepon" required maxlength="20" value="<?= e($u['telepon']) ?>">
  <label>Alamat pengiriman</label><textarea name="alamat" required maxlength="500" rows="3"><?= e($u['alamat']) ?></textarea>
  <label>Catatan (opsional)</label><input name="catatan" maxlength="300">
  <label>Metode pembayaran</label><select name="metode"><option value="COD">Bayar di tempat (COD)</option><option value="Transfer">Transfer bank</option></select>
  <p class="muted mt"><i class="ph ph-bank"></i> Rekening: <?= e(toko('rekening')) ?>. Bukti transfer diunggah setelah pesanan dibuat.</p>
  <button class="btn orange full"><i class="ph ph-check-circle"></i>Buat pesanan</button>
</form>
<?php page_end();
