<?php
require '_boot.php';
$valid = fn($d) => preg_match('/^\d{4}-\d{2}-\d{2}$/', $d);
$dari = $valid(param('dari')) ? param('dari') : date('Y-m-01');
$sampai = $valid(param('sampai')) ? param('sampai') : date('Y-m-d');
$p = [$dari, "$sampai 23:59:59"];
$rows = q("SELECT * FROM pesanan WHERE status='Selesai' AND dibuat BETWEEN ? AND ? ORDER BY id", $p)->fetchAll();
$laris = q("SELECT i.nama, SUM(i.jumlah) qty, SUM(i.jumlah*i.harga) nilai FROM pesanan_item i JOIN pesanan o ON o.id=i.pesanan_id WHERE o.status='Selesai' AND o.dibuat BETWEEN ? AND ? GROUP BY i.nama ORDER BY qty DESC", $p)->fetchAll();
admin_start('Laporan Penjualan'); ?>
<form class="filters"><input type="date" name="dari" value="<?= e($dari) ?>"><input type="date" name="sampai" value="<?= e($sampai) ?>"><button class="btn">Tampilkan</button><button type="button" class="btn ghost" onclick="print()"><i class="ph ph-printer"></i>Cetak</button></form>
<div class="stats"><div class="card"><b><?= count($rows) ?></b><span class="muted">Pesanan selesai</span></div><div class="card"><b><?= rp(array_sum(array_column($rows, 'total'))) ?></b><span class="muted">Total pendapatan (termasuk ongkir)</span></div></div>
<h2>Produk terlaris</h2>
<div class="table"><table><tr><th>Produk</th><th>Terjual</th><th>Nilai</th></tr><?php foreach ($laris as $l): ?><tr><td><?= e($l['nama']) ?></td><td><?= $l['qty'] ?></td><td><?= rp($l['nilai']) ?></td></tr><?php endforeach ?></table></div>
<h2>Rincian pesanan</h2>
<div class="table"><table><tr><th>No</th><th>Tanggal</th><th>Penerima</th><th>Total</th></tr><?php foreach ($rows as $r): ?><tr><td>#<?= $r['id'] ?></td><td><?= date('d/m/Y', strtotime($r['dibuat'])) ?></td><td><?= e($r['penerima']) ?></td><td><?= rp($r['total']) ?></td></tr><?php endforeach ?></table></div>
<?php admin_end();
