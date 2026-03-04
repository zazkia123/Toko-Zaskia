<?php
session_start();
include 'koneksi.php';

/* contoh proteksi role admin */
if ($_SESSION['pembeli']['role'] !== 'admin') {
    die("Akses ditolak");
}

$data = mysqli_query($conn,"
    SELECT * FROM orders ORDER BY created_at DESC
");
?>

<h2>📊 Data Transaksi</h2>

<table border="1" cellpadding="10">
<tr>
    <th>ID</th>
    <th>Nama</th>
    <th>Total</th>
    <th>Status</th>
    <th>Aksi</th>
</tr>

<?php while($o=mysqli_fetch_assoc($data)): ?>
<tr>
    <td><?= $o['id']; ?></td>
    <td><?= $o['nama']; ?></td>
    <td>Rp <?= number_format($o['total'],0,',','.'); ?></td>
    <td><?= $o['status']; ?></td>
    <td>
        <?php if($o['status']=='pending'): ?>
            <a href="order_paid.php?id=<?= $o['id']; ?>">Tandai Paid</a>
        <?php else: ?>
            ✔
        <?php endif; ?>
    </td>
</tr>
<?php endwhile; ?>
</table>
