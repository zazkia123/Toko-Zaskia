<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['pembeli'])) {
    echo json_encode(['status' => 'login']);
    exit;
}

$id = $_POST['id'] ?? null;

if (!$id) {
    echo json_encode(['status' => 'error']);
    exit;
}

// Cek stok
$q = mysqli_query($conn, "SELECT stok FROM dim_produk WHERE id_produk = '$id'");
$data = mysqli_fetch_assoc($q);

if (!$data || $data['stok'] <= 0) {
    echo json_encode(['status' => 'habis']);
    exit;
}

// Kurangi stok
mysqli_query($conn, "
    UPDATE dim_produk
    SET stok = stok - 1
    WHERE id_produk = '$id'
");

echo json_encode(['status' => 'ok']);
exit;