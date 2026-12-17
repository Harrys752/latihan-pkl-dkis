<?php 
// Class ialah cetakannya
class LaporanPKL {
    // Tiap cetakan memiliki propertinya masing-masing
    public $tanggal;
    public $materi;
    public $status; 

    // Constructor (Fungsi otomatis yang jalan saat objek pertama kali dibuat)
    public function __construct($tanggal, $materi, $status = "Proses") {
        $this->tanggal = $tanggal;
        $this->materi = $materi;
        $this->status = $status;
    }

    // Method (aksi dalam cetakannya)
    public function tampilkanRingkasan() {
        return "Tanggal: <b>$this->tanggal</b> | Materi: <b>$this->materi</b> | Status: <i>$this->status</i><br>";
    }
}

// Object (hasil cetakannya, menggunakan kata kunci new)
$laporan1 = new LaporanPKL("16 Des 2026", "Setup Notion & PHP Dasar", "Selesai");
$laporan2 = new LaporanPKL("17 Des 2026","OOP PHP Dasar");

echo "<h3>Rekap Objek Laporan PKL</h3>";
echo $laporan1->tampilkanRingkasan();
echo $laporan2->tampilkanRingkasan();

?>