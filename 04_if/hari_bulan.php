<?php
// Mendapatkan angka bulan saat ini (1 sampai 12)
$angkaBln = date("n"); 

// Mendapatkan nama bulan saat ini
$namaBln = date("F"); // "F" akan mengembalikan nama bulan dalam Bahasa Inggris (misal: November)

// Mendapatkan tahun saat ini untuk pengecekan kabisat
$tahun = date("Y");

// Cek apakah tahun saat ini adalah tahun kabisat (untuk bulan Februari)
$isKabisat = (($tahun % 4 == 0) && ($tahun % 100 != 0)) || ($tahun % 400 == 0);
$hariFebruari = $isKabisat ? 29 : 28; // Menggunakan ternary operator untuk menentukan 29 atau 28 hari

$jumlahHari = 0;

// Memulai statement switch berdasarkan angka bulan
switch ($angkaBln) {
    // Bulan dengan 31 hari
    case 1: // Januari
    case 3: // Maret
    case 5: // Mei
    case 7: // Juli
    case 8: // Agustus
    case 10: // Oktober
    case 12: // Desember
        $jumlahHari = 31;
        break;

    // Bulan dengan 30 hari
    case 4: // April
    case 6: // Juni
    case 9: // September
    case 11: // November
        $jumlahHari = 30;
        break;

    // Bulan Februari (memerlukan pengecekan kabisat)
    case 2:
        $jumlahHari = $hariFebruari;
        break;
        
    default:
        $jumlahHari = "Data Bulan Tidak Valid";
}

// Menampilkan hasil
echo "<h1>Jumlah Hari dalam Bulan Saat Ini</h1>";
echo "<p>Bulan saat ini adalah **".$namaBln." ".$tahun."**.</p>";
echo "<h3>Jumlah hari dalam bulan ini adalah: **".$jumlahHari." hari**</h3>";
?>