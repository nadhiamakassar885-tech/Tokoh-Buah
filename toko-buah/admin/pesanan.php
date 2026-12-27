<?php
require '_boot.php';
$id = (int)param('id');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    ubah_status($id, post('status')) ? flash('Status diperbarui.') : flash('Perubahan status tidak diizinkan.', 'err');
    go("admin/pesanan.php?id=$id");
}
$o = $id ? q('SELECT p.*, u.email FROM pesanan p JOIN users u ON u.id=p.user_id WHERE p.id=?', [$id])->fetch() : null;
admin_start($o ? "Pesanan #$id" : 'Kelola Pesanan');
if ($o):
$next = ['Menunggu'=>['Diproses','Dibatalkan'],'Diproses'=>['Dikirim','Dibatalkan'],'Dikirim'=>['Selesai','Dibatalkan']][$o['status']] ?? []; ?>
<a href="pesanan.php"><i class="ph ph-arrow-left"></i> Kembali</a>
<div class="split mt">
<div class="table"><table><tr><th>Produk</th><th>Harga</th><th>Jumlah</th><th>Subtotal</th></tr>
<?php foreach (q('SELECT * FROM pesanan_item WHERE pesanan_id=?', [$id]) as $i): ?><tr><td><?= e($i['nama']) ?></td><td><?= rp($i['harga']) ?></td><td><?= $i['jumlah'] ?></td><td><?= rp($i['harga']*$i['jumlah']) ?></td></tr><?php endforeach ?>
<tr><td colspan="3">Ongkir</td><td><?= rp($o['ongkir']) ?></td></tr><tr><td colspan="3"><b>Total</b></td><td class="price"><?= rp($o['total']) ?></td></tr></table></div>
<div class="card"><?= badge($o['status']) ?>
<p class="mt"><b><?= e($o['penerima']) ?></b><br><?= e($o['email']) ?><br><?= e($o['telepon']) ?><br><?= e($o['alamat']) ?></p>
<?php if ($o['catatan']): ?><p class="muted">Catatan: <?= e($o['catatan']) ?></p><?php endif ?>
<p class="mt">Pembayaran: <b><?= e($o['metode']) ?></b></p>
<?php if ($o['bukti']): ?><a href="<?= url($o['bukti']) ?>" target="_blank"><i class="ph ph-image"></i> Lihat bukti transfer</a><?php elseif ($o['metode']==='Transfer'): ?><p class="muted">Belum ada bukti transfer.</p><?php endif ?>
<div class="row mt"><?php foreach ($next as $s): ?><form method="post"><?= csrf() ?><button class="btn sm <?= $s==='Dibatalkan'?'red':'' ?>" name="status" value="<?= $s ?>"><?= $s==='Dibatalkan'?'Batalkan':"Tandai $s" ?></button></form><?php endforeach ?></div>
</div></div>
<?php else: ?>
<div class="table"><table><tr><th>No</th><th>Tanggal</th><th>Penerima</th><th>Bayar</th><th>Total</th><th>Status</th><th></th></tr>
<?php foreach (q('SELECT * FROM pesanan ORDER BY id DESC') as $r): ?>
<tr><td>#<?= $r['id'] ?></td><td><?= date('d/m/Y H:i', strtotime($r['dibuat'])) ?></td><td><?= e($r['penerima']) ?></td><td><?= e($r['metode']) ?></td><td><?= rp($r['total']) ?></td><td><?= badge($r['status']) ?></td><td><a class="btn ghost sm" href="?id=<?= $r['id'] ?>">Kelola</a></td></tr>
<?php endforeach ?></table></div>
<?php endif; admin_end();
