
<?php
require_once __DIR__ . '/../../class/Auth.php';

$auth = new Auth();
$pesan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $user = $auth->login($email, $password);

    if ($user) {
        session_regenerate_id(true);

        $_SESSION['user'] = [
            'id' => $user['id'],
            'nama' => $user['nama'],
            'email' => $user['email'],
            'role' => $user['role']
        ];

        header('Location: /lab10_php_oop/dashboard/index');
        exit;
    } else {
        $pesan = "Email atau password salah!";
    }
}
?>

<div class="login-container">
    <div class="login-card">
        <h2>Login Pengguna</h2>
        <p>Silakan masuk ke akun Anda</p>

        <?php if ($pesan !== ''): ?>
            <p class="pesan-login">
                <?= htmlspecialchars($pesan) ?>
            </p>
        <?php endif; ?>

        <form method="POST" action="/lab10_php_oop/auth/login">
            <label>Email</label>
            <input type="email" name="email" placeholder="Masukkan email" required>

            <label>Password</label>
            <input type="password" name="password" placeholder="Masukkan password" required>

            <button type="submit">Login</button>
        </form>

        <p>Belum punya akun?
            <a href="/lab10_php_oop/auth/register">Registrasi di sini</a>
        </p>
    </div>
</div>