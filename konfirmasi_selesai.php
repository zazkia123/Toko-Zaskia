<?php
session_start();
include 'koneksi.php';

// Sinkronisasi variabel koneksi
if (!isset($conn_lokal) && isset($conn)) {
    $conn_lokal = $conn;
}

if (!isset($_SESSION['pembeli'])) {
    header("Location: login.php");
    exit;
}

// 1. Ambil ID dari URL dan bersihkan untuk keamanan
$id_order = isset($_GET['id']) ? mysqli_real_escape_string($conn_lokal, $_GET['id']) : '';
$id_pembeli = $_SESSION['pembeli']['id_pembeli'];

if (empty($id_order)) {
    echo "<script>alert('ID Pesanan tidak ditemukan.'); window.location='riwayat.php';</script>";
    exit;
}

// 2. QUERY PERBAIKAN: Menggunakan 'order_id' sesuai struktur tabelmu
// Kita update status menjadi 'completed' hanya jika pesanan milik pembeli tsb dan sudah 'shipped'
$queryUpdate = "UPDATE orders 
                SET status = 'completed' 
                WHERE order_id = '$id_order' 
                AND id_pembeli = '$id_pembeli' 
                AND status = 'shipped'";

$update = mysqli_query($conn_lokal, $queryUpdate);

// 3. CEK HASIL
if (mysqli_affected_rows($conn_lokal) > 0) {
    // Jika berhasil update
    echo "<script>alert('Terima kasih! Pesanan telah selesai.'); window.location='riwayat.php';</script>";
} else {
    // Jika tidak ada baris yang berubah (ID salah atau status memang belum 'shipped')
    echo "<script>alert('Gagal konfirmasi. Pastikan pesanan sudah dikirim oleh admin.'); window.location='riwayat.php';</script>";
}
?>