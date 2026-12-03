<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lab10Web - PHP OOP & Framework Modular</title>
    <link rel="stylesheet" href="<?= baseUrl('assets/css/style.css') ?>">
</head>
<body>
<div class="container">
    <header>
        <h1>Aplikasi PHP OOP &amp; Framework Modular</h1>
        <p>Integrasi Praktikum 9 (Lab9Web) dengan Class Library (Form &amp; Database), Template &amp; Routing</p>
    </header>
    <div class="layout">
        <?php include __DIR__ . '/sidebar.php'; ?>
        <main>
            <?= tampilkanFlash() ?>
