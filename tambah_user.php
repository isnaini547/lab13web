<?php
require_once __DIR__ . '/class/Form.php';
require_once __DIR__ . '/class/Database.php';

$form = new Form("tambah_user.php", "Simpan");

$form->addField("nama", "Nama Lengkap", "text");
$form->addField("email", "Email", "text");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST["nama"] ?? "");
    $email = trim($_POST["email"] ?? "");

    if ($nama !== "" && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        try {
            $db = new Database();

            if ($db->insertUser($nama, $email)) {
                echo "<p>Data pengguna berhasil ditambahkan.</p>";
            }

            $db->close();
        } catch (RuntimeException $e) {
            echo "<p>Terjadi kesalahan: " .
                htmlspecialchars($e->getMessage()) . "</p>";
        }
    } else {
        echo "<p>Nama dan email harus diisi dengan benar.</p>";
    }
}

$form->displayForm();
?>