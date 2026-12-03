<?php
require_once __DIR__ . "/../config.php";
require_once __DIR__ . "/../functions.php";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= $judulHalaman ?> — <?= NAMA_SITUS ?></title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; background: #f4f4f4; }
        header { background: #2c3e50; color: white; padding: 15px 20px; }
        nav a { color: white; margin-right: 15px; text-decoration: none; }
        nav a.aktif { font-weight: bold; text-decoration: underline; }
        main { padding: 20px; }
    </style>
</head>
<body>
    <header>
        <h1><?= NAMA_SITUS ?></h1>
        <nav>
            <a href="<?= URL_DASAR ?>index.php" class="<?= ($judulHalaman === 'Beranda') ? 'aktif' : '' ?>">Beranda</a>
            <a href="<?= URL_DASAR ?>profil.php" class="<?= ($judulHalaman === 'Profil') ? 'aktif' : '' ?>">Profil</a>
            <a href="<?= URL_DASAR ?>kontak.php" class="<?= ($judulHalaman === 'Kontak') ? 'aktif' : '' ?>">Kontak</a>
            <a href="<?= URL_DASAR ?>produk.php" class="<?= ($judulHalaman === 'Daftar Produk') ? 'aktif' : '' ?>">Produk</a>
        </nav>
    </header>
    <main>
