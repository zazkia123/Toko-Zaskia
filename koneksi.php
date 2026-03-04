<?php
$host = "10.90.250.38"; // IP Pusat
$user = "root"; 
$pass = "password_kamu"; 
$db   = "dw_ecommerce"; // Pastikan nama DB lokal Toko 3 benar
$port = "3306"; // Samakan dengan port yang dipakai Toko 2

$koneksi = mysqli_connect($host, $user, $pass, $db, $port);
$conn = $koneksi; // Alias agar script lama tidak error

if (!$koneksi) {
    die("❌ Toko 3 Gagal Terhubung ke Pusat: " . mysqli_connect_error());
} else {
    echo "";
}
?>