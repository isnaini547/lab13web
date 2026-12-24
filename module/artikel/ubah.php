<?php
$id = (int) ($_GET['id'] ?? 0);
$db = new Database();
$artikel = $db->getArticleById($id);

$pesan = '';
$berhasil = false;

if (!$artikel) {
    echo '<p>Artikel tidak ditemukan.</p>';
    return;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = trim($_POST['judul'] ?? '');
    $isi = trim($_POST['isi'] ?? '');

    if ($judul === '' || $isi === '') {
        $pesan = 'Judul dan isi artikel wajib diisi.';
    } elseif ($db->updateArticle($id, $judul, $isi)) {
        $berhasil = true;
        $pesan = 'Artikel berhasil diperbarui!';
    } else {
        $pesan = 'Gagal memperbarui artikel.';
    }

    if ($berhasil) {
        $artikel = $db->getArticleById($id);
    }
}
?>

<h2>Ubah Artikel</h2>

<p><?= htmlspecialchars($pesan) ?></p>

<?php if ($berhasil): ?>
    <a href="/lab10_php_oop/artikel/index">Kembali ke Daftar Artikel</a>
<?php else: ?>
    <form method="POST">
        <label for="judul">Judul Artikel</label><br>
        <input type="text" name="judul" id="judul"
               value="<?= htmlspecialchars($artikel['judul']) ?>" required>
        <br><br>

        <label for="isi">Isi Artikel</label><br>
        <textarea name="isi" id="isi" rows="8" required><?= htmlspecialchars($artikel['isi']) ?></textarea>
        <br><br>

        <button type="submit">Simpan Perubahan</button>
        <a href="/lab10_php_oop/artikel/index">Batal</a>
    </form>
<?php endif; ?>