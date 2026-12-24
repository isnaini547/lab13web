
<?php
class Mahasiswa
{
    private $nim;
    private $nama;
    private $programStudi;

    public function __construct($nim, $nama, $programStudi)
    {
        $this->nim = $nim;
        $this->nama = $nama;
        $this->programStudi = $programStudi;
    }

    public function tampilkanData()
    {
        echo "NIM: " . $this->nim . "<br>";
        echo "Nama: " . $this->nama . "<br>";
        echo "Program Studi: " . $this->programStudi . "<br><br>";
    }

    public function ubahProgramStudi($programStudiBaru)
    {
        $this->programStudi = $programStudiBaru;
    }
}

$mahasiswa1 = new Mahasiswa("001", "Andi", "Teknik Informatika");
$mahasiswa2 = new Mahasiswa("002", "Budi", "Sistem Informasi");
$mahasiswa3 = new Mahasiswa("003", "Citra", "Manajemen");

echo "<h3>Data Mahasiswa</h3>";

$mahasiswa1->tampilkanData();
$mahasiswa2->tampilkanData();
$mahasiswa3->tampilkanData();

$mahasiswa1->ubahProgramStudi("Sistem Informasi");

echo "<h3>Setelah Mengubah Program Studi</h3>";
$mahasiswa1->tampilkanData();
?>
