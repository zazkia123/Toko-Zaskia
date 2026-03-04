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

/* pastikan order milik user */
$order = mysqli_query($conn,"
    SELECT * FROM orders
    WHERE order_id='$order_id'
    AND id_pembeli='$id_pembeli'
");

if (!mysqli_fetch_assoc($order)) {
    die("Akses ditolak");
}

/* contoh: update kolom flag */
mysqli_query($conn,"
    UPDATE orders
    SET status='waiting'
    WHERE order_id='$order_id'
");

/* optional: notifikasi admin */

header("Location: invoice.php?order_id=$order_id");
exit;
?>