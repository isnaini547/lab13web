
<?php

require_once __DIR__ . '/../../class/Auth.php';

$auth = new Auth();
$pesan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if ($nama === '' || $email === '' || $password === '') {
        $pesan = "Semua kolom wajib diisi!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $pesan = "Format email tidak valid!";
    } else {
        try {
            if ($auth->register($nama, $email, $password)) {
                $pesan = "Registrasi berhasil! Silakan login.";
            } else {
                $pesan = "Registrasi gagal!";
            }
        } catch (mysqli_sql_exception $e) {
            $pesan = "Email sudah terdaftar atau registrasi gagal.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Registrasi Akun</title>
</head>
<body>

    <h2>Registrasi Akun</h2>

    <p><?= htmlspecialchars($pesan) ?></p>

    <form method="POST">
        <label>Nama:</label><br>
        <input type="text" name="nama" required><br><br>

        <label>Email:</label><br>
        <input type="email" name="email" required><br><br>

        <label>Password:</label><br>
        <input type="password" name="password" required><br><br>

        <button type="submit">Daftar</button>
    </form>

    <p>Sudah punya akun? 
        <a href="login.php">Login di sini</a>
    </p>

</body>
</html>
