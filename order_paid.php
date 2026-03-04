<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['pembeli'])) {
    header("Location: login.php");
    exit;
}

$order_id = $_GET['order_id'] ?? null;
$id_pembeli = $_SESSION['pembeli']['id_pembeli'];

if (!$order_id) die("Order tidak valid");

/* Ambil order untuk memastikan milik user */
$order = mysqli_fetch_assoc(mysqli_query($conn,"
    SELECT * FROM orders
    WHERE order_id='$order_id'
    AND id_pembeli='$id_pembeli'
"));

if (!$order) die("Invoice tidak ditemukan");

/* Hanya update jika status pending */
if($order['status']=='pending'){
    mysqli_query($conn,"
        UPDATE orders
        SET status='waiting' /* STATUS menunggu konfirmasi admin */
        WHERE order_id='$order_id'
    ");

    /* Masukkan notifikasi untuk admin jika perlu */
    // contoh: admin notifikasi nanti
}

header("Location: invoice.php?order_id=$order_id&msg=menunggu");
exit;

?>