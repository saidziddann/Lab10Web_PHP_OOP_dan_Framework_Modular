<?php
class Mahasiswa
{
    private string $nim;
    private string $nama;
    private string $programStudi;

    public function __construct(string $nim, string $nama, string $programStudi)
    {
        $this->nim          = $nim;
        $this->nama         = $nama;
        $this->programStudi = $programStudi;
    }

    public function ubahProgramStudi(string $prodiBaru): void
    {
        $this->programStudi = $prodiBaru;
    }

    public function tampilkanData(): void
    {
        echo "NIM: " . htmlspecialchars($this->nim, ENT_QUOTES, 'UTF-8') . "<br>";
        echo "Nama: " . htmlspecialchars($this->nama, ENT_QUOTES, 'UTF-8') . "<br>";
        echo "Program Studi: " . htmlspecialchars($this->programStudi, ENT_QUOTES, 'UTF-8') . "<hr>";
    }
}

$mhs1 = new Mahasiswa("312310001", "Andi Pratama", "Teknik Informatika");
$mhs2 = new Mahasiswa("312310002", "Siti Nurhaliza", "Sistem Informasi");
$mhs3 = new Mahasiswa("312310003", "Budi Santoso", "Teknik Industri");

echo "<h2>Data Awal Mahasiswa</h2>";
$mhs1->tampilkanData();
$mhs2->tampilkanData();
$mhs3->tampilkanData();

// Membuktikan independensi object
$mhs2->ubahProgramStudi("Teknik Informatika");

echo "<h2>Data Mahasiswa Setelah Perubahan pada Mahasiswa 2</h2>";
$mhs1->tampilkanData();
$mhs2->tampilkanData();
$mhs3->tampilkanData();
