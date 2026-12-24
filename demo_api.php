
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Demo API Artikel</title>
</head>
<body>

    <h2>Daftar Artikel</h2>
    <div id="daftar-artikel">Memuat data...</div>

    <script>
        fetch('api/artikel.php')
            .then(response => response.json())
            .then(hasil => {
                const daftar = document.getElementById('daftar-artikel');

                if (hasil.status === 'success') {
                    daftar.innerHTML = '';

                    hasil.data.forEach(artikel => {
                        daftar.innerHTML += `
                            <div>
                                <h3>${artikel.judul}</h3>
                                <p>${artikel.isi}</p>
                                <small>${artikel.created_at}</small>
                                <hr>
                            </div>
                        `;
                    });
                }
            })
            .catch(error => {
                document.getElementById('daftar-artikel').innerHTML =
                    'Gagal mengambil data artikel.';
            });
    </script>

</body>
</html>
