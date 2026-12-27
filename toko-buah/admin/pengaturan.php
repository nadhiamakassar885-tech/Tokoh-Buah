<?php
require '_boot.php';
$label = ['nama_toko'=>'Nama toko','slogan'=>'Slogan (judul beranda)','telepon'=>'Telepon','alamat'=>'Alamat','rekening'=>'Rekening transfer','ongkir'=>'Ongkos kirim (Rp)'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($label as $k => $_) q('UPDATE pengaturan SET nilai=? WHERE kunci=?', [$k === 'ongkir' ? (string)max(0, (int)post($k)) : post($k), $k]);
    flash('Pengaturan disimpan.'); go('admin/pengaturan.php');
}
admin_start('Pengaturan Toko'); ?>
<form method="post" class="card" style="max-width:640px"><?= csrf() ?>
<?php foreach ($label as $k => $l): ?><label><?= $l ?></label><input name="<?= $k ?>" maxlength="500" required <?= $k==='ongkir'?'type="number" min="0"':'' ?> value="<?= e(toko($k)) ?>"><?php endforeach ?>
<button class="btn mt"><i class="ph ph-floppy-disk"></i>Simpan</button></form>
<p class="mt"><a href="<?= url('profil.php') ?>"><i class="ph ph-key"></i> Ganti password admin</a></p>
<?php admin_end();
