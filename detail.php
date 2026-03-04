<?php
// 1. Hubungkan ke database
include 'koneksi.php';

/** * PERBAIKAN FATAL ERROR:
 * Memastikan variabel koneksi terdefinisi.
 * Jika di koneksi.php namanya $conn, kita salin ke $conn_lokal.
 */
if (!isset($conn_lokal) && isset($conn)) {
    $conn_lokal = $conn;
}

// 2. Ambil ID produk dari URL
$id = $_GET['id'] ?? null;

// Validasi ID
if (!$id) {
    header("Location: index.php");
    exit;
}

// 3. Query data produk utama
$sql = "SELECT * FROM dim_produk WHERE id_produk = '$id'";
$query = mysqli_query($conn_lokal, $sql);

// Cek apakah query berhasil
if (!$query) {
    die("Error Database: " . mysqli_error($conn_lokal));
}

$data = mysqli_fetch_assoc($query);

// Jika data tidak ditemukan
if (!$data) {
    header("Location: index.php");
    exit;
}

// 4. QUERY PRODUK TERKAIT
$kategori = $data['kategori'];
$related = mysqli_query($conn_lokal, "
    SELECT * FROM dim_produk
    WHERE kategori = '$kategori'
    AND id_produk != '$id'
    LIMIT 4
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Produk - <?php echo htmlspecialchars($data['nama_produk']); ?></title>

    <link rel="stylesheet" href="style.css">
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        /* CSS Anda tetap sama (dipertahankan agar tampilan tidak berubah) */
        .detail-container { max-width: 1100px; margin: 60px auto; padding: 0 20px; }
        .back-link { display: inline-block; margin-bottom: 25px; color: #64748b; text-decoration: none; }
        .detail-wrapper { display: grid; grid-template-columns: 1fr 1.2fr; gap: 50px; align-items: start; }
        .detail-wrapper > div:last-child { position: sticky; top: 90px; }
        .detail-img { width: 100%; border-radius: 16px; box-shadow: 0 10px 30px rgba(0,0,0,0.08); transition: transform .4s ease; }
        .detail-img:hover { transform: scale(1.04); }
        .detail-cat { text-transform: uppercase; color: #ec4899; font-weight: 600; font-size: 14px; letter-spacing: 1px; }
        .detail-title { font-size: 32px; margin: 10px 0; color: #1e293b; }
        .detail-rating { margin-bottom: 10px; color: #f59e0b; font-weight: 600; }
        .detail-price { font-size: 26px; font-weight: bold; color: #db2777; margin: 15px 0; }
        .product-highlight { list-style: none; padding: 0; margin: 15px 0 25px; }
        .product-highlight li { font-size: 14px; color: #475569; margin-bottom: 6px; }
        .detail-desc { line-height: 1.7; color: #475569; margin-bottom: 25px; }
        .product-info-extra { display: flex; gap: 20px; font-size: 13px; color: #64748b; margin-bottom: 30px; }
        .btn-add {
            display: inline-flex; align-items: center; justify-content: center;
            padding: 14px 30px; border-radius: 30px; font-size: 14px; font-weight: 600;
            text-decoration: none; background: linear-gradient(135deg, #ec4899, #db2777);
            color: #fff; box-shadow: 0 4px 12px rgba(236,72,153,.35); transition: .3s;
        }
        .btn-add:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(236,72,153,.45); }
        .btn-wishlist { margin-left: 12px; padding: 14px 26px; border-radius: 30px; border: 1.5px solid #ec4899; color: #ec4899; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 8px; }
        .btn-wishlist:hover { background: #fde2ea; }
        .related-section { margin-top: 80px; }
        .related-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 25px; }
        .related-card { background: white; border-radius: 16px; padding: 16px; text-decoration: none; box-shadow: 0 8px 25px rgba(0,0,0,0.08); transition: .35s; display: block; }
        .related-card img { width: 100%; border-radius: 12px; margin-bottom: 12px; }
        .related-card h4 { font-size: 14px; color: #1e293b; margin-bottom: 6px; }
        .related-card p { font-weight: bold; color: #db2777; }
        .fade-up { opacity: 0; transform: translateY(30px); transition: all .8s ease; }
        .fade-up.show { opacity: 1; transform: translateY(0); }
    </style>
</head>

<body>

<div class="detail-container">
    <a href="index.php" class="back-link">← Kembali ke Produk</a>

    <div class="detail-wrapper fade-up">
        <div>
            <img src="upload/img/<?php echo $data['gambar']; ?>" 
                 alt="<?php echo htmlspecialchars($data['nama_produk']); ?>" 
                 class="detail-img">
        </div>

        <div>
            <span class="detail-cat"><?php echo $data['kategori']; ?></span>
            <h1 class="detail-title"><?php echo $data['nama_produk']; ?></h1>
            <p class="detail-rating">⭐ <?php echo $data['rating']; ?> / 5</p>
            <p class="detail-price">Rp <?php echo number_format($data['harga'], 0, ',', '.'); ?></p>

            <ul class="product-highlight">
                <li>✔ Cocok untuk semua jenis kulit</li>
                <li>✔ Non-comedogenic & oil control</li>
                <li>✔ BPOM & Halal Indonesia</li>
            </ul>

            <div class="detail-desc">
                <h3>Deskripsi Produk</h3>
                <p>
                    <?php echo $data['deskripsi'] ? nl2br(htmlspecialchars($data['deskripsi'])) : "Produk skincare berkualitas tinggi."; ?>
                </p>
            </div>

            <div class="product-info-extra">
                <span>🚚 Pengiriman Cepat</span>
                <span>🔒 100% Original</span>
                <span>💬 CS Ramah</span>
            </div>

            <a href="#" 
               class="btn-add" 
               data-id="<?= $data['id_produk']; ?>" 
               data-name="<?= htmlspecialchars($data['nama_produk']); ?>" 
               data-price="<?= $data['harga']; ?>" 
               onclick="addToCartDB(this); return false;">
               Tambah ke Keranjang
            </a>

            <a href="#" class="btn-wishlist">
                <i data-lucide="heart"></i> Wishlist
            </a>
        </div>
    </div>

    <div class="related-section fade-up">
        <h2>Produk Terkait</h2>
        <div class="related-grid">
            <?php while ($r = mysqli_fetch_assoc($related)) { ?>
                <a href="detail.php?id=<?php echo $r['id_produk']; ?>" class="related-card">
                    <img src="upload/img/<?php echo $r['gambar']; ?>" alt="">
                    <h4><?php echo $r['nama_produk']; ?></h4>
                    <p>Rp <?php echo number_format($r['harga'], 0, ',', '.'); ?></p>
                </a>
            <?php } ?>
        </div>
    </div>
</div>

<script>
    lucide.createIcons();

    // Animasi scroll
    const observer = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (entry.isIntersecting) entry.target.classList.add("show");
        });
    }, { threshold: 0.15 });

    document.querySelectorAll(".fade-up").forEach(el => observer.observe(el));

    // Fungsi Add to Cart dengan pemberitahuan
function addToCartDB(el) {
    const id    = el.dataset.id;
    const name  = el.dataset.name;
    const price = el.dataset.price;

    fetch('cart_add.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `id=${id}&name=${encodeURIComponent(name)}&price=${price}`
    })
    .then(res => res.json())
    .then(data => {
        // 1. Berikan pemberitahuan terlebih dahulu
        alert("✅ Produk berhasil ditambahkan! Menuju halaman pembayaran...");

        // 2. Alihkan otomatis ke halaman checkout
        window.location.href = 'checkout.php';
    })
    .catch(err => {
        console.error(err);
        alert('Gagal menambahkan produk.');
    });
}
</script>
</body>
</html>