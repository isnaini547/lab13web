<?php
require_once __DIR__ . '/../class/Database.php';

header('Content-Type: application/json; charset=utf-8');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

try {
    if (!isset($_SESSION['user'])) {
        http_response_code(401);
        echo json_encode([
            'status' => 'error',
            'message' => 'Silakan login terlebih dahulu.'
        ]);
        exit;
    }

    $db = new Database();

    $page = max(1, (int) ($_GET['page'] ?? 1));
    $limit = (int) ($_GET['limit'] ?? 5);
    $limit = min(20, max(1, $limit));
    $search = trim($_GET['search'] ?? '');

    $offset = ($page - 1) * $limit;

    $artikel = $db->getPaginatedArticles($limit, $offset, $search);
    $total = $db->countArticles($search);

    echo json_encode([
        'status' => 'success',
        'data' => $artikel,
        'pagination' => [
            'page' => $page,
            'limit' => $limit,
            'total' => $total,
            'total_pages' => (int) ceil($total / $limit)
        ]
    ]);

} catch (Throwable $e) {
    error_log($e->getMessage());
    http_response_code(500);

    echo json_encode([
        'status' => 'error',
        'message' => 'Terjadi kesalahan pada server.'
    ]);
}