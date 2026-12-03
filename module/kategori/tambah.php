<?php
$namaKategori = '';
$keterangan = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $namaKategori = trim((string)($_POST['nama_kategori'] ?? ''));
    $keterangan   = trim((string)($_POST['keterangan'] ?? ''));

    if (!verifikasiCsrf()) {
        $errors[] = 'Token keamanan tidak valid.';
    }
    if ($namaKategori === '') {
        $errors[] = 'Nama kategori wajib diisi.';
    }

    if (!$errors) {
        try {
            $db->insert('kategori', [
                'nama_kategori' => $namaKategori,
                'keterangan'    => $keterangan
            ]);
            setFlash('success', 'Kategori berhasil ditambahkan.');
            redirect('kategori/index');
        } catch (mysqli_sql_exception $ex) {
            $errors[] = ($ex->getCode() === 1062) ? 'Nama kategori sudah ada.' : 'Gagal menyimpan kategori.';
        }
    }
}

$form = new Form(url('kategori/tambah'), 'Simpan Kategori', url('kategori/index'));
$form->addHidden('csrf', csrfToken());
$form->addField('nama_kategori', 'Nama Kategori', 'text', [], $namaKategori, true);
$form->addField('keterangan', 'Keterangan', 'textarea', [], $keterangan, false);
?>
<section>
    <h2>Tambah Kategori</h2>
    <?php foreach ($errors as $er): ?>
        <div class="alert alert-error"><?= e($er) ?></div>
    <?php endforeach; ?>
    <?php $form->displayForm(); ?>
</section>
