<?php
require 'includes/init.php'; require 'includes/layout.php';
$u = wajib_pelanggan();
$id = (int)param('id');
$o = null;
if ($id) {
    $o = q('SELECT * FROM pesanan WHERE id=? AND user_id=?', [$id, $u['id']])->fetch();
    if (!$o) go('pesanan.php');
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $o) {
    if (post('aksi') === 'batal' && $o['status'] === 'Menunggu') {
        ubah_status($id, 'Dibatalkan'); flash('Pesanan dibatalkan.');
    } elseif (post('aksi') === 'bukti' && $o['metode'] === 'Transfer' && $o['status'] === 'Menunggu') {
        try {
            $f = upload('bukti', 'bukti');
            if ($f) { q('UPDATE pesanan SET bukti=? WHERE id=?', [$f, $id]); flash('Bukti transfer terkirim.'); }
        } catch (RuntimeException $ex) { flash($ex->getMessage(), 'err'); }
    }
    go("pesanan.php?id=$id");
}
page_start('Pesanan');
if ($o): ?>
<h2>Pesanan #<?= $o['id'] ?> <?= badge($o['status']) ?></h2>
<div class="split">
  <div class="table"><table><tr><th>Produk</th><th>Harga</th><th>Jumlah</th><th>Subtotal</th></tr>
    <?php foreach (q('SELECT * FROM pesanan_item WHERE pesanan_id=?', [$id]) as $i): ?>
      <tr><td><?= e($i['nama']) ?></td><td><?= rp($i['harga']) ?></td><td><?= $i['jumlah'] ?></td><td><?= rp($i['harga'] * $i['jumlah']) ?></td></tr>
    <?php endforeach ?>
    <tr><td colspan="3">Ongkir</td><td><?= rp($o['ongkir']) ?></td></tr>
    <tr><td colspan="3"><b>Total</b></td><td class="price"><?= rp($o['total']) ?></td></tr>
  </table></div>
  <div class="card"><h3>Pengiriman</h3>
    <p class="mt"><?= e($o['penerima']) ?> · <?= e($o['telepon']) ?><br><?= e($o['alamat']) ?></p>
    <p class="muted">Pembayaran: <?= e($o['metode']) ?></p>
    <?php if ($o['metode'] === 'Transfer' && $o['status'] === 'Menunggu'): ?>
      <p class="mt"><b>Transfer ke:</b><br><?= e(toko('rekening')) ?></p>
      <form method="post" enctype="multipart/form-data"><?= csrf() ?><input type="hidden" name="aksi" value="bukti">
        <label>Bukti transfer (maks 2 MB)</label><input type="file" name="bukti" accept="image/*" required>
        <button class="btn full mt"><i class="ph ph-upload-simple"></i>Unggah bukti</button></form>
      <?php if ($o['bukti']): ?><p class="muted mt">Bukti sudah dikirim, menunggu verifikasi admin.</p><?php endif ?>
    <?php endif ?>
    <?php if ($o['status'] === 'Menunggu'): ?>
      <form method="post" onsubmit="return confirm('Batalkan pesanan ini?')"><?= csrf() ?><input type="hidden" name="aksi" value="batal"><button class="btn red full mt">Batalkan pesanan</button></form>
    <?php endif ?>
  </div>
</div>
<?php else:
$list = q('SELECT * FROM pesanan WHERE user_id=? ORDER BY id DESC', [$u['id']])->fetchAll(); ?>
<h2>Riwayat Pesanan</h2>
<?php if (!$list): ?><div class="card">Belum ada pesanan.</div><?php else: ?>
<div class="table"><table><tr><th>No</th><th>Tanggal</th><th>Total</th><th>Status</th><th></th></tr>
<?php foreach ($list as $r): ?>
  <tr><td>#<?= $r['id'] ?></td><td><?= date('d/m/Y H:i', strtotime($r['dibuat'])) ?></td><td><?= rp($r['total']) ?></td><td><?= badge($r['status']) ?></td><td><a class="btn ghost sm" href="?id=<?= $r['id'] ?>">Detail</a></td></tr>
<?php endforeach ?>
</table></div>
<?php endif; endif; page_end();
