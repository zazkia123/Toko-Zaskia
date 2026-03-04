<?php
session_start();

// Cek kalau ada query konfirmasi
if(isset($_GET['confirm']) && $_GET['confirm'] == 'yes') {
    // User yakin, destroy session
    session_destroy();
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Logout</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
body {
    font-family: 'Segoe UI', sans-serif;
    background:#fdf2f8;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}
.box {
    background:#fff;
    padding:30px;
    border-radius:18px;
    box-shadow:0 15px 40px rgba(0,0,0,.1);
    text-align:center;
}
button {
    margin:10px;
    padding:12px 22px;
    border:none;
    border-radius:999px;
    font-weight:bold;
    cursor:pointer;
    transition:.25s;
}
.yes { background:#16a34a; color:#fff; }
.yes:hover { opacity:.85; }
.no { background:#ef4444; color:#fff; }
.no:hover { opacity:.85; }
</style>
</head>
<body>
<div class="box">
    <h2>⚠️ Yakin Anda mau keluar?</h2>
    <p>Pilih salah satu opsi di bawah.</p>
    <a href="logout.php?confirm=yes"><button class="yes">Ya, Logout</button></a>
    <a href="index.php"><button class="no">Batal</button></a>
</div>
</body>
</html>
