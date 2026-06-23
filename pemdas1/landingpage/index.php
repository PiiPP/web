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
            <a href="#" class="nav-logo">
                <span>Bloom Heaven</span>
            </a>

            <input type="checkbox" id="check">

            <label for="check" class="menu-toggle">
                <span class="bar"></span>
                <span class="bar"></span>
                <span class="bar"></span>
            </label>

            <ul class="nav-menu">
                <li><a href="#home">Home</a></li>
                <li><a href="../Kategoriproduk/index.php">Product</a></li>
                <li><a href="../about/index.php">About</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
        </div>
    </nav>

     <section class="hero">
        <div class="hero-content">
            <h1>Fresh Flower For Every Moment</h1>
            <p>Kami menyediakan bunga segar dan berkualitas untuk setiap momen spesial Anda.</p>
            <a href="../kategoriproduk/index.html" class="btn-hero">Collections</a>
            <a href="../kategoriproduk/index.html" class="btn-hero">Order Bucket</a>
        </div>
    </section>

<section class="keunggulan-section">
    <div class="keunggulan-container">
        <div class="keunggulan-box">
            <div class="icon-circle">💐</div>
            <div class="keunggulan-text">
                <h3>BUNGA SEGAR</h3>
                <p>Kualitas terbaik setiap hari</p>
            </div>
        </div>
        <div class="keunggulan-box">
            <div class="icon-circle">🚚</div>
            <div class="keunggulan-text">
                <h3>KIRIM CEPAT</h3>
                <p>Sampai tepat waktu dan aman</p>
            </div>
        </div>
        <div class="keunggulan-box">
            <div class="icon-circle">🎁</div>
            <div class="keunggulan-text">
                <h3>CUSTOM</h3>
                <p>Rangkai sesuai dengan keinginanmu</p>
            </div>
        </div>
        <div class="keunggulan-box">
            <div class="icon-circle">🏅</div>
            <div class="keunggulan-text">
                <h3>100% PUAS</h3>
                <p>Garansi kepuasan pelanggan</p>
            </div>
        </div>
    </div>
</section>

<section class="bestseller-section">
    <div class="section-header">
        <h2>✨ PRODUK BEST SELLER ✨</h2>
        <a href="katalog.php" class="link-semua">Lihat Semua Produk →</a>
    </div>
    
    <div class="products-grid">
        <div class="product-card">
            <div class="product-img">
                <img src="image/eternarosa.webp" alt="Foto Mawar">
            </div>
            <div class="product-info">
                <h3>Eterna Rosa</h3>
                <p class="price">Rp 50.000</p>
                <p class="desc">Rangkaian mawar merah untuk ungkapan cinta.</p>
                <a href="detail.php?id=mawar" class="btn-detail">
                    Lihat Detail
                </a>
            </div>
        </div>

        <div class="product-card">
            <div class="product-img">
                <img src="image/bloomingbouquet.webp" alt="Foto Melati">
            </div>
            <div class="product-info">
                <h3>Blooming Bouquet</h3>
                <p class="price">Rp 35.000</p>
                <p class="desc">Melambangkan kesucian dan ketulusan hati.</p>
                <a href="detail.php?id=melati" class="btn-detail">
                    Lihat Detail
                </a>
            </div>
        </div>

        <div class="product-card">
            <div class="product-img">
                <img src="image/purpletulip.webp" alt="Foto Tulip">
            </div>
            <div class="product-info">
                <h3>Purple Tulip Bouquet</h3>
                <p class="price">Rp 60.000</p>
                <p class="desc">Tulip putih untuk awal yang penuh harapan.</p>
                <a href="detail.php?id=tulip" class="btn-detail">
                    Lihat Detail
                </a>
            </div>
        </div>
    </div>
</section>

<section class="cta-moment-section">
    <div class="cta-moment-container">
        <div class="cta-flower-decor">
            <img src="image/moment.webp" alt="Dekorasi Bunga Bloom Heaven">
        </div>
        
        <div class="cta-moment-content">
            <h2>Siap membuat momen spesial lebih berkesan?</h2>
            <p>Pesan sekarang dan kirim kebahagiaan untuk orang tersayang </p>
            <a href="../Kategoriproduk/index.html" class="btn-pesan-sekarang">
                Pesan Sekarang <span>→</span>
            </a>
        </div>
    </div>
</section>

<section class="testi-section">
    <div class="section-header">
        <h2>✨ APA KATA MEREKA? ✨</h2>
    </div>

    <div class="testi-container">
        <div class="testi-card">
            <img src="siska.jpg" alt="Siska" class="avatar">
            <div class="testi-content">
                <p class="comment">"Bunganya awet banget! Pelayanan juga ramah."</p>
                <p class="user-name">- Siska</p>
                <div class="stars">⭐⭐⭐⭐⭐</div>
            </div>
        </div>

        <div class="testi-card">
            <img src="budi.jpg" alt="Budi" class="avatar">
            <div class="testi-content">
                <p class="comment">"Suka banget! Pengirimannya cepat dan packing rapi."</p>
                <p class="user-name">- Budi</p>
                <div class="stars">⭐⭐⭐⭐⭐</div>
            </div>
        </div>

        <div class="testi-card">
            <img src="andi.jpg" alt="Andi" class="avatar">
            <div class="testi-content">
                <p class="comment">"Rangkaian bunganya cantik sesuai request. Recommended!"</p>
                <p class="user-name">- Andi</p>
                <div class="stars">⭐⭐⭐⭐⭐</div>
            </div>
        </div>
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