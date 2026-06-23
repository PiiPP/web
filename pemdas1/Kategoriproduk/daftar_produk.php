<?php
// =========================================================================
// 1. DATA MASTER DAFTAR PRODUK (Katalog Toko Bloom Heaven)
// =========================================================================
$database_produk = [
    [
        "nama" => "Premium Rose Table",
        "kategori" => "meja",
        "harga" => "Rp 550.000",
        "gambar" => "image/table.jpg",
        "rating" => "4.9"
    ],
    [
        "nama" => "Classic Tulips Table",
        "kategori" => "meja",
        "harga" => "Rp 700.000",
        "gambar" => "image/table.jpg",
        "rating" => "4.8"
    ],
    [
        "nama" => "Sweet Pink Bouquet",
        "kategori" => "bouquet",
        "harga" => "Rp 450.000",
        "gambar" => "https://images.unsplash.com/photo-1526047932273-341f2a7631f9?q=80&w=600",
        "rating" => "4.9"
    ],
    [
        "nama" => "Elegant Standing Lily",
        "kategori" => "standing",
        "harga" => "Rp 1.800.000",
        "gambar" => "https://images.unsplash.com/photo-1546842931-886c185b4c8c?q=80&w=600",
        "rating" => "4.7"
    ],
    [
        "nama" => "Luxury Wedding Gate Flowers",
        "kategori" => "wedding",
        "harga" => "Rp 3.500.000",
        "gambar" => "https://images.unsplash.com/photo-1587334206596-f9479b69b2d8?q=80&w=600",
        "rating" => "5.0"
    ]
];

// =========================================================================
// 2. TANGKAP INPUT GET KATEGORI DARI URL
// =========================================================================
$kategori_user = isset($_GET['kategori']) ? $_GET['kategori'] : '';
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bloom Heaven</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700&family=Playfair+Display:ital,wght@1,600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>

<body bgcolor="FFFAF0" id="home">

    <nav class="navbar">
        <div class="nav-container">
            <a href="../landing page/index.html" class="nav-logo">
                <span>Bloom Heaven</span>
            </a>

            <input type="checkbox" id="check">

            <label for="check" class="menu-toggle">
                <span class="bar"></span>
                <span class="bar"></span>
                <span class="bar"></span>
            </label>
            <ul class="nav-menu">
                <li><a href="../landingpage/index.php">Home</a></li>
                <li><a href="../Kategoriproduk/index.php">Product</a></li>
                <li><a href="#About">About</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
        </div>
    </nav>

   <div class="category-banner">
        <div class="banner-content">
            <h1>🌿 Daftar Produk 🌿</h1>
            <p>Temukan bouquet dan rangkaian bunga terbaik untuk setiap momen spesialmu.</p>
        </div>
    </div>

    <section class="values-section">
        <div class="category-layout-container">
            <main class="product-content-area">
                
                <div class="category-product-grid">
                    <?php 
                    $ada_produk = false;
                    
                    foreach ($database_produk as $produk) : 
                        // Proses penyaringan: hanya tampilkan jika kolom kategori array sesuai dengan GET URL
                        if ($produk['kategori'] === $kategori_user) : 
                            $ada_produk = true;
                    ?>
                        <div class="cat-prod-card">
                            <img src="<?= $produk['gambar']; ?>" alt="<?= $produk['nama']; ?>">
                            <div class="cat-prod-info">
                                <h3><?= $produk['nama']; ?></h3>
                                <p class="cat-price"><?= $produk['harga']; ?></p>
                                <div class="cat-rating">⭐ <?= $produk['rating']; ?></div>
                                <button class="btn-add-cart">Pesan Sekarang</button>
                            </div>
                        </div>
                    <?php 
                        endif;
                    endforeach; 

                    // Jika user mengetikkan kategori asal-asalan di URL yang tidak ada di data master
                    if (!$ada_produk) {
                        echo "<p style='text-align:center; width:100%; color:red; font-weight:bold; padding:50px 0;'>Maaf, daftar produk untuk kategori ini belum tersedia.</p>";
                    }
                    ?>
                </div>

            </main>
        </div>
    </section>

    <footer class="footer-section">
        <div class="footer-container">
            <div class="footer-col footer-about">
                <div class="footer-logo">
                    <div class="logo-text">
                        <h2>Bloom Heaven</h2>
                        <p class="tagline">Every moment, beautiful</p>
                    </div>
                </div>
                <p class="footer-desc">
                    Menghadirkan kebahagiaan melalui rangkaian bunga terbaik untukmu.
                </p>
                <div class="socials">
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-whatsapp"></i></a>
                    <a href="#"><i class="fab fa-tiktok"></i></a>
                    <a href="#"><i class="fab fa-facebook"></i></a>
                </div>
            </div>

            <div class="footer-col">
                <h3>TENTANG KAMI</h3>
                <ul>
                    <li><a href="about.php">Profil Perusahaan</a></li>
                    <li><a href="#">Kebijakan Privasi</a></li>
                    <li><a href="#">Syarat & Ketentuan</a></li>
                    <li><a href="#">Karir</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h3>BANTUAN</h3>
                <ul>
                    <li><a href="#">FAQ</a></li>
                    <li><a href="#">Cara Pemesanan</a></li>
                    <li><a href="#">Pembayaran</a></li>
                    <li><a href="#">Pengiriman & Pengembalian</a></li>
                </ul>
            </div>

            <div class="footer-col footer-contact">
                <h3>HUBUNGI KAMI</h3>
                <p>📞 0812-3456-7890</p>
                <p>✉️ hello@bloomheaven.com</p>
                <p>📍 Jakarta, Indonesia</p>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; 2026 Bloom Heaven. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>