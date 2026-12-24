
<?php
require_once __DIR__ . '/../class/Database.php';

header('Content-Type: application/json; charset=utf-8');

session_start();

try {
    $db = new Database();

    // Mengambil daftar artikel
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        $artikel = $db->getAllArticles();

        http_response_code(200);

        echo json_encode([
            'status' => 'success',
            'data' => $artikel
        ]);

    // Menambahkan artikel
    } elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {

        // Memeriksa login
        if (!isset($_SESSION['user'])) {
            http_response_code(401);

            echo json_encode([
                'status' => 'error',
                'message' => 'Silakan login terlebih dahulu.'
            ]);
            exit;
        }

        // Membaca JSON
        $input = json_decode(file_get_contents('php://input'), true);

        $judul = trim($input['judul'] ?? '');
        $isi = trim($input['isi'] ?? '');

        // Validasi
        if ($judul === '' || $isi === '') {
            http_response_code(400);

            echo json_encode([
                'status' => 'error',
                'message' => 'Judul dan isi wajib diisi.'
            ]);
            exit;
        }

        if ($db->insertArticle($judul, $isi)) {
            http_response_code(201);

            echo json_encode([
                'status' => 'success',
                'message' => 'Artikel berhasil ditambahkan.'
            ]);
        } else {
            http_response_code(500);

            echo json_encode([
                'status' => 'error',
                'message' => 'Gagal menambahkan artikel.'
            ]);
        }

    } else {
        http_response_code(405);

        echo json_encode([
            'status' => 'error',
            'message' => 'Method tidak diizinkan.'
        ]);
    }

} catch (Throwable $e) {
    error_log($e->getMessage());

    http_response_code(500);

    echo json_encode([
        'status' => 'error',
        'message' => 'Terjadi kesalahan pada server.'
    ]);
}


