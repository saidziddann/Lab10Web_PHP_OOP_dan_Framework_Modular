<?php
$id = filter_var($_GET['id'] ?? $_POST['id'] ?? null, FILTER_VALIDATE_INT);
if (!$id) {
    setFlash('error', 'ID pengguna tidak valid.');
    redirect('user/index');
}

$user = $db->getById('users', (int)$id);
if (!$user) {
    setFlash('error', 'Pengguna tidak ditemukan.');
    redirect('user/index');
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user['nama']  = trim((string)($_POST['nama'] ?? ''));
    $user['email'] = trim((string)($_POST['email'] ?? ''));

    if (!verifikasiCsrf()) {
        $errors[] = 'Token keamanan tidak valid.';
    }
    if ($user['nama'] === '') {
        $errors[] = 'Nama wajib diisi.';
    }
    if (!validasiEmail($user['email'])) {
        $errors[] = 'Format email tidak valid.';
    }

    if (!$errors) {
        try {
            $db->update('users', [
                'nama'  => $user['nama'],
                'email' => $user['email']
            ], (int)$id);
            setFlash('success', 'Data pengguna berhasil diperbarui.');
            redirect('user/index');
        } catch (mysqli_sql_exception $ex) {
            $errors[] = ($ex->getCode() === 1062) ? 'Email sudah digunakan pengguna lain.' : 'Gagal memperbarui data.';
        }
    }
}

$form = new Form(url('user/ubah', ['id' => $id]), 'Perbarui Data', url('user/index'));
$form->addHidden('csrf', csrfToken());
$form->addHidden('id', (string)$id);
$form->addField('nama', 'Nama Lengkap', 'text', [], $user['nama'], true);
$form->addField('email', 'Alamat Email', 'email', [], $user['email'], true);
?>
<section>
    <h2>Ubah Data Pengguna</h2>
    <?php foreach ($errors as $er): ?>
        <div class="alert alert-error"><?= e($er) ?></div>
    <?php endforeach; ?>
    <?php $form->displayForm(); ?>
</section>
