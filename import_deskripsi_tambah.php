<?php
include 'koneksi.php';

// fungsi auto generate deskripsi
function generateDeskripsi($nama, $kategori, $harga) {
    return "Produk {$nama} merupakan produk kategori {$kategori} yang dibuat dengan kualitas terbaik untuk memenuhi kebutuhan Anda. 
Produk ini cocok digunakan sehari-hari dan memiliki harga yang terjangkau yaitu Rp " . number_format($harga, 0, ',', '.') . ". 
Pilihan tepat untuk Anda yang mengutamakan kualitas dan kenyamanan.";
}

$query = mysqli_query($conn, "
    SELECT id_produk, nama_produk, kategori, harga 
    FROM dim_produk
    WHERE deskripsi IS NULL OR deskripsi = ''
");

$total = 0;

while ($row = mysqli_fetch_assoc($query)) {

    $deskripsi = generateDeskripsi(
        $row['nama_produk'],
        $row['kategori'],
        $row['harga']
    );

    mysqli_query($conn, "
        UPDATE dim_produk 
        SET deskripsi = '".mysqli_real_escape_string($conn, $deskripsi)."'
        WHERE id_produk = '{$row['id_produk']}'
    ");

    $total++;
}

echo "✅ $total deskripsi produk berhasil DIGENERATE otomatis";

mysqli_close($conn);
?>