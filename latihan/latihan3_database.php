<?php
require_once __DIR__ . '/../class/Database.php';

echo "<h2>Latihan 3 - Pengujian Class Database</h2>";
try {
    $db = new Database();
    echo "<p style='color:green;'>Koneksi database berhasil!</p>";

    $users = $db->getAllUsers();
    echo "<h3>Daftar Users di Database:</h3><ul>";
    foreach ($users as $u) {
        echo "<li>" . htmlspecialchars($u['nama'], ENT_QUOTES, 'UTF-8') . " (" . htmlspecialchars($u['email'], ENT_QUOTES, 'UTF-8') . ")</li>";
    }
    echo "</ul>";
} catch (Throwable $e) {
    echo "<p style='color:red;'>Error: " . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . "</p>";
}
