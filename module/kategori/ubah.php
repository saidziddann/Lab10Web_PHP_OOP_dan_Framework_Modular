<?php
$id = filter_var($_GET['id'] ?? $_POST['id'] ?? null, FILTER_VALIDATE_INT);
if (!$id) {
    setFlash('error', 'ID kategori tidak valid.');
    redirect('kategori/index');
}

$kat = $db->getById('kategori', (int)$id);
if (!$kat) {
    setFlash('error', 'Kategori tidak ditemukan.');
    redirect('kategori/index');
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kat['nama_kategori'] = trim((string)($_POST['nama_kategori'] ?? ''));
    $kat['keterangan']    = trim((string)($_POST['keterangan'] ?? ''));

    if (!verifikasiCsrf()) {
        $errors[] = 'Token keamanan tidak valid.';
    }
    if ($kat['nama_kategori'] === '') {
        $errors[] = 'Nama kategori wajib diisi.';
    }

    if (!$errors) {
        try {
            $db->update('kategori', [
                'nama_kategori' => $kat['nama_kategori'],
                'keterangan'    => $kat['keterangan']
            ], (int)$id);
            setFlash('success', 'Kategori berhasil diperbarui.');
            redirect('kategori/index');
        } catch (mysqli_sql_exception $ex) {
            $errors[] = ($ex->getCode() === 1062) ? 'Nama kategori sudah digunakan.' : 'Gagal memperbarui kategori.';
        }
    }
}

$form = new Form(url('kategori/ubah', ['id' => $id]), 'Perbarui Kategori', url('kategori/index'));
$form->addHidden('csrf', csrfToken());
$form->addHidden('id', (string)$id);
$form->addField('nama_kategori', 'Nama Kategori', 'text', [], $kat['nama_kategori'], true);
$form->addField('keterangan', 'Keterangan', 'textarea', [], $kat['keterangan'] ?? '', false);
?>
<section>
    <h2>Ubah Kategori</h2>
    <?php foreach ($errors as $er): ?>
        <div class="alert alert-error"><?= e($er) ?></div>
    <?php endforeach; ?>
    <?php $form->displayForm(); ?>
</section>
