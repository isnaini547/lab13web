<?php
$id = (int) ($_GET['id'] ?? 0);
$pesan = '';
$berhasil = false;
$artikel = null;

if ($id <= 0) {
    $pesan = 'ID artikel tidak valid.';
} else {
    try {
        $db = new Database();
        $artikel = $db->getArticleById($id);

        if (!$artikel) {
            $pesan = 'Artikel tidak ditemukan.';
        } elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if ($db->deleteArticle($id)) {
                $berhasil = true;
                $pesan = 'Artikel berhasil dihapus.';
            } else {
                $pesan = 'Gagal menghapus artikel.';
            }
        }
    } catch (Throwable $e) {
        error_log($e->getMessage());
        $pesan = 'Terjadi kesalahan saat menghapus artikel.';
    }
}
?>

<h2>Hapus Artikel</h2>

<p><?= htmlspecialchars($pesan) ?></p>

<?php if ($berhasil): ?>

    <a href="/lab10_php_oop/artikel/index">Kembali ke Daftar Artikel</a>

<?php elseif ($artikel): ?>

    <p>Apakah kamu yakin ingin menghapus artikel:
        <strong><?= htmlspecialchars($artikel['judul']) ?></strong>?
    </p>

    <form method="POST">
        <button type="submit">Ya, Hapus</button>
        <a href="/lab10_php_oop/artikel/index">Batal</a>
    </form>

<?php else: ?>

    <a href="/lab10_php_oop/artikel/index">Kembali ke Daftar Artikel</a>

<?php endif; ?>