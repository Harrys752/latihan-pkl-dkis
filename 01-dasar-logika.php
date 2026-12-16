<?php
// 1. Variabel & Tipe Data
$nama_siswa = "Ahmad Al Harits";
$instansi = "DKIS Kota Cirebon";
$kkm_kelulusan = 75;

// 2. Array Asosiatif
$daftar_tugas = [
    ["materi" => "Setup Dashboard Notion", "nilai" => 95],
    ["materi" => "PHP Dasar & Git", "nilai" => 85],
    ["materi" => "OOP PHP", "nilai" => 70],
    ["materi" => "CRUD MySQL", "nilai" => 80]
];

// 3. Fungsi
function cekStatusEvaluasi($nilai, $batas_kkm) {
    // 4. Percabangan
    if ($nilai >= 90) {
        return "Sangat Baik (Lulus)";
    } elseif ($nilai >= $batas_kkm) {
        return "Baik (Lulus)";
    } else {
        return "Perlu revisi (Di bawah KKM)";
    }
}

echo "<h2> Rekap Evaluasi Belajar PKL </h2>";
echo "Nama: <strong>$nama_siswa</strong> | Lokasi: <strong>$instansi</strong> <br><br>";

// 5. Perulangan
foreach ($daftar_tugas as $item) {
    $materi = $item["materi"];
    $nilai = $item["nilai"];
    $status = cekStatusEvaluasi($nilai, $kkm_kelulusan);
    echo "- Materi: <b>$materi</b> | Nilai: $nilai | Status: $status <br>";
}