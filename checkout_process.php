<?php
session_start();
// 1. Hubungkan ke database
include 'koneksi.php'; 

error_reporting(E_ALL);
ini_set('display_errors', 1);

/** * PERBAIKAN FATAL ERROR:
 * Memastikan variabel koneksi lokal dan pusat terdefinisi.
 */
if (!isset($conn_lokal) && isset($conn)) {
    $conn_lokal = $conn;
}

// Pastikan $conn_pusat setidaknya bernilai null jika tidak ada di koneksi.php
if (!isset($conn_pusat)) {
    $conn_pusat = null; 
}

// 2. Proteksi akses: harus login dan keranjang tidak boleh kosong
if (!isset($_SESSION['pembeli'])) {
    die("Belum login. Silakan login terlebih dahulu.");
}

$cart = $_SESSION['cart'] ?? [];
if (empty($cart)) {
    die("Keranjang kosong. Silakan belanja terlebih dahulu.");
}

// 3. Ambil data dari form checkout
$nama       = mysqli_real_escape_string($conn_lokal, $_POST['nama']);
$alamat     = mysqli_real_escape_string($conn_lokal, $_POST['alamat']);
$metode     = mysqli_real_escape_string($conn_lokal, $_POST['metode']);
$id_pembeli = $_SESSION['pembeli']['id_pembeli'];

/* 1. HITUNG TOTAL BELANJA */
$total = 0;
foreach ($cart as $item) {
    $total += $item['price'] * $item['qty'];
}

/* 2. TENTUKAN STATUS PESANAN */
$status = ($metode === 'COD') ? 'pending' : 'paid';

/* 3. SIMPAN HEADER PESANAN KE DATABASE LOKAL (dw_ecommerce) */
$sqlOrder = "INSERT INTO orders (id_pembeli, nama, alamat, metode, total, status)
             VALUES ('$id_pembeli', '$nama', '$alamat', '$metode', '$total', '$status')";

if (!mysqli_query($conn_lokal, $sqlOrder)) {
    die("Gagal simpan order lokal: " . mysqli_error($conn_lokal));
}

// Ambil ID pesanan yang baru saja dibuat di lokal
$order_id_lokal = mysqli_insert_id($conn_lokal);

/* 4. LOOP KERANJANG: SIMPAN DETAIL LOKAL & KIRIM KE PUSAT */
foreach ($cart as $item) {
    // Sesuaikan kunci array dengan isi session cart Anda (id atau id_produk)
    $id_produk    = $item['id']; 
    $harga_satuan = $item['price'];
    $qty          = $item['qty'];
    $subtotal     = $harga_satuan * $qty;

    // A. Simpan ke Lokal (order_items)
    $sqlLokal = "INSERT INTO order_items (order_id, id_produk, harga, qty) 
                 VALUES ('$order_id_lokal', '$id_produk', '$harga_satuan', '$qty')";
    mysqli_query($conn_lokal, $sqlLokal);

    // B. Kirim ke Pusat (ecommerce_tiga_toko) jika koneksi tersedia
    if ($conn_pusat) {
        // id_toko = 1 (Toko Zaskia)
        $sqlPusat = "INSERT INTO transaksi (id_toko, id_produk, qty, harga, created_at) 
                     VALUES (1, '$id_produk', '$qty', '$subtotal', NOW())";
        
        $kirim = mysqli_query($conn_pusat, $sqlPusat);
        
        if (!$kirim) {
            error_log("Gagal kirim data ke Pusat: " . mysqli_error($conn_pusat));
        }
    }
}

/* 5. SELESAI */
$_SESSION['order_id'] = $order_id_lokal;
unset($_SESSION['cart']); // Kosongkan keranjang setelah sukses

// Alihkan ke halaman invoice
header("Location: invoice.php");
exit;
?>