<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['pembeli'])) {
    header("Location: login.php");
    exit;
}

$id_pembeli = $_SESSION['pembeli']['id_pembeli'];

$notif = mysqli_query($conn,"
    SELECT * FROM notifications
    WHERE id_pembeli='$id_pembeli'
    ORDER BY created_at DESC
");

/* tandai terbaca */
mysqli_query($conn,"
    UPDATE notifications SET is_read=1
    WHERE id_pembeli='$id_pembeli'
");
?>
<!DOCTYPE html>
<html>
<head>
<title>Notifikasi</title>
<style>
body{
    font-family:'Segoe UI',sans-serif;
    background:#fdf2f8;
    padding:30px;
}
.card{
    max-width:700px;
    margin:auto;
    background:#fff;
    padding:24px;
    border-radius:18px;
    box-shadow:0 15px 40px rgba(0,0,0,.1);
}
.item{
    padding:14px;
    border-bottom:1px dashed #eee;
}
.time{
    font-size:12px;
    color:#6b7280;
}
</style>
</head>
<body>

<div class="card">
    <a href="riwayat.php">🔙 Kembali</a>
<h2>🔔 Notifikasi</h2>

<?php if(mysqli_num_rows($notif)==0): ?>
    <p>Tidak ada notifikasi</p>
<?php endif; ?>

<?php while($n=mysqli_fetch_assoc($notif)): ?>
    <div class="item">
        <b><?= $n['pesan']; ?></b>
        <div class="time"><?= $n['created_at']; ?></div>
    </div>
<?php endwhile; ?>

</div>

</body>
</html>
