<?php
$hasil_pesan = "";

// Validasi tombol submit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Menangkap input dari user
    $nama_materi = htmlspecialchars($_POST["materi"]);
    $nilai_1 = (int) $_POST["nilai_kuis"];
    $nilai_2 = (int) $_POST["nilai_praktik"];

    //Menyimpan nilai
    $kumpulan_nilai = [$nilai_1, $nilai_2];
    $jumlah_komponen = count($kumpulan_nilai);
    $rata_rata = array_sum($kumpulan_nilai) / $jumlah_komponen;

    $status = ($rata_rata >= 75) ? "LULUS" : "REVISI";
    $hasil_pesan = "Materi: <b>$nama_materi</b>  |  Rata-rata: <b>$rata_rata</b> ($status)";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Latihan Form PHP - PKL</title>
</head>
<body>
    <h3>Input Evaluasi Materi PKL</h3>
    <form action="" method="post">
        <label>Nama Materi:</label><br>
        <input type="text" name="materi" required placeholder="Contoh: PHP Form"><br><br>

        <label>Nilai Kuis (0-100):</label><br>
        <input type="number" name="nilai_kuis" min="0" max="100" required><br><br>

        <label>Nilai Praktik (0-100):</label><br>
        <input type="number" name="nilai_praktik" min="0" max="100" required><br><br>

        <button type="submit">Hitung Evaluasi</button>
    </form>

    <hr>
    <!-- Menampilkan hasil jika form sudah di-submit -->
     <div>
        <?php echo $hasil_pesan; ?>
     </div>
</body>
</html>