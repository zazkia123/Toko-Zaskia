<?php
session_start();

// 1. AKTIFKAN PELAPORAN ERROR (Opsional untuk debugging)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// 2. KONEKSI KE DATABASE
include 'koneksi.php';

/** * PERBAIKAN FATAL ERROR:
 * Jika di koneksi.php variabelnya bernama $conn, 
 * maka kita buat alias agar $conn_lokal juga bisa digunakan.
 */
if (!isset($conn_lokal) && isset($conn)) {
    $conn_lokal = $conn;
}

// 3. AMBIL PENGATURAN TOKO
$set = mysqli_query($conn_lokal, "SELECT * FROM pengaturan LIMIT 1");
if (!$set) {
    die("Gagal koneksi: " . mysqli_error($conn_lokal));
}
$pengaturan = mysqli_fetch_assoc($set);

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$isLogin = isset($_SESSION['pembeli']);

/* Ambil data produk */
$queryProduk = mysqli_query($conn_lokal, "
    SELECT * FROM dim_produk
    ORDER BY kategori, nama_produk ASC
");

/* Ambil data produk Terlaris */
$queryLaris = mysqli_query($conn_lokal, "
    SELECT * FROM dim_produk 
    WHERE rating >= 4.8 
    ORDER BY stok ASC LIMIT 4
");

/* Ambil data produk Rekomendasi */
$queryRekomendasi = mysqli_query($conn_lokal, "
    SELECT * FROM dim_produk 
    ORDER BY RAND() LIMIT 8
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pengaturan['nama_toko']; ?> - Beauty & Skincare</title>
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

    /* ===== HEADER & NAV ===== */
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

    .nav-links a:hover { color: var(--primary-pink); }

    .nav-icons {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    /* Search Box Modern */
    .search-box {
        display: flex;
        align-items: center;
        background: #f3f4f6;
        padding: 6px 12px;
        border-radius: 50px;
        width: 200px;
    }

    .search-box input {
        border: none;
        background: transparent;
        outline: none;
        padding-left: 8px;
        width: 100%;
        font-size: 14px;
    }

    /* Auth & Cart Area */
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

    .cart-icon {
        position: relative;
        font-size: 20px;
        text-decoration: none;
        color: var(--primary-pink);
        display: flex;
        align-items: center;
    }

    .cart-icon .badge {
        position: absolute;
        top: -8px;
        right: -10px;
        background: var(--primary-pink);
        color: #fff;
        font-size: 10px;
        padding: 2px 6px;
        border-radius: 10px;
    }

    /* Tetap gunakan style tombol & toast aslimu */
    .toast {
        position: fixed; bottom: 30px; right: 30px; background: #1f2937; color: #fff;
        padding: 14px 20px; border-radius: 10px; font-size: 14px; opacity: 0;
        transform: translateY(20px); transition: all .35s ease; z-index: 9999;
    }
    .toast.show { opacity: 1; transform: translateY(0); }
    .toast.success { background: #16a34a; }
    .toast.error { background: #dc2626; }

    .btn-add {
        display: inline-flex; align-items: center; justify-content: center;
        padding: 8px 18px; border-radius: 20px; font-size: 13px; font-weight: 600;
        text-decoration: none; background: linear-gradient(135deg, #ec4899, #f472b6);
        color: #fff; box-shadow: 0 4px 12px rgba(236,72,153,.35);
    }

    .fly-cart { position: fixed; width: 28px; height: 28px; z-index: 9999; pointer-events: none; transition: transform .8s ease-in-out, opacity .8s; }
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
                <li><a href="tentang.php">Tentang</a></li>
            </ul>

            <div class="nav-icons">
                <div class="search-box">
                    <i data-lucide="search" size="18"></i>
                    <input type="text" id="searchInput" placeholder="Cari produk..." onkeyup="searchProduct()">
                </div>

                <a href="#" class="cart-icon" onclick="openCart(); return false;">
                    <i data-lucide="shopping-cart"></i>
                    <span class="badge">0</span>
                </a>

                <a href="riwayat.php" title="Riwayat Pesanan" style="color: var(--dark-text); display: flex;">
                    <i data-lucide="history" size="20"></i>
                </a>

                <div class="auth-box">
                    <?php if (isset($_SESSION['pembeli'])): ?>
                        <span class="user-name" style="font-size: 13px; font-weight: 600;">
                            Hi, <?= explode(' ', $_SESSION['pembeli']['nama'])[0]; ?>
                        </span>
                        <a href="logout.php" class="btn-auth logout">Logout</a>
                    <?php else: ?>
                        <a href="login.php" class="btn-auth login">Login</a>
                    <?php endif; ?>
                </div>
            </div>
        </nav>
    </div>
</header>

<section class="hero">
    <div class="container">
        <div class="hero-content">
            <h1>Glow Up dengan Skincare Terbaik</h1>
            <p>Produk skincare pilihan berdasarkan data e-commerce Shopee.</p>
            <a href="#shop" class="btn-primary">Belanja Skincare</a>
        </div>
    </div>
</section>

<section class="container" id="kategori">
    <div class="section-title">
        <h2>Kategori Skincare</h2>
        <p class="subtitle">Pilih kategori sesuai kebutuhan kulitmu</p>
    </div>

    <div class="category-modern">
        <div class="cat-item" style="--bg:url('Bakcground Serum.jpeg')">
            <div class="cat-content"><h3>Serum</h3><span>Perawatan Intensif</span></div>
        </div>
        <div class="cat-item" style="--bg:url('bakcground clenser skintifik.jpg')">
            <div class="cat-content"><h3>Cleanser</h3><span>Pembersih Wajah</span></div>
        </div>
        <div class="cat-item" style="--bg:url('bakcground mask skintifik.jpg')">
            <div class="cat-content"><h3>Mask</h3><span>Nutrisi Kulit</span></div>
        </div>
        <div class="cat-item" style="--bg:url('bakcground sunscreen skintifik.jpeg')">
            <div class="cat-content"><h3>Sunscreen</h3><span>Perlindungan UV</span></div>
        </div>
        <div class="cat-item wide" style="--bg:url('bakcground makeup skintifik.jpeg')">
            <div class="cat-content"><h3>Makeup</h3><span>Tampil Percaya Diri</span></div>
        </div>
    </div>
</section>

<section class="container" id="shop" style="margin-top: 50px;">
    <div class="section-title">
        <h2>🔥 Produk Terlaris</h2>
        <p class="subtitle">Produk yang paling banyak dicari minggu ini</p>
    </div>
    <div class="products-grid">
        <?php while ($p = mysqli_fetch_assoc($queryLaris)) : ?>
            <div class="product-card" 
                data-id="<?= $p['id_produk']; ?>" 
                data-category="<?= strtolower($p['kategori']); ?>" 
                data-price="<?= $p['harga']; ?>" 
                data-stok="<?= $p['stok']; ?>">

                <img src="upload/img/<?= $p['gambar']; ?>" class="product-img">
                <div class="product-info">
                    <span class="product-cat" style="background: #fee2e2; color: #ef4444; padding: 2px 8px; border-radius: 10px; font-size: 10px; font-weight: 700;">BEST SELLER</span>
                    <h3 class="product-name"><?= $p['nama_produk']; ?></h3>
                    <p class="product-price">Rp <?= number_format($p['harga'], 0, ',', '.'); ?></p>
                    <p class="product-stock">Stok: <span class="stok-value"><?= $p['stok']; ?></span></p>
                    <p class="product-rating">⭐ <?= $p['rating']; ?></p>
                    <div class="product-footer">
                        <a href="detail.php?id=<?= $p['id_produk']; ?>" class="btn-outline">Detail</a>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</section>

<section class="container" id="rekomendasi" style="margin-top: 50px; margin-bottom: 50px;">
    <div class="section-title">
        <h2>✨ Rekomendasi Untukmu</h2>
        <p class="subtitle">Pilihan terbaik untuk kesehatan kulitmu</p>
    </div>

    <div class="products-grid">
        <?php while ($p = mysqli_fetch_assoc($queryRekomendasi)) : ?>
            <div class="product-card" 
                data-id="<?= $p['id_produk']; ?>" 
                data-category="<?= strtolower($p['kategori']); ?>" 
                data-price="<?= $p['harga']; ?>" 
                data-stok="<?= $p['stok']; ?>">

                <img src="upload/img/<?= $p['gambar']; ?>" class="product-img">
                <div class="product-info">
                    <span class="product-cat"><?= $p['kategori']; ?></span>
                    <h3 class="product-name"><?= $p['nama_produk']; ?></h3>
                    <p class="product-price">Rp <?= number_format($p['harga'], 0, ',', '.'); ?></p>
                    <p class="product-stock">Stok: <span class="stok-value"><?= $p['stok']; ?></span></p>
                    <p class="product-rating">⭐ <?= $p['rating']; ?></p>
                    <div class="product-footer">
                        <a href="detail.php?id=<?= $p['id_produk']; ?>" class="btn-outline">Detail</a>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</section>

<div id="cartModal" class="cart-modal">
    <div class="cart-content">
        <h2>🛒 Keranjang Belanja</h2>
        <ul id="cartItems"></ul>
        <p class="cart-total">Total: Rp <span id="cartTotal">0</span></p>
        <div class="cart-actions">
            <a href="checkout.php" class="btn-primary">Bayar Sekarang</a>
            <button onclick="closeCart()" class="btn-outline">Tutup</button>
        </div>
    </div>
</div>

<section class="container" id="tentang">
    <div class="section-title">
        <h2>Tentang Kami</h2>
    </div>

    <div class="about-box">
        <p>
            <strong>Zaskia Beauty & Skincare</strong> adalah website visualisasi data
            produk skincare yang dikembangkan sebagai bagian dari tugas UTS.
            Data produk diperoleh dari hasil pengolahan data e-commerce
            dan disajikan dalam bentuk katalog interaktif.
        </p>

        <p>
            Website ini menyediakan fitur kategori produk, keranjang belanja,
            simulasi pembayaran, dan cetak struk untuk memberikan gambaran
            proses transaksi e-commerce secara sederhana.
        </p>
    </div>
</section>


<footer>
    <div class="container">
        <div class="footer-content">

            <div class="footer-section">
                <h3>ZASKIA BEAUTY</h3>
                <p>Website visualisasi data produk skincare hasil web scraping Shopee.</p>
            </div>

            <div class="footer-section">
                <h3>Navigasi</h3>
                <ul class="footer-links">
                    <li><a href="#">Beranda</a></li>
                    <li><a href="#shop">Produk</a></li>
                    <li><a href="#">Tentang</a></li>
                </ul>
            </div>

            <div class="footer-section">
                <h3>Kontak</h3>
                <p>Email: zaskiajuvanda26@gmail.com</p>
                <p>Telepon: 083132960773</p>
                <p>Indonesia</p>
            </div>

        </div>

        <div class="footer-bottom">
            <p>&copy; 2026 Zaskia Beauty & Skincare</p>
        </div>
    </div>
</footer>

<div id="toast" class="toast"></div>
<script>
// 1. INISIALISASI DATA
let cart = {};
const IS_LOGIN = <?= $isLogin ? 'true' : 'false'; ?>;

// Pastikan SESSION_CART diubah menjadi format Object (Key: ID)
const SESSION_CART_RAW = <?= json_encode($_SESSION['cart'] ?? []); ?>;
if (Array.isArray(SESSION_CART_RAW)) {
    SESSION_CART_RAW.forEach(item => {
        cart[item.id] = item;
    });
} else {
    cart = SESSION_CART_RAW;
}

// Jalankan fungsi update tampilan pertama kali
updateCart();

// 2. FUNGSI UPDATE KERANJANG (Tampilan)
function updateCart(){
    const list = document.getElementById("cartItems");
    const totalEl = document.getElementById("cartTotal");
    const badge = document.querySelector(".badge");
    if(!list || !totalEl || !badge) return;

    list.innerHTML = "";
    let total = 0, count = 0;

    Object.values(cart).forEach(item => {
        total += item.price * item.qty;
        count += item.qty;

        list.innerHTML += `
            <li class="cart-item" style="display:flex; flex-direction:column; gap:5px; margin-bottom:15px; border-bottom:1px solid #eee; padding-bottom:10px; color: #1f2937;">
                <span style="font-weight:600; font-size:14px; text-align:left;">${item.name}</span>
                <div style="display:flex; align-items:center; gap:15px;">
                    <div class="qty-box" style="display:flex; align-items:center; gap:10px; background:#f3f4f6; padding:5px 10px; border-radius:20px;">
                        <button onclick="qtyMinus('${item.id}')" style="cursor:pointer; border:none; background:none; color:#ec4899; font-weight:bold; font-size:16px;">➖</button>
                        <span style="font-weight:600;">${item.qty}</span>
                        <button onclick="qtyPlus('${item.id}')" style="cursor:pointer; border:none; background:none; color:#ec4899; font-weight:bold; font-size:16px;">➕</button>
                    </div>
                    <button onclick="confirmRemove('${item.id}')" style="cursor:pointer; border:none; background:none; color:#ef4444; font-size:18px;">❌</button>
                    <span style="margin-left:auto; font-weight:600; color:#ec4899;">Rp ${(item.price * item.qty).toLocaleString("id-ID")}</span>
                </div>
            </li>`;
    });

    totalEl.innerText = total.toLocaleString("id-ID");
    badge.innerText = count;
    badge.style.display = count > 0 ? "inline-block" : "none";
}

// 3. FUNGSI LOGIKA (Tambah, Kurang, Hapus)
function qtyPlus(id) {
    if (cart[id]) {
        cart[id].qty++;
        updateCartSession();
    }
}

function qtyMinus(id) {
    if (cart[id] && cart[id].qty > 1) {
        cart[id].qty--;
        updateCartSession();
    } else {
        confirmRemove(id);
    }
}

function confirmRemove(id) {
    if (confirm("Hapus item ini dari keranjang?")) {
        delete cart[id];
        updateCartSession();
    }
}

// 4. SINKRONISASI KE SERVER (PHP Session)
function updateCartSession() {
    // Kirim data ke PHP agar keranjang tidak hilang saat refresh
    fetch("cart_update.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(Object.values(cart))
    })
    .then(res => res.json())
    .then(data => {
        updateCart(); // Refresh tampilan setelah server merespon
    })
    .catch(err => {
        console.error("Gagal update session:", err);
        updateCart(); // Tetap refresh tampilan lokal jika fetch gagal
    });
}

// 5. FUNGSI DETAIL PRODUK & UI
function addToCartDB(el) {
    const card = el.closest('.product-card');
    const id = card.dataset.id;
    const name = card.querySelector('.product-name').innerText;
    const price = parseInt(card.dataset.price);
    const stokSpan = card.querySelector('.stok-value');

    fetch("update_stok.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: "id=" + id
    })
    .then(res => res.json())
    .then(data => {
        if (data.status === "login") {
            showToast("⚠️ Silakan login","error");
            setTimeout(()=>location.href="login.php",1200);
            return;
        }
        if (data.status === "habis") {
            showToast("❌ Stok habis","error");
            return;
        }
        if (data.status === "ok") {
            stokSpan.innerText--;
            fetch("cart_add.php", {
                method: "POST",
                headers: { "Content-Type": "application/x-www-form-urlencoded" },
                body: `id=${id}&name=${encodeURIComponent(name)}&price=${price}`
            })
            .then(res => res.json())
            .then(sessionCart => {
                cart = {};
                sessionCart.forEach(item => { cart[item.id] = item; });
                updateCart();
                flyToCart(el);
                showToast("✅ Ditambahkan","success");
            });
        }
    });
}

function flyToCart(el){
    const cartIcon = document.querySelector(".cart-icon");
    if(!el || !cartIcon) return;
    const fly = el.cloneNode(true);
    const start = el.getBoundingClientRect();
    const end = cartIcon.getBoundingClientRect();
    fly.classList.add("fly-cart");
    fly.style.left = start.left + "px"; fly.style.top = start.top + "px";
    document.body.appendChild(fly);
    requestAnimationFrame(() => {
        fly.style.transform = `translate(${end.left - start.left}px, ${end.top - start.top}px) scale(.3)`;
        fly.style.opacity = "0";
    });
    setTimeout(() => fly.remove(), 800);
}

function showToast(text,type){
    const toast=document.getElementById("toast");
    if(!toast) return;
    toast.className="toast show "+type;
    toast.innerText=text;
    setTimeout(()=>toast.classList.remove("show"),2000);
}

function searchProduct(){
    const keyword=document.getElementById("searchInput").value.toLowerCase();
    document.querySelectorAll(".product-card").forEach(card=>{
        const name=card.querySelector(".product-name").innerText.toLowerCase();
        card.style.display=name.includes(keyword)?"block":"none";
    });
}

function openCart(){document.getElementById("cartModal").style.display="flex"}
function closeCart(){document.getElementById("cartModal").style.display="none"}

lucide.createIcons();
</script>