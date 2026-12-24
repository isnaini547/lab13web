<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Demo POST API</title>
</head>
<body>
    <h2>Tambah Artikel melalui API</h2>

    <form id="form-artikel">
        <label>Judul Artikel:</label><br>
        <input type="text" id="judul">

        <label>Isi Artikel:</label><br>
        <textarea id="isi" ></textarea><br><br>

        <button type="submit">Simpan Artikel</button>
    </form>

    <p id="hasil"></p>

    <script>
        document.getElementById('form-artikel').addEventListener('submit', function(event) {
            event.preventDefault();

            const judul = document.getElementById('judul').value;
            const isi = document.getElementById('isi').value;

            fetch('api/artikel.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ judul: judul, isi: isi })
            })
            .then(async response => {
                const data = await response.json();
                document.getElementById('hasil').textContent =
                    'Status HTTP: ' + response.status + ' - ' + data.message;
            })
            .catch(error => {
                document.getElementById('hasil').textContent =
                    'Gagal mengirim data ke API.';
            });
        });
    </script>
</body>
</html>