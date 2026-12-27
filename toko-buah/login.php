<?php
require 'includes/init.php'; require 'includes/layout.php';
if ($user) go($user['role'] === 'admin' ? 'admin/index.php' : 'index.php');
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = q('SELECT * FROM users WHERE email=?', [strtolower(post('email'))])->fetch();
    if (!$u || !password_verify(post('password'), $u['password'])) $err = 'Email atau password salah.';
    elseif (!$u['aktif']) $err = 'Akun Anda dinonaktifkan. Hubungi admin.';
    else {
        session_regenerate_id(true); $_SESSION['uid'] = $u['id']; unset($_SESSION['cart']);
        flash('Selamat datang, ' . $u['nama'] . '!');
        go($u['role'] === 'admin' ? 'admin/index.php' : 'index.php');
    }
}
page_start('Masuk'); ?>
<?php if ($err): ?><div class="alert err"><i class="ph ph-warning-circle"></i><?= e($err) ?></div><?php endif ?>
<form method="post" class="card auth"><?= csrf() ?>
  <h1>Masuk</h1><p class="muted">Untuk pelanggan dan admin.</p>
  <label>Email</label><input type="email" name="email" required value="<?= e(post('email')) ?>">
  <label>Password</label><input type="password" name="password" required>
  <button class="btn full"><i class="ph ph-sign-in"></i>Masuk</button>
  <p class="foot">Belum punya akun? <a href="<?= url('register.php') ?>">Daftar dulu</a></p>
</form>
<?php page_end();
