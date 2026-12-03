<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verifikasiCsrf()) {
    setFlash('error', 'Permintaan hapus tidak valid.');
    redirect('user/index');
}

$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
if (!$id) {
    setFlash('error', 'ID pengguna tidak valid.');
    redirect('user/index');
}

$deleted = $db->deleteUser((int)$id);
setFlash(
    $deleted ? 'success' : 'error',
    $deleted ? 'Pengguna berhasil dihapus.' : 'Pengguna tidak ditemukan.'
);
redirect('user/index');
