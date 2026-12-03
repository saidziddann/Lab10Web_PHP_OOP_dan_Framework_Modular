<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verifikasiCsrf()) {
    setFlash('error', 'Permintaan hapus tidak valid.');
    redirect('artikel/index');
}

$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
if (!$id) {
    setFlash('error', 'ID artikel tidak valid.');
    redirect('artikel/index');
}

$deleted = $db->delete('artikel', (int)$id);
setFlash(
    $deleted ? 'success' : 'error',
    $deleted ? 'Artikel berhasil dihapus.' : 'Artikel tidak ditemukan.'
);
redirect('artikel/index');
