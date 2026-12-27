<?php
function head(string $title): void { ?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e($title) ?> · <?= e(toko('nama_toko')) ?></title>
<link rel="stylesheet" href="<?= url('assets/icons/style.css') ?>">
<link rel="stylesheet" href="<?= url('assets/css/style.css') ?>">
</head>
<?php }

function notif(): void {
    if (empty($_SESSION['flash'])) return;
    [$m, $t] = $_SESSION['flash']; unset($_SESSION['flash']);
    echo '<div class="alert ' . e($t) . '"><i class="ph ' . ($t === 'ok' ? 'ph-check-circle' : 'ph-warning-circle') . '"></i>' . e($m) . '</div>';
}

function page_start(string $title): void {
    global $user; head($title);
    $n = array_sum($_SESSION['cart'] ?? []); ?>
<body>
<header class="nav"><div class="wrap">
  <a class="brand" href="<?= url('index.php') ?>"><i class="ph ph-orange-slice"></i><?= e(toko('nama_toko')) ?></a>
  <nav>
    <a href="<?= url('index.php') ?>#katalog"><i class="ph ph-storefront"></i><span>Belanja</span></a>
    <?php if ($user && $user['role'] === 'admin'): ?>
      <a href="<?= url('admin/index.php') ?>"><i class="ph ph-squares-four"></i><span>Panel Admin</span></a>
    <?php elseif ($user): ?>
      <a href="<?= url('keranjang.php') ?>"><i class="ph ph-shopping-bag"></i><span>Keranjang</span><?php if ($n): ?><b class="count"><?= $n ?></b><?php endif ?></a>
      <a href="<?= url('pesanan.php') ?>"><i class="ph ph-receipt"></i><span>Pesanan</span></a>
      <a href="<?= url('profil.php') ?>"><i class="ph ph-user-circle"></i><span>Profil</span></a>
    <?php endif ?>
    <?php if ($user): ?>
      <form method="post" action="<?= url('logout.php') ?>"><?= csrf() ?><button class="btn ghost"><i class="ph ph-sign-out"></i><span>Keluar</span></button></form>
    <?php else: ?>
      <a href="<?= url('login.php') ?>"><i class="ph ph-sign-in"></i><span>Masuk</span></a>
      <a class="btn" href="<?= url('register.php') ?>">Daftar</a>
    <?php endif ?>
  </nav>
</div></header>
<main class="wrap"><?php notif();
}

function page_end(): void { ?>
</main>
<footer><div class="wrap">
  <div><strong class="brand"><i class="ph ph-orange-slice"></i><?= e(toko('nama_toko')) ?></strong><p><?= e(toko('slogan')) ?></p></div>
  <div><p><i class="ph ph-map-pin"></i> <?= e(toko('alamat')) ?></p><p><i class="ph ph-phone"></i> <?= e(toko('telepon')) ?></p></div>
</div></footer>
</body></html>
<?php }

function admin_start(string $title): void {
    global $user; head($title);
    $cur = basename($_SERVER['SCRIPT_NAME']); ?>
<body class="admin">
<aside>
  <a class="brand" href="<?= url('admin/index.php') ?>"><i class="ph ph-orange-slice"></i><?= e(toko('nama_toko')) ?></a>
  <nav>
  <?php foreach ([['index','squares-four','Dashboard'],['produk','package','Produk'],['kategori','tag','Kategori'],['pesanan','receipt','Pesanan'],['pengguna','users','Pengguna'],['laporan','chart-bar','Laporan'],['pengaturan','gear','Pengaturan']] as [$f,$i,$l]): ?>
    <a class="<?= $cur === "$f.php" ? 'on' : '' ?>" href="<?= url("admin/$f.php") ?>"><i class="ph ph-<?= $i ?>"></i><?= $l ?></a>
  <?php endforeach ?>
    <a href="<?= url('index.php') ?>"><i class="ph ph-storefront"></i>Lihat Toko</a>
  </nav>
  <form method="post" action="<?= url('logout.php') ?>"><?= csrf() ?><button class="btn ghost"><i class="ph ph-sign-out"></i>Keluar</button></form>
</aside>
<main>
<div class="top"><h1><?= e($title) ?></h1><span class="muted"><i class="ph ph-user-circle"></i> <?= e($user['nama']) ?></span></div>
<?php notif();
}
function admin_end(): void { echo '</main></body></html>'; }
