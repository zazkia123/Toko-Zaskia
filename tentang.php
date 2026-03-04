<?php
session_start();
include 'koneksi.php';

/* pengaturan */
$set = mysqli_query($conn,"SELECT * FROM pengaturan LIMIT 1");
$pengaturan = mysqli_fetch_assoc($set);

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$isLogin = isset($_SESSION['pembeli']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang - <?= $pengaturan['nama_toko'] ?? 'Zaskia Beauty'; ?></title>

    <link rel="stylesheet" href="style.css">
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
    :root {
        --primary-pink: #ec4899;
        --secondary-pink: #f472b6;
        --dark-text: #1f2937;
        --light-bg: #f9fafb;
    }

    body {
        font-family: 'Inter', sans-serif;
        background-color: var(--light-bg);
        margin: 0;
        color: var(--dark-text);
    }

    /* ===== HEADER MODERN (IDENTIK DENGAN INDEX) ===== */
    header {
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(10px);
        border-bottom: 1px solid #eee;
        padding: 12px 0;
        position: sticky;
        top: 0;
        z-index: 1000;
    }

    .container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px;
    }

    nav {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
    }

    .logo {
        display: flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
        color: var(--primary-pink);
    }

    .logo h2 {
        margin: 0;
        font-size: 1.4rem;
        font-weight: 700;
    }

    .nav-links {
        display: flex;
        list-style: none;
        gap: 20px;
        margin: 0;
        padding: 0;
    }

    .nav-links a {
        text-decoration: none;
        color: var(--dark-text);
        font-weight: 500;
        font-size: 15px;
        transition: color 0.3s;
    }

    .nav-links a.active { color: var(--primary-pink); border-bottom: 2px solid var(--primary-pink); }
    .nav-links a:hover { color: var(--primary-pink); }

    .nav-icons {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    /* Search Box */
    .search-box-container {
        display: flex;
        align-items: center;
        background: #f3f4f6;
        padding: 6px 12px;
        border-radius: 50px;
        width: 200px;
    }

    .search-box-container input {
        border: none;
        background: transparent;
        outline: none;
        padding-left: 8px;
        width: 100%;
        font-size: 14px;
    }

    /* Auth Box */
    .auth-box {
        display: flex;
        align-items: center;
        gap: 10px;
        border-left: 1px solid #ddd;
        padding-left: 15px;
    }

    .btn-auth {
        padding: 6px 14px;
        border-radius: 20px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
    }

    .login { background: var(--primary-pink); color: white; }
    .logout { background: #fee2e2; color: #ef4444; }

    /* ===== HERO TENTANG ===== */
    .hero-tentang {
        background: linear-gradient(135deg, #ec4899, #a855f7);
        padding: 80px 10%;
        text-align: center;
        color: #fff;
    }

    .hero-tentang h1 { font-size: 3rem; margin-bottom: 10px; }

    /* ===== CONTENT SECTION ===== */
    .tentang-section {
        padding: 60px 10%;
    }

    .tentang-title {
        text-align: center;
        font-size: 28px;
        color: var(--dark-text);
        margin-bottom: 30px;
        font-weight: 700;
    }

    .tentang-card {
        background: #fff;
        border-radius: 18px;
        padding: 35px;
        box-shadow: 0 10px 30px rgba(0,0,0,.05);
        margin-bottom: 40px;
        line-height: 1.6;
    }

    .vm {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 30px;
    }

    .vm h3 { color: var(--primary-pink); margin-top: 0; }

    /* Profil Card */
    .profil {
        display: flex;
        align-items: center;
        gap: 30px;
    }

    .avatar {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        background: var(--primary-pink);
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 40px;
        font-weight: bold;
        flex-shrink: 0;
    }

    footer {
        text-align: center;
        padding: 30px;
        background: #fff;
        border-top: 1px solid #eee;
        color: #666;
    }

    @media(max-width:768px){
        .vm { grid-template-columns: 1fr; }
        .profil { flex-direction: column; text-align: center; }
        .nav-links { display: none; } /* Mobile hide links */
    }
</style>
</head>

<body>

<header>
    <div class="container">
        <nav>
            <a href="index.php" class="logo">
                <i data-lucide="sparkles"></i>
                <h2><?= $pengaturan['nama_toko']; ?></h2>
            </a>

            <ul class="nav-links">
                <li><a href="index.php">Beranda</a></li>
                <li><a href="index.php#kategori">Kategori</a></li>
                <li><a href="produk.php">Produk</a></li>
                <li><a href="tentang.php" class="active">Tentang</a></li>
            </ul>

            <div class="nav-icons">
                <div class="search-box-container">
                    <i data-lucide="search" size="18"></i>
                    <input type="text" placeholder="Cari...">
                </div>

                <div class="auth-box">
                    <?php if($isLogin): ?>
                        <span class="user-name" style="font-size: 13px; font-weight: 600;">
                           Hi, <?= explode(' ', $_SESSION['pembeli']['nama'])[0]; ?>
                        </span>
                        <a href="logout.php" class="btn-auth logout">Logout</a>
                    <?php else: ?>
                        <a href="login.php" class="btn-auth login">Login</a>
                    <?php endif; ?>
                </div>

                <a href="riwayat.php" title="Riwayat Pesanan" style="color: var(--dark-text); display:flex;">
                    <i data-lucide="history" size="20"></i>
                </a>
            </div>
        </nav>
    </div>
</header>

<section class="hero-tentang">
    <div class="container">
        <h1>Tentang Kami</h1>
        <p>Visualisasi Data Produk Skincare & E-Commerce</p>
    </div>
</section>

<section class="tentang-section container">

    <h2 class="tentang-title">Zaskia Beauty & Skincare</h2>
    <div class="tentang-card">
        <p>
            <strong>Zaskia Beauty & Skincare</strong> adalah platform e-commerce modern yang 
            fokus pada penyediaan produk skincare dan kosmetik pilihan. Kami mengintegrasikan 
            data dari e-commerce terkemuka untuk memastikan produk yang kami tawarkan adalah 
            yang terbaik di kelasnya.
        </p>
        <p>
            Setiap produk telah melalui kurasi ketat agar aman digunakan dan memberikan 
            hasil nyata bagi kesehatan kulit pelanggan kami.
        </p>
    </div>

    <h2 class="tentang-title">Visi & Misi</h2>
    <div class="tentang-card vm">
        <div>
            <h3>🎯 Visi</h3>
            <p>
                Menjadi destinasi utama perawatan kulit yang menggabungkan teknologi data 
                dengan kecantikan untuk memberikan solusi kulit yang akurat.
            </p>
        </div>
        <div>
            <h3>🚀 Misi</h3>
            <ul>
                <li>Menyediakan produk skincare yang original dan teruji.</li>
                <li>Memudahkan pelanggan memilih produk melalui visualisasi data.</li>
                <li>Memberikan edukasi mengenai kandungan skincare yang tepat.</li>
            </ul>
        </div>
    </div>

    <h2 class="tentang-title">Profil Pengembang</h2>
    <div class="tentang-card profil">
        <div class="avatar">Z</div>
        <div>
            <p style="margin: 5px 0;"><strong>Nama</strong> : Zaskia Juvanda</p>
            <p style="margin: 5px 0;"><strong>NIM</strong> : 2301100045</p>
            <p style="margin: 5px 0;"><strong>Mata Kuliah</strong> : Data Warehouse</p>
            <p style="margin: 5px 0;"><strong>Kampus</strong> : Universitas PGRI Sumatera Barat</p>
        </div>
    </div>

</section>

<footer>
    <div class="container">
        <p><?= $pengaturan['footer'] ?? '© 2026 Zaskia Beauty & Skincare'; ?></p>
    </div>
</footer>

<script>
    // Inisialisasi Ikon Lucide
    lucide.createIcons();
</script>

</body>
</html>