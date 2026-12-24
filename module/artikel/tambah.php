<?php
$pesan = '';
$berhasil = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = trim($_POST['judul'] ?? '');
    $isi = trim($_POST['isi'] ?? '');

    if ($judul === '' || $isi === '') {
        $pesan = 'Judul dan isi artikel wajib diisi.';
    } else {
        try {
            $db = new Database();

            if ($db->insertArticle($judul, $isi)) {
                $berhasil = true;
                $pesan = 'Artikel berhasil ditambahkan!';
            } else {
                $pesan = 'Gagal menambahkan artikel.';
            }
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $pesan = 'Terjadi kesalahan saat menyimpan artikel.';
        }
    }
}
?>

<h2>Tambah Artikel</h2>

<p><?= htmlspecialchars($pesan) ?></p>

<?php if ($berhasil): ?>

    <a href="/lab10_php_oop/artikel/index">Lihat Daftar Artikel</a>

<?php else: ?>

    <form method="POST">
        <label for="judul">Judul Artikel</label><br>
        <input type="text" name="judul" id="judul" required>
        <br><br>

        <label for="isi">Isi Artikel</label><br>
        <textarea name="isi" id="isi" rows="8" required></textarea>
        <br><br>

        <button type="submit">Simpan Artikel</button>
    </form>

<?php endif; ?>