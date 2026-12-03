<?php
require_once __DIR__ . '/../class/Form.php';

$submitted = false;
$data = [
    'nama'          => '',
    'email'         => '',
    'tgl_lahir'     => '',
    'jenis_kelamin' => 'L',
    'agama'         => 'Islam',
    'hobi'          => ['Coding'],
    'alamat'        => 'Jl. Raya Cikarang No. 10, Bekasi'
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $submitted = true;
    $data['nama']          = trim((string)($_POST['nama'] ?? ''));
    $data['email']         = trim((string)($_POST['email'] ?? ''));
    $data['tgl_lahir']     = trim((string)($_POST['tgl_lahir'] ?? ''));
    $data['jenis_kelamin'] = trim((string)($_POST['jenis_kelamin'] ?? ''));
    $data['agama']         = trim((string)($_POST['agama'] ?? ''));
    $data['hobi']          = isset($_POST['hobi']) && is_array($_POST['hobi']) ? $_POST['hobi'] : [];
    $data['alamat']        = trim((string)($_POST['alamat'] ?? ''));
}

$form = new Form("", "Kirim Data Mahasiswa");
$form->addField("nama", "Nama Lengkap", "text", [], $data['nama'], true);
$form->addField("email", "Email", "email", [], $data['email'], true);
$form->addField("pass", "Password", "password", [], "", true);
$form->addField("tgl_lahir", "Tanggal Lahir", "date", [], $data['tgl_lahir'], true);
$form->addField("jenis_kelamin", "Jenis Kelamin", "radio", [
    "L" => "Laki-laki",
    "P" => "Perempuan"
], $data['jenis_kelamin'], true);
$form->addField("agama", "Agama", "select", [
    "Islam"   => "Islam",
    "Kristen" => "Kristen",
    "Katolik" => "Katolik",
    "Hindu"   => "Hindu",
    "Budha"   => "Budha"
], $data['agama'], true);
$form->addField("hobi", "Hobi", "checkbox", [
    "Membaca"   => "Membaca",
    "Coding"    => "Coding",
    "Traveling" => "Traveling",
    "Olahraga"  => "Olahraga"
], $data['hobi']);
$form->addField("alamat", "Alamat Lengkap", "textarea", [], $data['alamat'], true);

function esc($val): string {
    return htmlspecialchars((string)$val, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Latihan 2 - Pengembangan Form Dinamis</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 24px; background: #f4f6f8; }
        .box { max-width: 720px; margin: auto; background: #fff; padding: 20px; border-radius: 6px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 8px; border-bottom: 1px solid #e0e0e0; text-align: left; }
        .req { color: red; }
        .result { background: #e8f5e9; padding: 15px; border-radius: 6px; margin-bottom: 20px; }
    </style>
</head>
<body>
<div class="box">
    <h2>Latihan 2 - Form Input Mahasiswa (OOP)</h2>
    <?php if ($submitted): ?>
        <div class="result">
            <h3>Data POST Diterima:</h3>
            <ul>
                <li><strong>Nama:</strong> <?= esc($data['nama']) ?></li>
                <li><strong>Email:</strong> <?= esc($data['email']) ?></li>
                <li><strong>Tanggal Lahir:</strong> <?= esc($data['tgl_lahir']) ?></li>
                <li><strong>Jenis Kelamin:</strong> <?= esc($data['jenis_kelamin']) ?></li>
                <li><strong>Agama:</strong> <?= esc($data['agama']) ?></li>
                <li><strong>Hobi:</strong> <?= esc(implode(', ', $data['hobi']) ?: '-') ?></li>
                <li><strong>Alamat:</strong> <?= nl2br(esc($data['alamat'])) ?></li>
            </ul>
        </div>
    <?php endif; ?>

    <?php $form->displayForm(); ?>
</div>
</body>
</html>
