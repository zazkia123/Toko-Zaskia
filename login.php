<?php
session_start();
include 'koneksi.php';

$error = '';

if (isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $query = mysqli_query($conn, "
        SELECT * FROM pembeli
        WHERE email = '$email'
        LIMIT 1
    ");

    $user = mysqli_fetch_assoc($query);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['pembeli'] = [
            'id_pembeli' => $user['id_pembeli'],
            'nama'       => $user['nama'],
            'email'      => $user['email'],
            'alamat'     => $user['alamat'] // 🔥 PENTING
        ];

        header("Location: index.php");
        exit;
    } else {
        $error = "Email atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Login | Zaskia Beauty</title>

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
    max-width:380px;
    padding:35px 30px;
    border-radius:18px;
    box-shadow:0 15px 40px rgba(0,0,0,.12);
}

.auth-box h2{
    text-align:center;
    color:#ec4899;
    margin-bottom:5px;
}

.auth-box p{
    text-align:center;
    font-size:14px;
    color:#777;
    margin-bottom:25px;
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

.error{
    background:#fde2e2;
    color:#b91c1c;
    padding:10px;
    border-radius:10px;
    font-size:13px;
    margin-bottom:15px;
    text-align:center;
}
</style>
</head>

<body>

<div class="auth-box">
    <h2>👋 Selamat Datang</h2>
    <p>Login untuk melanjutkan belanja skincare</p>

    <?php if($error): ?>
        <div class="error"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST">
        <label>Email</label>
        <input type="email" name="email" placeholder="email@gmail.com" required>

        <label>Password</label>
        <input type="password" name="password" placeholder="••••••••" required>

        <button type="submit" name="login">Login</button>
    </form>

    <div class="auth-link">
        Belum punya akun? <a href="register.php">Daftar Sekarang</a>
    </div>
</div>

</body>
</html>
