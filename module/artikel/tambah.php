<?php
$kategoriRows = $db->getAll('kategori', 'nama_kategori ASC');
$kategoriOpts = ['' => '-- Pilih Kategori --'];
foreach ($kategoriRows as $kr) {
    $kategoriOpts[(string)$kr['id']] = $kr['nama_kategori'];
}

$judul = '';
$kategoriId = '';
$status = 'Published';
$tags = [];
$isi = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul      = trim((string)($_POST['judul'] ?? ''));
    $kategoriId = trim((string)($_POST['kategori_id'] ?? ''));
    $status     = trim((string)($_POST['status'] ?? 'Published'));
    $tags       = isset($_POST['tag']) && is_array($_POST['tag']) ? $_POST['tag'] : [];
    $isi        = trim((string)($_POST['isi'] ?? ''));

    if (!verifikasiCsrf()) {
        $errors[] = 'Token keamanan tidak valid.';
    }
    if ($judul === '') {
        $errors[] = 'Judul artikel wajib diisi.';
    }
    if ($isi === '') {
        $errors[] = 'Isi artikel wajib diisi.';
    }
    if (!in_array($status, ['Draft', 'Published'], true)) {
        $errors[] = 'Status tidak valid.';
    }

    if (!$errors) {
        try {
            $dataInsert = [
                'judul'  => $judul,
                'status' => $status,
                'tag'    => implode(', ', $tags),
                'isi'    => $isi
            ];
            if ($kategoriId !== '' && ctype_digit($kategoriId)) {
                $dataInsert['kategori_id'] = (int)$kategoriId;
            }
            $db->insert('artikel', $dataInsert);
            setFlash('success', 'Artikel berhasil disimpan.');
            redirect('artikel/index');
        } catch (Throwable $ex) {
            error_log($ex->getMessage());
            $errors[] = 'Gagal menyimpan artikel ke database.';
        }
    }
}

$form = new Form(url('artikel/tambah'), 'Simpan Artikel', url('artikel/index'));
$form->addHidden('csrf', csrfToken());
$form->addField('judul', 'Judul Artikel', 'text', [], $judul, true);
$form->addField('kategori_id', 'Kategori', 'select', $kategoriOpts, $kategoriId, false);
$form->addField('status', 'Status Publikasi', 'radio', [
    'Published' => 'Published',
    'Draft'     => 'Draft'
], $status, true);
$form->addField('tag', 'Tag Topik', 'checkbox', [
    'PHP'       => 'PHP',
    'OOP'       => 'OOP',
    'Database'  => 'Database',
    'Tutorial'  => 'Tutorial'
], $tags);
$form->addField('isi', 'Isi Artikel', 'textarea', [], $isi, true);
?>
<section>
    <h2>Tambah Artikel</h2>
    <?php foreach ($errors as $er): ?>
        <div class="alert alert-error"><?= e($er) ?></div>
    <?php endforeach; ?>
    <?php $form->displayForm(); ?>
</section>
