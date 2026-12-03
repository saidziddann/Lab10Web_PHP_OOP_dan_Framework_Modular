<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verifikasiCsrf()) {
    setFlash('error', 'Permintaan hapus tidak valid.');
    redirect('kategori/index');
}

$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
if (!$id) {
    setFlash('error', 'ID kategori tidak valid.');
    redirect('kategori/index');
}

$deleted = $db->delete('kategori', (int)$id);
setFlash(
    $deleted ? 'success' : 'error',
    $deleted ? 'Kategori berhasil dihapus.' : 'Kategori tidak ditemukan.'
);
redirect('kategori/index');
