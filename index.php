<?php
ob_start();
session_start();

require_once __DIR__ . '/helpers/functions.php';
require_once __DIR__ . '/class/Database.php';
require_once __DIR__ . '/class/Form.php';

// Inisialisasi objek Database global untuk seluruh modul
try {
    $db = new Database();
} catch (RuntimeException $e) {
    http_response_code(500);
    exit(e($e->getMessage()));
}

// Ambil path dari PATH_INFO atau query parameter route
$rawPath = $_SERVER['PATH_INFO'] ?? ($_GET['route'] ?? '/home');
$segments = array_values(array_filter(explode('/', trim($rawPath, '/'))));

if (count($segments) === 0) {
    $routeKey = 'home';
} elseif (count($segments) === 1) {
    $routeKey = $segments[0];
} else {
    $routeKey = $segments[0] . '/' . $segments[1];
}

// Whitelist rute aplikasi (mencegah Arbitrary File Inclusion)
$routes = [
    // Halaman Umum (Migrasi Lab9Web)
    'home'            => __DIR__ . '/module/page/home.php',
    'profil'          => __DIR__ . '/module/page/profil.php',
    'produk'          => __DIR__ . '/module/page/produk.php',
    'kontak'          => __DIR__ . '/module/page/kontak.php',

    // Modul Pengguna (Migrasi Lab9Web CRUD ke OOP)
    'user/index'      => __DIR__ . '/module/user/index.php',
    'user/tambah'     => __DIR__ . '/module/user/tambah.php',
    'user/ubah'       => __DIR__ . '/module/user/ubah.php',
    'user/hapus'      => __DIR__ . '/module/user/hapus.php',

    // Modul Artikel (Modul Praktikum 10)
    'artikel/index'   => __DIR__ . '/module/artikel/index.php',
    'artikel/tambah'  => __DIR__ . '/module/artikel/tambah.php',
    'artikel/ubah'    => __DIR__ . '/module/artikel/ubah.php',
    'artikel/hapus'   => __DIR__ . '/module/artikel/hapus.php',

    // Modul Kategori (Latihan Pengayaan D)
    'kategori/index'  => __DIR__ . '/module/kategori/index.php',
    'kategori/tambah' => __DIR__ . '/module/kategori/tambah.php',
    'kategori/ubah'   => __DIR__ . '/module/kategori/ubah.php',
    'kategori/hapus'  => __DIR__ . '/module/kategori/hapus.php',
];

if (array_key_exists($routeKey, $routes)) {
    $contentFile = $routes[$routeKey];
    $currentRoute = $routeKey;
} else {
    http_response_code(404);
    $contentFile = __DIR__ . '/module/page/404.php';
    $currentRoute = '404';
}

require __DIR__ . '/template/header.php';
require $contentFile;
require __DIR__ . '/template/footer.php';

$db->close();
ob_end_flush();
