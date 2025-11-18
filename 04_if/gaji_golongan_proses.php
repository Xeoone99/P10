<html>
<head>
    <title>Hasil Perhitungan Gaji Golongan</title>
</head>
<body>
    <h1>Hasil Perhitungan Upah Karyawan</h1>
<?php
// Ambil data dari form
$jamKerja = (int)$_POST['jam_kerja'];
$golongan = $_POST['golongan'];

// Konstanta Upah dan Jam
$upahLembur = 3000;
$jamNormalMaks = 48;
$upahPerJamReguler = 0;

switch ($golongan) {
    case 'A':
        $upahPerJamReguler = 4000;
        break;
    case 'B':
        $upahPerJamReguler = 5000;
        break;
    case 'C':
        $upahPerJamReguler = 6000;
        break;
    case 'D':
        $upahPerJamReguler = 7500;
        break;
    default:
        echo "<p>Golongan tidak valid.</p>";
        exit; // Menghentikan eksekusi jika golongan tidak ditemukan
}

$gajiTotal = 0;
$jamLembur = 0;

echo "<h2>Golongan Karyawan: ".$golongan."</h2>";
echo "<p>Upah Reguler per Jam: Rp. ".number_format($upahPerJamReguler, 0, ',', '.')."</p>";

if ($jamKerja <= $jamNormalMaks) {
    // TIDAK ADA LEMBUR
    $gajiTotal = $jamKerja * $upahPerJamReguler;
    
    echo "<p>Total jam kerja Anda adalah **".$jamKerja." jam** (Tidak ada lembur).</p>";
    
} else {
    // ADA LEMBUR
    $jamNormal = $jamNormalMaks;
    $jamLembur = $jamKerja - $jamNormalMaks;
    
    $gajiNormal = $jamNormal * $upahPerJamReguler;
    $gajiLembur = $jamLembur * $upahLembur;
    
    $gajiTotal = $gajiNormal + $gajiLembur;
    
    echo "<p>Total jam kerja Anda adalah **".$jamKerja." jam**.</p>";
    echo "<h3>Rincian Gaji:</h3>";
    echo "<ul>";
    echo "<li>**Jam Normal (".$jamNormal." jam @ Rp. ".number_format($upahPerJamReguler, 0, ',', '.')."):** Rp. ".number_format($gajiNormal, 0, ',', '.')."</li>";
    echo "<li>**Jam Lembur (".$jamLembur." jam @ Rp. ".number_format($upahLembur, 0, ',', '.')."):** Rp. ".number_format($gajiLembur, 0, ',', '.')."</li>";
    echo "</ul>";
}

echo "<h3>Jumlah total upah yang diterima adalah: **Rp. ".number_format($gajiTotal, 0, ',', '.').",-**</h3>";
?>
</body>
</html>