<?php
require 'includes/init.php'; require 'includes/layout.php';
$u = wajib_login();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pw = post('password');
    if (!post('nama')) flash('Nama wajib diisi.', 'err');
    elseif ($pw !== '' && strlen($pw) < 6) flash('Password minimal 6 karakter.', 'err');
    else {
        q('UPDATE users SET nama=?,telepon=?,alamat=? WHERE id=?', [post('nama'), post('telepon'), post('alamat'), $u['id']]);
        if ($pw !== '') q('UPDATE users SET password=? WHERE id=?', [password_hash($pw, PASSWORD_DEFAULT), $u['id']]);
        flash('Profil disimpan.');
    }
    go('profil.php');
}
page_start('Profil'); ?>
<form method="post" class="card auth"><?= csrf() ?>
  <h1>Profil Saya</h1><p class="muted"><?= e($u['email']) ?></p>
  <label>Nama</label><input name="nama" required value="<?= e($u['nama']) ?>">
  <label>No. HP</label><input name="telepon" maxlength="20" value="<?= e($u['telepon']) ?>">
  <label>Alamat</label><textarea name="alamat" maxlength="500" rows="3"><?= e($u['alamat']) ?></textarea>
  <label>Password baru (kosongkan jika tidak diubah)</label><input type="password" name="password" minlength="6">
  <button class="btn full"><i class="ph ph-floppy-disk"></i>Simpan</button>
</form>
<?php page_end();
