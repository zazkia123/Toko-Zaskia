<?php
include 'koneksi.php';

// Ambil data dari tabel item lokal yang belum ada di pusat hari ini
// Kita filter berdasarkan ID order terbaru (ID 39 dan 40 dari gambar Anda)
$queryLokal = mysqli_query($conn_lokal, "SELECT * FROM order_items WHERE order_id IN (39, 40)");

echo "<h2>Proses Sinkronisasi Paksa ke Pusat...</h2>";

while ($row = mysqli_fetch_assoc($queryLokal)) {
    $id_p = $row['id_produk'];
    $qty  = $row['qty'];
    $hrg  = $row['harga'] * $qty; // Subtotal

    // Masukkan ke tabel transaksi pusat
    $sqlPusat = "INSERT INTO transaksi (id_toko, id_produk, qty, harga, created_at) 
                 VALUES (1, '$id_p', '$qty', '$hrg', '2026-02-04 23:00:00')";
    
    if (mysqli_query($conn_pusat, $sqlPusat)) {
        echo "✅ Produk $id_p berhasil dikirim ke Pusat.<br>";
    } else {
        echo "❌ Gagal: " . mysqli_error($conn_pusat) . "<br>";
    }
}
echo "<h3>Selesai. Cek Laporan Cabang sekarang.</h3>";
?>