<?php
require 'includes/init.php'; require 'includes/layout.php';
if ($user) go('index.php');
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = post('nama'); $email = strtolower(post('email')); $pw = post('password');
    if ($nama === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $err = 'Nama dan email yang valid wajib diisi.';
    elseif (strlen($pw) < 6) $err = 'Password minimal 6 karakter.';
    elseif ($pw !== post('konfirmasi')) $err = 'Konfirmasi password tidak sama.';
    elseif (q('SELECT 1 FROM users WHERE email=?', [$email])->fetch()) $err = 'Email sudah terdaftar.';
    else {
        q('INSERT INTO users (nama,email,password,telepon,alamat) VALUES (?,?,?,?,?)', [$nama, $email, password_hash($pw, PASSWORD_DEFAULT), post('telepon'), post('alamat')]);
        flash('Registrasi berhasil. Silakan login.'); go('login.php');
    }
}
page_start('Daftar'); ?>
<form method="post" class="card auth"><?= csrf() ?>
  <h1>Buat akun</h1><p class="muted">Daftar dulu, lalu login untuk berbelanja.</p>
  <?php if ($err): ?><div class="alert err mt"><i class="ph ph-warning-circle"></i><?= e($err) ?></div><?php endif ?>
  <label>Nama lengkap</label><input name="nama" required maxlength="100" value="<?= e(post('nama')) ?>">
  <label>Email</label><input type="email" name="email" required maxlength="120" value="<?= e(post('email')) ?>">
  <label>No. HP</label><input name="telepon" required maxlength="20" value="<?= e(post('telepon')) ?>">
  <label>Alamat</label><textarea name="alamat" required maxlength="500" rows="2"><?= e(post('alamat')) ?></textarea>
  <label>Password</label><input type="password" name="password" required minlength="6">
  <label>Ulangi password</label><input type="password" name="konfirmasi" required minlength="6">
  <button class="btn full"><i class="ph ph-user-plus"></i>Daftar</button>
  <p class="foot">Sudah punya akun? <a href="<?= url('login.php') ?>">Masuk</a></p>
</form>
<?php page_end();
