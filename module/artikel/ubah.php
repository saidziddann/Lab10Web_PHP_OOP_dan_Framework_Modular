<?php
$id = filter_var($_GET['id'] ?? $_POST['id'] ?? null, FILTER_VALIDATE_INT);
if (!$id) {
    setFlash('error', 'ID artikel tidak valid.');
    redirect('artikel/index');
}

$artikel = $db->getById('artikel', (int)$id);
if (!$artikel) {
    setFlash('error', 'Artikel tidak ditemukan.');
    redirect('artikel/index');
}

$kategoriRows = $db->getAll('kategori', 'nama_kategori ASC');
$kategoriOpts = ['' => '-- Pilih Kategori --'];
foreach ($kategoriRows as $kr) {
    $kategoriOpts[(string)$kr['id']] = $kr['nama_kategori'];
}

$judul      = $artikel['judul'];
$kategoriId = (string)($artikel['kategori_id'] ?? '');
$status     = $artikel['status'];
$tags       = $artikel['tag'] ? array_map('trim', explode(',', $artikel['tag'])) : [];
$isi        = $artikel['isi'];
$errors     = [];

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

    if (!$errors) {
        try {
            $dataUpdate = [
                'judul'       => $judul,
                'kategori_id' => ($kategoriId !== '' && ctype_digit($kategoriId)) ? (int)$kategoriId : null,
                'status'      => $status,
                'tag'         => implode(', ', $tags),
                'isi'         => $isi
            ];
            $db->update('artikel', $dataUpdate, (int)$id);
            setFlash('success', 'Artikel berhasil diperbarui.');
            redirect('artikel/index');
        } catch (Throwable $ex) {
            error_log($ex->getMessage());
            $errors[] = 'Gagal memperbarui artikel.';
        }
    }
}

$form = new Form(url('artikel/ubah', ['id' => $id]), 'Perbarui Artikel', url('artikel/index'));
$form->addHidden('csrf', csrfToken());
$form->addHidden('id', (string)$id);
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
    <h2>Ubah Artikel</h2>
    <?php foreach ($errors as $er): ?>
        <div class="alert alert-error"><?= e($er) ?></div>
    <?php endforeach; ?>
    <?php $form->displayForm(); ?>
</section>
