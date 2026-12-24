
<?php
require_once __DIR__ . '/class/Database.php';

if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];

    if ($id > 0) {
        try {
            $db = new Database();

            if ($db->deleteUser($id)) {
                echo "Data pengguna berhasil dihapus.";
            } else {
                echo "Data pengguna gagal dihapus.";
            }

            $db->close();

        } catch (RuntimeException $e) {
            echo htmlspecialchars($e->getMessage());
        }
    } else {
        echo "ID tidak valid.";
    }
} else {
    echo "ID pengguna tidak ditemukan.";
}

echo '<br><a href="daftar_user.php">Kembali ke Daftar Pengguna</a>';
?>
