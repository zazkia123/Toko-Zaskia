<?php
session_start();

if (!isset($_SESSION['pembeli'])) {
    header("Location: login.php");
    exit;
}

$cart = $_SESSION['cart'] ?? [];
if (empty($cart)) {
    header("Location: index.php");
    exit;
}

$nama   = $_SESSION['pembeli']['nama'];
$alamat = $_SESSION['pembeli']['alamat'];


$total = 0;
foreach ($cart as $item) {
    $total += $item['price'] * $item['qty'];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Checkout Pembayaran</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- ================= CSS INTERNAL ================= -->
    <style>
        * {
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            margin: 0;
            background: #fdf2f8;
            color: #1f2937;
        }

        .container {
            max-width: 720px;
            margin: 40px auto;
            background: #fff;
            padding: 28px;
            border-radius: 18px;
            box-shadow: 0 15px 40px rgba(0,0,0,.12);
        }

        h2 {
            text-align: center;
            color: #ec4899;
            margin-bottom: 10px;
        }

        h4 {
            margin-top: 25px;
            margin-bottom: 10px;
        }

        .cart-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .cart-list li {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px dashed #e5e7eb;
            font-size: 14px;
        }

        .cart-list span {
            font-weight: 600;
        }

        .total-box {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 15px;
            padding: 12px 18px;
            background: #fce7f3;
            border-radius: 14px;
            font-size: 16px;
            font-weight: bold;
            color: #be185d;
        }

        label {
            display: block;
            margin-top: 16px;
            font-size: 14px;
            font-weight: 600;
        }

        input, textarea, select {
            width: 100%;
            margin-top: 6px;
            padding: 12px;
            border-radius: 12px;
            border: 1px solid #d1d5db;
            font-size: 14px;
            outline: none;
            transition: .25s;
        }

        input:focus, textarea:focus, select:focus {
            border-color: #ec4899;
            box-shadow: 0 0 0 3px rgba(236,72,153,.2);
        }

        textarea {
            resize: vertical;
            min-height: 80px;
        }

        .btn-primary {
            margin-top: 22px;
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 999px;
            background: linear-gradient(135deg,#ec4899,#f472b6);
            color: #fff;
            font-weight: bold;
            font-size: 15px;
            cursor: pointer;
            transition: .25s;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(236,72,153,.45);
        }

        .back-link {
            display: block;
            margin-top: 14px;
            text-align: center;
            text-decoration: none;
            font-size: 14px;
            color: #6b7280;
        }

        .back-link:hover {
            color: #ec4899;
        }

        @media (max-width: 600px) {
            .container {
                margin: 20px;
                padding: 22px;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <h2>💳 Checkout Pembayaran</h2>

    <h4>📦 Ringkasan Pesanan</h4>
    <ul class="cart-list">
        <?php foreach ($cart as $item): ?>
            <li>
                <span><?= $item['name']; ?> (<?= $item['qty']; ?>x)</span>
                <span>Rp <?= number_format($item['price'] * $item['qty'],0,',','.'); ?></span>
            </li>
        <?php endforeach; ?>
    </ul>

    <div class="total-box">
        <span>Total Bayar</span>
        <span>Rp <?= number_format($total,0,',','.'); ?></span>
    </div>

    <form action="checkout_process.php" method="POST">
        <label>Nama Lengkap</label>
        <input type="text" name="nama" value="<?= htmlspecialchars($nama); ?>" readonly>

        <label>Alamat Pengiriman</label>
        <textarea name="alamat"><?= htmlspecialchars($alamat); ?></textarea>

        <label>Metode Pembayaran</label>
        <select name="metode">
            <option value="Transfer Bank">Transfer Bank</option>
            <option value="E-Wallet">E-Wallet</option>
            <option value="COD">COD</option>
        </select>

        <button type="submit" class="btn-primary">
            Konfirmasi Pembayaran
        </button>
    </form>

    <a href="index.php" class="back-link">
        ← Kembali ke Keranjang
    </a>
</div>

</body>
</html>
