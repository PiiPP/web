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

<!-- ================= 1. HERO SECTION (ABOUT US) ================= -->
    <section class="about-hero-section">
        <div class="about-hero-container">
            <!-- Sisi Kiri: Teks & Info Grafik -->
            <div class="about-hero-left">
                <span class="sub-title-about">ABOUT US</span>
                <h1 class="main-title-about">Tentang Bloom Heaven</h1>
                <div class="divider-leaf">
                    <span class="line"></span>
                    <span class="leaf-icon">💚</span>
                    <span class="line"></span>
                </div>
                
                <h3 class="tagline-about">Making every moment happier with flowers.</h3>
                <p class="desc-about">
                    Bloom Heaven hadir untuk memberikan kebahagiaan melalui rangkaian bunga segar yang dibuat dengan penuh cinta, untuk setiap momen spesial dalam hidupmu.
                </p>

                <!-- Mini Features Icon -->
                <div class="mini-features-grid">
                    <div class="mini-feature-item">
                        <span class="feat-icon">🏅</span>
                        <div>
                            <h4>Bunga Segar</h4>
                            <p>Pilihan Terbaik</p>
                        </div>
                    </div>
                    <div class="mini-feature-item">
                        <span class="feat-icon">💖</span>
                        <div>
                            <h4>Dibuat dengan</h4>
                            <p>Penuh Cinta</p>
                        </div>
                    </div>
                    <div class="mini-feature-item">
                        <span class="feat-icon">🚚</span>
                        <div>
                            <h4>Pengiriman Cepat</h4>
                            <p>dan Aman</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sisi Kanan: Gambar Bouquet Utama & Dekorasi Daun -->
            <div class="about-hero-right">
                <div class="decor-leaf-left"></div>
                <div class="main-bouquet-wrapper">
                    <!-- Ganti src dengan foto bouquet hijau sage kamu -->
                    <img src="https://images.unsplash.com/photo-1587334206596-f9479b69b2d8?q=80&w=800" alt="Bloom Heaven Bouquet" class="img-main-bouquet">
                </div>
                <div class="decor-leaf-right"></div>
            </div>
        </div>
    </section>

    <!-- ================= 2. OUR STORY SECTION ================= -->
    <section class="our-story-section">
        <div class="story-card-wrapper">
            <!-- Sisi Kiri: Foto Florist/Toko -->
            <div class="story-img-side">
                <img src="https://images.unsplash.com/photo-1596436889106-be35e843f974?q=80&w=700" alt="Florist Working">
                <div class="story-badge-logo">Bloom Heaven</div>
            </div>
            
            <!-- Sisi Kanan: Teks Cerita & Ilustrasi Daun -->
            <div class="story-text-side">
                <h2>Our Story</h2>
                <div class="mini-divider"></div>
                <p>Berawal dari kecintaan kami pada keindahan bunga, Bloom Heaven didirikan dengan satu tujuan: menghadirkan kebahagiaan melalui bunga untuk setiap orang.</p>
                <p>Kami percaya bahwa setiap rangkaian bunga memiliki cerita dan makna yang mampu menyampaikan perasaan yang mendalam.</p>
                
                <!-- Dekorasi Tanaman di Pojok Kanan Bawah Card -->
                <div class="card-leaf-decor"></div>
            </div>
        </div>
    </section>

    <!-- ================= 3. NILAI KAMI SECTION ================= -->
    <section class="values-section">
        <div class="values-header">
            <span class="decor-branch">🌿</span>
            <h2>Nilai Kami</h2>
            <span class="decor-branch">🌿</span>
        </div>
        <div class="mini-divider" style="margin-top: -10px; margin-bottom: 30px;"></div>

        <div class="values-grid">
            <!-- Card Nilai 1 -->
            <div class="value-card">
                <div class="value-icon-box">🏅</div>
                <h3>Kualitas Terbaik</h3>
                <p>Kami hanya memilih bunga segar dan berkualitas tinggi.</p>
            </div>
            <!-- Card Nilai 2 -->
            <div class="value-card">
                <div class="value-icon-box">💖</div>
                <h3>Pelayanan Sepenuh Hati</h3>
                <p>Kepuasan pelanggan adalah prioritas utama kami.</p>
            </div>
            <!-- Card Nilai 3 -->
            <div class="value-card">
                <div class="value-icon-box">🌱</div>
                <h3>Kreatif & Inovatif</h3>
                <p>Desain rangkaian bunga yang unik dan selalu mengikuti tren.</p>
            </div>
            <!-- Card Nilai 4 -->
            <div class="value-card">
                <div class="value-icon-box">🛡️</div>
                <h3>Aman & Terpercaya</h3>
                <p>Transaksi aman dan pengiriman tepat waktu sampai tujuan.</p>
            </div>
        </div>
    </section>

    <!-- ================= 4. COUNTER MILESTONE BAR ================= -->
    <section class="milestone-counter-section">
        <div class="milestone-container">
            <!-- Item 1 -->
            <div class="milestone-item">
                <span class="m-icon">💐</span>
                <div class="m-info">
                    <h3>5.000+</h3>
                    <p>Bouquet Terkirim</p>
                </div>
            </div>
            <!-- Item 2 -->
            <div class="milestone-item">
                <span class="m-icon">👥</span>
                <div class="m-info">
                    <h3>3.000+</h3>
                    <p>Pelanggan Bahagia</p>
                </div>
            </div>
            <!-- Item 3 -->
            <div class="milestone-item">
                <span class="m-icon">⭐</span>
                <div class="m-info">
                    <h3>4.9/5</h3>
                    <p>Rating Pelanggan</p>
                </div>
            </div>
            <!-- Item 4 -->
            <div class="milestone-item">
                <span class="m-icon">📅</span>
                <div class="m-info">
                    <h3>5+ Tahun</h3>
                    <p>Melayani dengan Cinta</p>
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