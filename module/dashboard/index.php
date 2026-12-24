
<?php



if (!isset($_SESSION['user'])) {
    header('Location: ../auth/login.php');
    exit;
}

$user = $_SESSION['user'];

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
</head>
<body>

    <h1>Dashboard Pengguna</h1>

    <h3>Selamat datang, <?= htmlspecialchars($user['nama']) ?>!</h3>

    <p>Email: <?= htmlspecialchars($user['email']) ?></p>

    <p>Role: <?= htmlspecialchars($user['role']) ?></p>

    <a href="/lab10_php_oop/auth/logout">Logout</a>

</body>
</html>
