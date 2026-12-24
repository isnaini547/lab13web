<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Aplikasi Modular</title>
    <link rel="stylesheet" href="/lab10_php_oop/assets/css/style.css">
</head>
<body>

<header>
    <h1>Aplikasi Modular PHP</h1>
</header>

<?php if (isset($_SESSION['user'])): ?>
    <div class="layout">
        <?php include __DIR__ . "/sidebar.php"; ?>
        <main>
<?php else: ?>
    <main class="halaman-login">
<?php endif; ?>
