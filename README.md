# lab13web
# LAPORAN PRAKTIKUM 13
## Testing, Debugging, Performance Evaluation, dan Usability

**Nama:** Isnaini  
**Program Studi:** Teknik Informatika  
**Mata Kuliah:** Pemrograman Web  


---

## 1. Tujuan Praktikum

Praktikum 13 bertujuan untuk melakukan pengujian aplikasi web, memperbaiki kesalahan pada program, mengevaluasi performa aplikasi, serta mengembangkan fitur pagination dan pencarian artikel menggunakan AJAX.

## 2. Alat dan Bahan

1. XAMPP
2. Visual Studio Code
3. Google Chrome
4. PHP
5. MySQL / MariaDB
6. JavaScript
7. Fetch API
8. Lighthouse

## 3. Hasil Praktikum

### 3.1 Pengujian Halaman Login dan Dashboard

Pengujian dilakukan dengan membuka halaman login dan memasukkan akun yang telah terdaftar. Setelah berhasil login, pengguna diarahkan menuju halaman dashboard.

Pada aplikasi juga terdapat fitur logout untuk mengakhiri sesi pengguna.

### 3.2 Pengujian API Artikel

Pengujian API dilakukan melalui browser dengan membuka alamat:

`http://localhost/lab10_php_oop/api/artikel-list.php`

Hasil pengujian menunjukkan bahwa API berhasil mengambil data artikel dari database dan menampilkannya dalam format JSON.

Ketika pengguna belum login, API memberikan respons HTTP 401 untuk permintaan yang memerlukan autentikasi.

### 3.3 Implementasi Pagination

Pagination dibuat untuk membatasi jumlah artikel yang ditampilkan dalam satu halaman.

Pada praktikum ini digunakan batas 5 artikel dalam satu halaman.

Implementasi dilakukan dengan menambahkan fungsi:
- `getPaginatedArticles()` untuk mengambil data artikel berdasarkan batas dan posisi data.
- `countArticles()` untuk menghitung jumlah artikel.

Proses pengambilan data menggunakan LIMIT dan OFFSET pada database.

### 3.4 Implementasi Pencarian AJAX

Fitur pencarian dibuat menggunakan JavaScript dan Fetch API.

Pengguna dapat mencari artikel berdasarkan judul maupun isi artikel tanpa harus memuat ulang seluruh halaman.

Pencarian menggunakan jeda 300 milidetik sebelum permintaan dikirim.

Apabila artikel tidak ditemukan, aplikasi menampilkan pesan "Artikel tidak ditemukan."

### 3.5 Fitur Tambah Artikel

Fitur tambah artikel dibuat agar pengguna dapat memasukkan judul dan isi artikel melalui formulir.

Data yang dimasukkan kemudian disimpan ke database. Setelah berhasil disimpan, artikel dapat dilihat pada halaman daftar artikel.

### 3.6 Fitur Edit dan Hapus Artikel

Pada daftar artikel ditambahkan tombol Edit dan Hapus.

Tombol Edit mengarahkan pengguna ke halaman pengubahan artikel berdasarkan ID artikel.

Tombol Hapus mengarahkan pengguna ke halaman konfirmasi sebelum artikel dihapus.

Fitur-fitur tersebut telah ditambahkan pada aplikasi. Pengujian penyimpanan perubahan dan penghapusan belum seluruhnya dipastikan.

### 3.7 Pengujian Network

Pengujian Network dilakukan menggunakan Developer Tools pada Google Chrome.

Pengujian dilakukan pada halaman daftar artikel dan dashboard untuk melihat jumlah request, ukuran data yang ditransfer, serta waktu pemuatan halaman.

Hasil pengamatan yang diperoleh sebelumnya:

| Halaman | Transferred | Resources | Finish |
|---|---:|---:|---:|
| Daftar Artikel | 2,4 KB | 36,4 KB | 112 ms |
| Dashboard | 1,5 KB | 33,5 KB | 101 ms |

### 3.8 Pengujian Lighthouse

Pengujian Lighthouse dilakukan untuk mengetahui performa aplikasi web.

Hasil pengujian yang diperoleh menunjukkan nilai Performance sebesar 100.

## 4. Kendala dan Penyelesaian

Selama pengerjaan praktikum terdapat beberapa kendala.

1. Halaman daftar artikel sempat terus menampilkan tulisan "Memuat artikel...".
2. Setelah dilakukan pemeriksaan, ditemukan kesalahan posisi pemanggilan fungsi `muatArtikel()` pada file `artikel-list.js`.
3. Fungsi tersebut sebelumnya berada di dalam perulangan `forEach`, sehingga menyebabkan pemanggilan fungsi berulang.
4. Kesalahan diperbaiki dengan memindahkan pemanggilan `muatArtikel()` ke bagian paling bawah file JavaScript.
5. Setelah diperbaiki, daftar artikel berhasil ditampilkan kembali beserta tombol Edit dan Hapus.

## 5. Kesimpulan

Berdasarkan praktikum yang telah dilakukan, saya memahami cara menguji aplikasi web, mengambil data menggunakan API, menerapkan pagination, dan membuat fitur pencarian menggunakan AJAX.

Saya juga mempelajari penggunaan Developer Tools untuk memeriksa request dan melakukan debugging pada JavaScript.

Selain itu, pengujian Lighthouse memberikan hasil Performance sebesar 100. Praktikum ini membantu meningkatkan pemahaman mengenai proses pengembangan, pengujian, dan perbaikan aplikasi web.



## 6. dokumentasi hasil laporan


## bagian login
![login](ss3/1.png)


## dashboard
![dhsboard](ss3/2.png)


## daftar artikel
![artikel](ss3/3.png)


## perncarian artikel
![artikel](ss3/4.png)


## perncarian kosong
![kosong](ss3/5.png)


## tambah artikel
![tambah](ss3/6.png)


## ubah artikel
![ubah](ss3/7.png)


## hapus artikel
![hapus](ss3/8.png)


## API succes
![api](ss3/9.1.png)


## network API
![api](ss3/9.2.png)


## Lighthouse
![jjk](ss3/9.png)


## network dashboard
![jaiqi](ss3/9.3.png)
