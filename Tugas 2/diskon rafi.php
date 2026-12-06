
<?php

// Fungsi untuk menghitung diskon
function hitungDiskon($totalBelanja) {

    $diskon = 0;

    if ($totalBelanja >= 100000) {
        $diskon = 0.10 * $totalBelanja;
    } elseif ($totalBelanja >= 50000) {
        $diskon = 0.05 * $totalBelanja;
    } else {
        $diskon = 0;
    }

    return $diskon;
}

// Contoh total belanja
$totalBelanja = 120000;

// Memanggil fungsi hitungDiskon()
$diskon = hitungDiskon($totalBelanja);

// Menghitung total pembayaran
$totalBayar = $totalBelanja - $diskon;

// Menampilkan hasil
echo "===== PROGRAM HITUNG DISKON =====\n";
echo "Total Belanja : Rp. " . number_format($totalBelanja, 0, ',', '.') . "\n";
echo "Diskon        : Rp. " . number_format($diskon, 0, ',', '.') . "\n";
echo "Total Bayar   : Rp. " . number_format($totalBayar, 0, ',', '.') . "\n";

?>
