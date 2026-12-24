
const daftarArtikel = document.getElementById('daftarArtikel');
const pagination = document.getElementById('pagination');
const searchInput = document.getElementById('searchArtikel');

let halamanAktif = 1;
let kataKunci = '';
let timerPencarian;

async function muatArtikel(halaman = 1) {
    daftarArtikel.textContent = 'Memuat artikel...';

    try {
        const params = new URLSearchParams({
            page: halaman,
            limit: 5,
            search: kataKunci
        });

        const response = await fetch(
            `/lab10_php_oop/api/artikel-list.php?${params}`
        );

        const hasil = await response.json();

        if (!response.ok || hasil.status !== 'success') {
            throw new Error(hasil.message || 'Gagal mengambil artikel.');
        }

        halamanAktif = halaman;
        tampilkanArtikel(hasil.data);
        tampilkanPagination(hasil.pagination);

    } catch (error) {
        daftarArtikel.textContent = error.message;
        pagination.innerHTML = '';
    }
}

function tampilkanArtikel(data) {
    daftarArtikel.innerHTML = '';

    if (data.length === 0) {
        daftarArtikel.textContent = 'Artikel tidak ditemukan.';
        return;
    }

    data.forEach(artikel => {
        const item = document.createElement('div');
        const judul = document.createElement('h3');
        const isi = document.createElement('p');
        const tombolEdit = document.createElement('a');
        const tombolHapus = document.createElement('a');

        judul.textContent = artikel.judul;
        isi.textContent = artikel.isi;

        tombolEdit.textContent = 'Edit';
        tombolEdit.href = `/lab10_php_oop/artikel/ubah?id=${artikel.id}`;

        tombolHapus.textContent = 'Hapus';
        tombolHapus.href = `/lab10_php_oop/artikel/hapus?id=${artikel.id}`;
        tombolHapus.style.marginLeft = '12px';

        item.appendChild(judul);
        item.appendChild(isi);
        item.appendChild(tombolEdit);
        item.appendChild(tombolHapus);

        daftarArtikel.appendChild(item);
    });
}

function tampilkanPagination(info) {
    pagination.innerHTML = '';

    if (info.total_pages <= 1) return;

    for (let i = 1; i <= info.total_pages; i++) {
        const tombol = document.createElement('button');

        tombol.textContent = i;
        tombol.disabled = i === info.page;

        tombol.addEventListener('click', () => muatArtikel(i));

        pagination.appendChild(tombol);
    }
}

searchInput.addEventListener('input', () => {
    clearTimeout(timerPencarian);

    timerPencarian = setTimeout(() => {
        kataKunci = searchInput.value.trim();
        muatArtikel(1);
    }, 300);
});

muatArtikel();
