<?php
require '_boot.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)post('id'); $aksi = post('aksi');
    if ($aksi === 'hapus') {
        if ($id === (int)$user['id']) flash('Tidak bisa menghapus akun sendiri.', 'err');
        elseif (q('SELECT 1 FROM pesanan WHERE user_id=?', [$id])->fetch()) flash('Pengguna punya riwayat pesanan. Nonaktifkan saja.', 'err');
        else { q('DELETE FROM users WHERE id=?', [$id]); flash('Pengguna dihapus.'); }
    } else {
        $email = strtolower(post('email')); $pw = post('password');
        $self = $id === (int)$user['id'];
        $role = $self ? 'admin' : (post('role') === 'admin' ? 'admin' : 'pelanggan');
        $aktif = $self || isset($_POST['aktif']) ? 1 : 0;
        if (!post('nama') || !filter_var($email, FILTER_VALIDATE_EMAIL)) flash('Nama/email tidak valid.', 'err');
        elseif (q('SELECT 1 FROM users WHERE email=? AND id<>?', [$email, $id])->fetch()) flash('Email sudah dipakai.', 'err');
        elseif ((!$id && strlen($pw) < 6) || ($pw !== '' && strlen($pw) < 6)) flash('Password minimal 6 karakter.', 'err');
        else {
            $data = [post('nama'), $email, post('telepon'), post('alamat'), $role, $aktif];
            if ($id) q('UPDATE users SET nama=?,email=?,telepon=?,alamat=?,role=?,aktif=? WHERE id=?', [...$data, $id]);
            else { q('INSERT INTO users (nama,email,telepon,alamat,role,aktif,password) VALUES (?,?,?,?,?,?,?)', [...$data, password_hash($pw, PASSWORD_DEFAULT)]); }
            if ($id && $pw !== '') q('UPDATE users SET password=? WHERE id=?', [password_hash($pw, PASSWORD_DEFAULT), $id]);
            flash('Pengguna disimpan.');
        }
    }
    go('admin/pengguna.php');
}
$f = q('SELECT * FROM users WHERE id=?', [(int)param('edit')])->fetch() ?: ['id'=>0,'nama'=>'','email'=>'','telepon'=>'','alamat'=>'','role'=>'pelanggan','aktif'=>1];
admin_start('Kelola Pengguna'); ?>
<form method="post" class="card"><?= csrf() ?><input type="hidden" name="id" value="<?= $f['id'] ?>">
<h3><?= $f['id'] ? 'Edit pengguna' : 'Tambah pengguna' ?></h3>
<div class="stats">
<div><label>Nama</label><input name="nama" required value="<?= e($f['nama']) ?>"></div>
<div><label>Email</label><input type="email" name="email" required value="<?= e($f['email']) ?>"></div>
<div><label>No. HP</label><input name="telepon" value="<?= e($f['telepon']) ?>"></div>
<div><label>Password <?= $f['id'] ? '(opsional)' : '' ?></label><input type="password" name="password" autocomplete="new-password"></div>
<div><label>Peran</label><select name="role"><option value="pelanggan">Pelanggan</option><option value="admin" <?= $f['role']==='admin'?'selected':'' ?>>Admin</option></select></div>
</div>
<label>Alamat</label><input name="alamat" value="<?= e($f['alamat']) ?>">
<label><input type="checkbox" name="aktif" <?= $f['aktif']?'checked':'' ?>> Akun aktif</label>
<div class="row mt"><button class="btn"><i class="ph ph-floppy-disk"></i>Simpan</button><?php if ($f['id']): ?><a class="btn ghost" href="pengguna.php">Batal</a><?php endif ?></div>
</form>
<div class="table mt"><table><tr><th>Nama</th><th>Email</th><th>Peran</th><th>Status</th><th>Aksi</th></tr>
<?php foreach (q('SELECT * FROM users ORDER BY id DESC') as $r): ?>
<tr><td><?= e($r['nama']) ?></td><td><?= e($r['email']) ?></td><td><?= e(ucfirst($r['role'])) ?></td><td><?= $r['aktif']?'Aktif':'Nonaktif' ?></td>
<td><div class="row"><a class="btn ghost sm" href="?edit=<?= $r['id'] ?>"><i class="ph ph-pencil-simple"></i></a>
<form method="post" onsubmit="return confirm('Hapus pengguna ini?')"><?= csrf() ?><input type="hidden" name="aksi" value="hapus"><input type="hidden" name="id" value="<?= $r['id'] ?>"><button class="btn red sm"><i class="ph ph-trash"></i></button></form></div></td></tr>
<?php endforeach ?></table></div>
<?php admin_end();
