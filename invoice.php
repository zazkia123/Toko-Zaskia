<?php
session_start();
include 'koneksi.php';

/* =====================
   PERBAIKAN KONEKSI (ALIANSING)
===================== */
if (!isset($conn_lokal) && isset($conn)) {
    $conn_lokal = $conn;
}

/* =====================
   CEK LOGIN USER
===================== */
if (!isset($_SESSION['pembeli'])) {
    header("Location: login.php");
    exit;
}

/* =====================
   AMBIL ORDER_ID (GET / SESSION)
===================== */
$order_id = $_GET['order_id'] ?? $_SESSION['order_id'] ?? null;

if (!$order_id) {
    die("Order tidak valid");
}

// Gunakan mysqli_real_escape_string setelah memastikan $conn_lokal ada
$order_id   = mysqli_real_escape_string($conn_lokal, $order_id);
$id_pembeli = $_SESSION['pembeli']['id_pembeli'];

/* =====================
   AMBIL ORDER (PASTI MILIK USER)
===================== */
// Catatan: Pastikan nama kolom di tabel adalah 'order_id' atau 'id'
$order = mysqli_query($conn_lokal, "
    SELECT * FROM orders
    WHERE order_id='$order_id'
    AND id_pembeli='$id_pembeli'
");

$dataOrder = mysqli_fetch_assoc($order);

if (!$dataOrder) {
    die("Invoice tidak ditemukan atau Anda tidak punya akses ke invoice ini.");
}

/* =====================
   AMBIL ITEM ORDER
===================== */
// Join dengan dim_produk jika nama_produk tidak ada di tabel order_items
$items = mysqli_query($conn_lokal, "
    SELECT oi.*, p.nama_produk 
    FROM order_items oi
    LEFT JOIN dim_produk p ON oi.id_produk = p.id_produk
    WHERE oi.order_id='$order_id'
");

?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Invoice Pesanan - <?= $order_id; ?></title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
body{ font-family:'Segoe UI',sans-serif; background:#fdf2f8; padding:20px; color: #374151; }
.invoice{ max-width:720px; margin:auto; background:#fff; padding:28px; border-radius:18px; box-shadow:0 15px 40px rgba(0,0,0,.12); }
h2{ text-align:center; color:#ec4899; margin-bottom: 25px; }
.info { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 20px; }
.info p{ margin:4px 0; font-size:14px; }
.table{ width:100%; margin-top:20px; border-collapse:collapse; }
.table th,.table td{ border-bottom:1px dashed #e5e7eb; padding:12px 10px; text-align: left; }
.table th{ background:#fce7f3; color: #be185d; font-size: 13px; text-transform: uppercase; }
.total{ text-align:right; margin-top:20px; font-size:20px; font-weight:bold; color:#be185d; }
.status-box { margin-top: 20px; display: flex; justify-content: space-between; align-items: center; }
.status{ padding:8px 16px; border-radius:999px; font-size:12px; font-weight:bold; text-transform: uppercase; }
.btn-print { padding: 10px 20px; background: #ec4899; color: #fff; border: none; border-radius: 8px; cursor: pointer; font-weight: bold; }
.back-btn{ display:inline-block; margin-bottom:18px; padding:8px 16px; border-radius:999px; background:#fff; border:1px solid #ec4899; color:#ec4899; font-size:13px; font-weight:bold; text-decoration:none; transition: .3s; }
.back-btn:hover{ background:#ec4899; color:#fff; }

@media print{
    body{ background:#fff; padding: 0; }
    .invoice { box-shadow: none; border: 1px solid #eee; }
    .btn-print, .back-btn { display:none; }
}
</style>
</head>
<body>

<div class="invoice">
    <a href="riwayat.php" class="back-btn">← Kembali ke Riwayat</a>

    <h2>🧾 Invoice Pesanan</h2>

    <div class="info">
        <div>
            <p><b>Kepada:</b></p>
            <p><?= htmlspecialchars($dataOrder['nama']); ?></p>
            <p><?= htmlspecialchars($dataOrder['alamat']); ?></p>
        </div>
        <div style="text-align: right;">
            <p><b>No Order:</b> #<?= $dataOrder['order_id']; ?></p>
            <p><b>Tanggal:</b> <?= date('d M Y H:i', strtotime($dataOrder['created_at'])); ?></p>
            <p><b>Metode:</b> <?= strtoupper($dataOrder['metode']); ?></p>
        </div>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th>Produk</th>
                <th>Qty</th>
                <th>Harga</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = mysqli_fetch_assoc($items)): ?>
            <tr>
                <td><?= htmlspecialchars($row['nama_produk'] ?? 'Produk dihapus'); ?></td>
                <td><?= $row['qty']; ?></td>
                <td>Rp <?= number_format($row['harga'],0,',','.'); ?></td>
                <td>Rp <?= number_format($row['harga']*$row['qty'],0,',','.'); ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

    <div class="total">
        Total: Rp <?= number_format($dataOrder['total'],0,',','.'); ?>
    </div>

    <div class="status-box">
        <?php
        // Logika warna status tanpa menggunakan match (agar aman di PHP versi lama)
        $status = strtolower($dataOrder['status']);
        $bg = '#eee'; $color = '#333';
        if($status == 'pending') { $bg = '#fee2e2'; $color = '#991b1b'; }
        elseif($status == 'paid') { $bg = '#dcfce7'; $color = '#166534'; }
        elseif($status == 'shipped') { $bg = '#e0f2fe'; $color = '#075985'; }
        ?>
        <span class="status" style="background: <?= $bg; ?>; color: <?= $color; ?>;">
            Status: <?= strtoupper($status); ?>
        </span>

        <button onclick="window.print()" class="btn-print">🖨️ Cetak Invoice</button>
    </div>
</div>

</body>
</html>