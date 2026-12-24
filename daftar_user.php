<?php
require_once __DIR__ . '/class/Database.php';

try {
    $db = new Database();
    $users = $db->getAllUsers();

    echo "<h2>Daftar Pengguna</h2>";

    echo "<table border='1' cellpadding='10'>";
    echo "<tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Email</th>
          </tr>";

    foreach ($users as $user) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($user['id']) . "</td>";
        echo "<td>" . htmlspecialchars($user['nama']) . "</td>";
        echo "<td>" . htmlspecialchars($user['email']) . "</td>";
        echo "</tr>";
    }

    echo "</table>";

    $db->close();

} catch (RuntimeException $e) {
    echo $e->getMessage();
}
?>