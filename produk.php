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

/* TANGKAP PARAMETER URUTAN */
$urutan = $_GET['urutan'] ?? 'default';
$sql = "SELECT * FROM dim_produk";

if ($urutan == 'low') {
    $sql .= " ORDER BY harga ASC";
} elseif ($urutan == 'high') {
    $sql .= " ORDER BY harga DESC";
} else {
    $sql .= " ORDER BY kategori, nama_produk ASC"; // Default aslimu
}

$queryProduk = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pengaturan['nama_toko']; ?> - Katalog Produk</title>
    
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
        scroll-behavior: smooth;
    }

    /* ===== HEADER MODERN (SAMA DENGAN INDEX) ===== */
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
    .search-box-container {
        display: flex;
        align-items: center;
        background: #f3f4f6;
        padding: 6px 12px;
        border-radius: 50px;
        width: 220px;
    }

    .search-box-container input {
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
        text-decoration: none;
        color: var(--primary-pink);
        display: flex;
        align-items: center;
        cursor: pointer;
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
        font-weight: bold;
    }

    /* Toast Notification Style */
    .toast {
        position: fixed; bottom: 30px; right: 30px; background: #1f2937; color: #fff;
        padding: 14px 20px; border-radius: 10px; font-size: 14px; opacity: 0;
        transform: translateY(20px); transition: all .35s ease; z-index: 9999;
    }
    .toast.show { opacity: 1; transform: translateY(0); }
    .toast.success { background: #16a34a; }
    .toast.error { background: #dc2626; }
    .toast.warning { background: #f59e0b; }

    /* Button Tambah Modern */
    .btn-add {
        display: inline-flex; align-items: center; justify-content: center;
        padding: 8px 18px; border-radius: 20px; font-size: 13px; font-weight: 600;
        text-decoration: none; background: linear-gradient(135deg, #ec4899, #f472b6);
        color: #fff; box-shadow: 0 4px 12px rgba(236,72,153,.35); transition: all .25s ease;
    }
    .btn-add:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(236,72,153,.45); }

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
                <div class="search-box-container">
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

<section class="hero" style="min-height: 250px; display: flex; align-items: center; background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url('Bakcground Serum.jpeg'); background-size: cover; background-position: center; color: white; text-align: center;">
    <div class="container">
        <h1>Katalog Lengkap Skincare</h1>
        <p>Temukan produk terbaik untuk kesehatan kulitmu.</p>
    </div>
</section>

<section class="container" id="shop" style="padding: 50px 0;">
    <div class="section-title" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
        <h2 style="margin: 0;">Semua Produk</h2>
        <div class="filter-bar" style="display: flex; gap: 10px;">
            <select id="categoryFilter" onchange="filterProducts()" style="padding: 8px; border-radius: 8px; border: 1px solid #ddd;">
                <option value="all">Semua Kategori</option>
                <option value="serum">Serum</option>
                <option value="cleanser">Cleanser</option>
                <option value="mask">Mask</option>
                <option value="sunscreen">Sunscreen</option>
                <option value="makeup">Makeup</option>
            </select>
          <select id="priceFilter" onchange="sortProducts()" style="padding: 8px; border-radius: 8px; border: 1px solid #ddd;">
            <option value="default" <?= ($urutan == 'default') ? 'selected' : '' ?>>Urutkan Harga</option>
            <option value="low" <?= ($urutan == 'low') ? 'selected' : '' ?>>Termurah</option>
            <option value="high" <?= ($urutan == 'high') ? 'selected' : '' ?>>Termahal</option>
        </select>
        </div>
    </div>

    <div class="products-grid">
        <?php while ($p = mysqli_fetch_assoc($queryProduk)) : ?>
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
                        <a href="#" class="btn-add" onclick="addToCartDB(this); return false;">
                            <span>Tambah</span>
                        </a>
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

<div id="toast" class="toast"></div>

<script>
let cart = {};
const SESSION_CART = <?= json_encode($_SESSION['cart'] ?? new stdClass()); ?>;
cart = SESSION_CART || {};
updateCart();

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

function updateCart(){
    const list = document.getElementById("cartItems");
    const totalEl = document.getElementById("cartTotal");
    const badge = document.querySelector(".badge");
    list.innerHTML = "";
    let total = 0, count = 0;
    Object.values(cart).forEach(item => {
        total += item.price * item.qty;
        count += item.qty;
        list.innerHTML += `<li class="cart-item"><span>${item.name}</span><button class="del-btn" onclick="confirmRemove('${item.id}')">❌</button></li>`;
    });
    totalEl.innerText = total.toLocaleString("id-ID");
    badge.innerText = count;
    badge.style.display = count > 0 ? "inline-block" : "none";
}

function flyToCart(el){
    const cartIcon = document.querySelector(".cart-icon");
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

function filterProducts(){
    const cat=document.getElementById("categoryFilter").value;
    document.querySelectorAll(".product-card").forEach(card=>{
        card.style.display=(cat==="all"||card.dataset.category===cat)?"block":"none";
    });
}
function sortProducts() {
    const value = document.getElementById("priceFilter").value;
    // Reload halaman sambil membawa info urutan
    window.location.href = "produk.php?urutan=" + value + "#shop";
}

function openCart(){document.getElementById("cartModal").style.display="flex"}
function closeCart(){document.getElementById("cartModal").style.display="none"}

lucide.createIcons();
</script>

</body>
</html>