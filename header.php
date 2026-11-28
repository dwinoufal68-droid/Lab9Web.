<?php
$currentPage = $_GET['page'] ?? 'dashboard';
$flashMessage = getFlash();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lab 9 - PHP Modular</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="app-shell">
    <header class="topbar">
        <div>
            <p class="eyebrow">PRAKTIKUM PEMROGRAMAN WEB</p>
            <h1>Lab 9Web <span>PHP Modular</span></h1>
        </div>
        <div class="topbar-mark">PHP</div>
    </header>
    <nav class="navigation">
        <a class="<?= $currentPage === 'dashboard' ? 'active' : '' ?>" href="index.php">Dashboard</a>
        <a class="<?= $currentPage === 'profil' ? 'active' : '' ?>" href="index.php?page=profil">Profil</a>
        <a class="<?= $currentPage === 'kontak' ? 'active' : '' ?>" href="index.php?page=kontak">Kontak</a>
        <a class="<?= str_starts_with((string)$currentPage, 'user/') ? 'active' : '' ?>" href="index.php?page=user/list">Data Pengguna</a>
    </nav>
    <main class="main-content">
        <?php if ($flashMessage): ?>
            <div class="alert <?= e($flashMessage['type']) ?>"><?= e($flashMessage['message']) ?></div>
        <?php endif; ?>
