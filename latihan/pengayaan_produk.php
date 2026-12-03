<?php
class Produk
{
    private string $kode;
    private string $nama;
    private float $harga;
    private int $stok;

    public function __construct(string $kode, string $nama, float $harga, int $stok)
    {
        $this->kode  = $kode;
        $this->nama  = $nama;
        $this->harga = max(0, $harga);
        $this->stok  = max(0, $stok);
    }

    public function ubahHarga(float $hargaBaru): void
    {
        if ($hargaBaru >= 0) {
            $this->harga = $hargaBaru;
        }
    }

    public function tambahStok(int $jumlah): void
    {
        if ($jumlah > 0) {
            $this->stok += $jumlah;
        }
    }

    public function tampilkanInfo(): void
    {
        echo "Kode: " . htmlspecialchars($this->kode, ENT_QUOTES, 'UTF-8') . "<br>";
        echo "Nama Produk: " . htmlspecialchars($this->nama, ENT_QUOTES, 'UTF-8') . "<br>";
        echo "Harga: Rp " . number_format($this->harga, 0, ',', '.') . "<br>";
        echo "Stok: " . $this->stok . " unit<hr>";
    }
}

$p1 = new Produk("PRD-01", "Laptop Asus ROG", 15000000, 5);
$p2 = new Produk("PRD-02", "Mouse Logitech", 250000, 20);

$p1->tampilkanInfo();
$p1->ubahHarga(14500000);
$p1->tambahStok(3);

echo "<h3>Setelah Update Harga & Stok Produk 1:</h3>";
$p1->tampilkanInfo();
$p2->tampilkanInfo();
