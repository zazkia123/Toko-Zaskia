<?php
include 'koneksi.php';

$id   = $_POST['id'];
$qty  = (int) $_POST['qty'];
$type = $_POST['type']; // plus / minus

if ($type === "plus") {
    mysqli_query($conn, "
        UPDATE dim_produk 
        SET stok = stok + $qty 
        WHERE id_produk = '$id'
    ");
}

if ($type === "minus") {
    mysqli_query($conn, "
        UPDATE dim_produk 
        SET stok = stok - $qty 
        WHERE id_produk = '$id'
    ");
}

echo json_encode(["status"=>"ok"]);
exit;