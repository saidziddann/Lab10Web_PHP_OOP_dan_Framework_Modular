<?php
$nama = '';
$email = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama  = trim((string)($_POST['nama'] ?? ''));
    $email = trim((string)($_POST['email'] ?? ''));

    if (!verifikasiCsrf()) {
        $errors[] = 'Token keamanan tidak valid.';
    }
    if ($nama === '') {
        $errors[] = 'Nama wajib diisi.';
    }
    if (!validasiEmail($email)) {
        $errors[] = 'Format email tidak valid.';
    }

    if (!$errors) {
        try {
            $db->insertUser($nama, $email);
            setFlash('success', 'Pengguna berhasil ditambahkan.');
            redirect('user/index');
        } catch (mysqli_sql_exception $ex) {
            $errors[] = ($ex->getCode() === 1062) ? 'Email sudah terdaftar.' : 'Gagal menyimpan data pengguna.';
        }
    }
}

$form = new Form(url('user/tambah'), 'Simpan Pengguna', url('user/index'));
$form->addHidden('csrf', csrfToken());
$form->addField('nama', 'Nama Lengkap', 'text', [], $nama, true);
$form->addField('email', 'Alamat Email', 'email', [], $email, true);
?>
<section>
    <h2>Tambah Pengguna</h2>
    <?php foreach ($errors as $er): ?>
        <div class="alert alert-error"><?= e($er) ?></div>
    <?php endforeach; ?>
    <?php $form->displayForm(); ?>
</section>
