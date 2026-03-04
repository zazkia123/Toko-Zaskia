<?php
session_start();

// 1. AKTIFKAN PELAPORAN ERROR
error_reporting(E_ALL);
ini_set('display_errors', 1);

// 2. KONEKSI KE DATABASE
include 'koneksi.php'; 

if (!isset($conn_lokal) && isset($conn)) {
    $conn_lokal = $conn;
}

if (!isset($_SESSION['pembeli'])) {
    header("Location: login.php");
    exit;
}

$id_pembeli = $_SESSION['pembeli']['id_pembeli'];

// 3. AMBIL DATA PESANAN
// Kita pastikan mengambil kolom 'id' atau 'order_id' dengan benar
$sqlOrders = "SELECT * FROM orders WHERE id_pembeli='$id_pembeli' ORDER BY created_at DESC";
$query = mysqli_query($conn_lokal, $sqlOrders);

if (!$query) {
    die("Gagal mengambil data: " . mysqli_error($conn_lokal));
}

// Array status bahasa Indonesia
$statusIndo = [
    'pending'   => 'Menunggu',
    'paid'      => 'Dibayar',
    'approved'  => 'Diproses',
    'shipped'   => 'Dikirim',
    'completed' => 'Selesai',
    'cancel'    => 'Dibatalkan'
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Pesanan - Toko Zaskia</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body { margin:0; background:#fdf2f8; font-family:'Segoe UI',sans-serif; color:#1f2937; }
        .container { max-width:800px; margin:40px auto; padding:0 20px; }
        h2 { text-align:center; color:#ec4899; margin-bottom:25px; display: flex; align-items: center; justify-content: center; gap: 10px; }
        .card { background:#fff; border-radius:16px; padding:20px; margin-bottom:16px; box-shadow:0 10px 30px rgba(0,0,0,.05); border: 1px solid #fce7f3; }
        .row { display:flex; justify-content:space-between; flex-wrap:wrap; gap:10px; }
        .info p { margin:4px 0; font-size:14px; }
        .total { font-size:16px; font-weight:bold; color:#be185d; }
        
        .status { display:inline-block; padding:6px 14px; border-radius:999px; font-size:11px; font-weight:bold; text-transform: uppercase; }
        .status.pending { background:#fee2e2; color:#991b1b; }
        .status.paid { background:#dcfce7; color:#166534; }
        .status.shipped { background:#dbeafe; color:#1e40af; } /* Biru untuk dikirim */
        .status.completed { background:#d1fae5; color:#065f46; }

        .btn-group { display: flex; gap: 10px; margin-top: 15px; flex-wrap: wrap; }
        .btn { display:inline-block; padding:10px 18px; border-radius:12px; font-size:13px; font-weight:bold; text-decoration:none; transition:.3s; border:none; cursor:pointer; }
        .btn-outline { background:#fff; color:#ec4899; border:1px solid #ec4899; }
        .btn-success { background:#10b981; color:#fff; }
        .btn:hover { transform:translateY(-2px); box-shadow:0 5px 15px rgba(0,0,0,.1); }

        .resi-box { margin-top: 15px; padding: 12px; background: #fff5f8; border: 1px dashed #ec4899; border-radius: 12px; display: flex; justify-content: space-between; align-items: center; }
        .back-btn { display:inline-block; margin-bottom:20px; padding:10px 18px; border-radius:999px; background:#fff; border:1px solid #ec4899; color:#ec4899; font-size:13px; font-weight:bold; text-decoration:none; }
    </style>
</head>
<body>

<div class="container">
    <a href="index.php" class="back-btn">← Beranda</a>
    <h2>📦 Riwayat Pesanan</h2>

    <?php if(mysqli_num_rows($query) == 0): ?>
        <div style="background:#fff; padding:30px; text-align:center; border-radius:16px; color:#6b7280;">
            <p>Belum ada riwayat pesanan.</p>
        </div>
    <?php endif; ?>

    <?php while($row = mysqli_fetch_assoc($query)): 
        $current_id = $row['id'] ?? $row['order_id'];
        $status_db = strtolower($row['status'] ?? 'pending');
    ?>
        <div class="card">
            <div class="row">
                <div class="info">
                    <p><b>Tanggal</b></p>
                    <p style="color:#6b7280;"><?= date('d M Y, H:i', strtotime($row['created_at'])); ?></p>
                </div>
                <div class="info">
                    <p><b>Total</b></p>
                    <p class="total">Rp <?= number_format($row['total'], 0, ',', '.'); ?></p>
                </div>
                <div class="info">
                    <p><b>Status</b></p>
                    <span class="status <?= $status_db; ?>">
                        <?= $statusIndo[$status_db] ?? $row['status']; ?>
                    </span>
                </div>
            </div>

            <?php if (!empty($row['resi'])): ?>
                <div class="resi-box">
                    <div>
                        <small style="color:#ec4899; font-weight:bold; font-size:10px; display:block;">RESI PENGIRIMAN</small>
                        <strong style="font-family:monospace;"><?= $row['resi']; ?></strong>
                    </div>
                    <a href="https://cekresi.com/?noresi=<?= $row['resi']; ?>" target="_blank" style="font-size:11px; color:#ec4899; font-weight:bold; text-decoration:none;">Lacak Paket →</a>
                </div>
            <?php endif; ?>

            <div class="btn-group">
                <a href="invoice.php?order_id=<?= $current_id; ?>" class="btn btn-outline">
                    🧾 Lihat Invoice
                </a>

                <?php if($status_db == 'shipped'): ?>
                    <a href="konfirmasi_selesai.php?id=<?= $current_id; ?>" 
                       class="btn btn-success" 
                       onclick="return confirm('Konfirmasi bahwa pesanan telah diterima?')">
                        ✅ Pesanan Diterima
                    </a>
                <?php endif; ?>

                <?php if($status_db == 'completed'): ?>
                    <span style="align-self:center; font-size:12px; color:#10b981; font-weight:bold; margin-left: 5px;">✨ Selesai</span>
                <?php endif; ?>
            </div>
        </div>
    <?php endwhile; ?>
</div>

</body>
</html>