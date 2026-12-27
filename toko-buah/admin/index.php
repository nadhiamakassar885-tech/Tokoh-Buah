<?php
require '_boot.php';
admin_start('Dashboard');
$s = [
  ['currency-circle-dollar', 'Pendapatan (selesai)', rp(q("SELECT COALESCE(SUM(total),0) FROM pesanan WHERE status='Selesai'")->fetchColumn())],
  ['hourglass', 'Pesanan menunggu', q("SELECT COUNT(*) FROM pesanan WHERE status='Menunggu'")->fetchColumn()],
  ['package', 'Produk', q('SELECT COUNT(*) FROM produk')->fetchColumn()],
  ['users', 'Pelanggan', q("SELECT COUNT(*) FROM users WHERE role='pelanggan'")->fetchColumn()],
]; ?>
<div class="stats"><?php foreach ($s as [$i, $l, $v]): ?><div class="card"><i class="ph ph-<?= $i ?>"></i><b><?= e($v) ?></b><span class="muted"><?= $l ?></span></div><?php endforeach ?></div>
<h2>Pesanan terbaru</h2>
<div class="table"><table><tr><th>No</th><th>Pelanggan</th><th>Total</th><th>Status</th><th></th></tr>
<?php foreach (q('SELECT * FROM pesanan ORDER BY id DESC LIMIT 6') as $r): ?>
<tr><td>#<?= $r['id'] ?></td><td><?= e($r['penerima']) ?></td><td><?= rp($r['total']) ?></td><td><?= badge($r['status']) ?></td><td><a class="btn ghost sm" href="pesanan.php?id=<?= $r['id'] ?>">Kelola</a></td></tr>
<?php endforeach ?></table></div>
<h2>Stok menipis (≤ 10)</h2>
<div class="table"><table><tr><th>Produk</th><th>Stok</th><th></th></tr>
<?php foreach (q('SELECT * FROM produk WHERE stok<=10 ORDER BY stok') as $b): ?>
<tr><td><?= e($b['nama']) ?></td><td><?= $b['stok'] ?> <?= e($b['satuan']) ?></td><td><a class="btn ghost sm" href="produk.php?edit=<?= $b['id'] ?>">Tambah stok</a></td></tr>
<?php endforeach ?></table></div>
<?php admin_end();
