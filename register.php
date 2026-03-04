<?php
include 'koneksi.php';

if (isset($_POST['daftar'])) {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $alamat = $_POST['alamat'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    mysqli_query($conn, "
        INSERT INTO pembeli (nama, email,alamat, password)
        VALUES ('$nama', '$email','$alamat', '$password')
    ");

    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Register | Zaskia Beauty</title>

<style>
body{
    margin:0;
    min-height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
    background:linear-gradient(135deg,#fde2ea,#fff1f2);
    font-family:'Segoe UI',sans-serif;
}

.auth-box{
    background:#fff;
    width:100%;
    max-width:400px;
    padding:35px 30px;
    border-radius:18px;
    box-shadow:0 15px 40px rgba(0,0,0,.12);
}

.auth-box h2{
    text-align:center;
    color:#ec4899;
    margin-bottom:20px;
}

label{
    font-size:13px;
    font-weight:600;
    color:#444;
}

input{
    width:100%;
    padding:12px 14px;
    border-radius:12px;
    border:1px solid #ddd;
    margin:6px 0 15px;
    outline:none;
}

input:focus{
    border-color:#ec4899;
}

button{
    width:100%;
    padding:13px;
    border:none;
    border-radius:30px;
    background:#ec4899;
    color:white;
    font-weight:bold;
    cursor:pointer;
    transition:.3s;
}

button:hover{
    background:#db2777;
    transform:translateY(-2px);
}

.auth-link{
    text-align:center;
    margin-top:18px;
    font-size:14px;
}

.auth-link a{
    color:#ec4899;
    font-weight:600;
    text-decoration:none;
}
</style>
</head>

<body>

<div class="auth-box">
    <h2>✨ Daftar Akun</h2>

    <form method="POST">
        <label>Nama</label>
        <input type="text" name="nama" required>

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Alamat</label>
        <input type="text" name="alamat" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit" name="daftar">Daftar</button>
    </form>

    <div class="auth-link">
        Sudah punya akun? <a href="login.php">Login</a>
    </div>
</div>

</body>
</html>
