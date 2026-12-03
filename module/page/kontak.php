<?php
$pesanError = '';
$sukses = false;
$nama = $email = $isi = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama  = trim((string)($_POST['nama'] ?? ''));
    $email = trim((string)($_POST['email'] ?? ''));
    $isi   = trim((string)($_POST['pesan'] ?? ''));

    if (!verifikasiCsrf()) {
        $pesanError = 'Token keamanan tidak valid.';
    } elseif ($nama === '' || $isi === '') {
        $pesanError = 'Nama dan pesan wajib diisi.';
    } elseif (!validasiEmail($email)) {
        $pesanError = 'Format email tidak valid.';
    } else {
        $sukses = true;
    }
}

$form = new Form(url('kontak'), 'Kirim Pesan');
$form->addHidden('csrf', csrfToken());
$form->addField('nama', 'Nama Lengkap', 'text', [], $nama, true);
$form->addField('email', 'Email', 'email', [], $email, true);
$form->addField('pesan', 'Pesan', 'textarea', [], $isi, true);
?>
<section class="content">
    <h2>Kontak</h2>
    <?php if ($pesanError): ?><div class="alert alert-error"><?= e($pesanError) ?></div><?php endif; ?>
    <?php if ($sukses): ?>
        <div class="alert alert-success">Terima kasih, <?= e($nama) ?>. Pesan Anda: "<?= e(ringkasTeks($isi, 60)) ?>"</div>
    <?php endif; ?>
    <?php $form->displayForm(); ?>
</section>
