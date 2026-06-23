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
                <li><a href="../about/index.php">About</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
        </div>
    </nav>
    <div class="category-banner">
        <div class="banner-content">
            <h1>🌿 Kategori Produk 🌿</h1>
            <p>Temukan bouquet dan rangkaian bunga terbaik untuk setiap momen spesialmu.</p>
        </div>
    </div>

    <div class="category-layout-container">
        
        <input type="radio" id="all" name="category-filter" checked>
        <input type="radio" id="bouquet" name="category-filter">
        <input type="radio" id="meja" name="category-filter">
        <input type="radio" id="standing" name="category-filter">
        <input type="radio" id="box" name="category-filter">
        
        <input type="radio" id="birthday" name="category-filter">
        <input type="radio" id="anniversary" name="category-filter">
        <input type="radio" id="graduation" name="category-filter">
        <input type="radio" id="wedding" name="category-filter">
        

        
        <aside class="filter-sidebar">
            <div class="filter-group">
                <h3>Kategori</h3>
                <ul class="filter-list">
                    <li><label for="all"><span class="icon"></span> Semua Produk</label></li>
                    <li><label for="bouquet"><span class="icon"></span> Bouquet Bunga</label></li>
                    <li><label for="meja"><span class="icon"></span> Bunga Meja</label></li>
                    <li><label for="standing"><span class="icon"></span> Standing Flower</label></li>
                    <li><label for="box"><span class="icon"></span> Hampers</label></li>
                </ul>
            </div>


            <div class="filter-group">
                <h3>Momen</h3>
                <ul class="filter-list select-momen-list">
                    <li><label for="birthday">🎂 Ulang Tahun</label></li>
                    <li><label for="anniversary">💖 Anniversary</label></li>
                    <li><label for="graduation">🎓 Wisuda</label></li>
                    <li><label for="wedding">💍 Wedding</label></li>
                </ul>
            </div>
        </aside>

        <main class="product-content-area">
            <div class="product-top-bar">
                <span class="product-count-text">Menampilkan produk pilihan</span>
            </div>

            <div class="category-product-grid">
                
                <div class="cat-prod-card p-meja" data-price="500000">
                    <div class="badge best-seller">BEST SELLER</div>
                    <img src="image/table.jpg" alt="Bunga">
                    <div class="cat-prod-info">
                        <h3>Table Flowers</h3>
                        <p class="cat-price">Rp 500.000 - 750.000</p>
                        <div class="cat-rating">⭐ 4.9 <span>(120)</span></div>
                        <a href="daftar_produk.php?kategori=meja" class="btn-add-cart">Lihat Koleksi</a>
                    </div>
                </div>

                <div class="cat-prod-card p-standing" data-price="1000000">
                    <div class="badge hot">HOT</div>
                    <img src="https://images.unsplash.com/photo-1546842931-886c185b4c8c?q=80&w=600" alt="Bunga">
                    <div class="cat-prod-info">
                        <h3>Standing Flowers</h3>
                        <p class="cat-price">Rp 1.900.000 - 2.700.000</p>
                        <div class="cat-rating">⭐ 4.8 <span>(98)</span></div>
                        <a href="daftar_produk.php?kategori=standing" class="btn-add-cart">Lihat Koleksi</a>
                    </div>
                </div>

                <div class="cat-prod-card p-bouquet" data-price="500000">
                    <div class="badge new">NEW</div>
                    <img src="https://images.unsplash.com/photo-1526047932273-341f2a7631f9?q=80&w=600" alt="Bunga">
                    <div class="cat-prod-info">
                        <h3>Flowers Bouquet</h3>
                        <p class="cat-price">Rp 500.000 - 1.500.000</p>
                        <div class="cat-rating">⭐ 4.9 <span>(76)</span></div>
                        <a href="daftar_produk.php?kategori=bouquet" class="btn-add-cart">Lihat Koleksi</a>
                    </div>
                </div>

                <div class="cat-prod-card p-box" data-price="1000000">
                    <img src="https://images.unsplash.com/photo-1596436889106-be35e843f974?q=80&w=600" alt="Bunga">
                    <div class="cat-prod-info">
                        <h3>Hampers</h3>
                        <p class="cat-price">Rp 2.200.000</p>
                        <div class="cat-rating">⭐ 4.7 <span>(65)</span></div>
                        <a href="daftar_produk.php?kategori=box" class="btn-add-cart" style="text-decoration: none; display: inline-block; text-align: center;">Lihat Koleksi</a>
                    </div>
                </div>

                <div class="cat-prod-card m-wedding" data-price="450000">
                    <img src="https://images.unsplash.com/photo-1587334206596-f9479b69b2d8?q=80&w=600" alt="Bunga">
                    <div class="cat-prod-info">
                        <h3>Wedding</h3>
                        <p class="cat-price">Rp 450.000 - 1.500.000</p>
                        <div class="cat-rating">⭐ 4.8 <span>(51)</span></div>
                        <a href="daftar_produk.php?kategori=wedding" class="btn-add-cart">Lihat Koleksi</a>
                    </div>
                </div>

                <div class="cat-prod-card m-birthday " data-price="500000">
                    <img src="https://images.unsplash.com/photo-1562184552-997c461abbe6?q=80&w=600" alt="Bunga">
                    <div class="cat-prod-info">
                        <h3>Ulang Tahun</h3>
                        <p class="cat-price">Rp 500.000 - 900.000</p>
                        <div class="cat-rating">⭐ 5.0 <span>(14)</span></div>
                        <a href="daftar_produk.php?kategori=birthday" class="btn-add-cart">Lihat Koleksi</a>
                    </div>
                </div>

                <div class="cat-prod-card m-anniversary" data-price="4000000">
                    <img src="https://images.unsplash.com/photo-1562184552-997c461abbe6?q=80&w=600" alt="Bunga">
                    <div class="cat-prod-info">
                        <h3>Anniversary</h3>
                        <p class="cat-price">Rp 400.000 - 1.000.000</p>
                        <div class="cat-rating">⭐ 5.0 <span>(14)</span></div>
                        <a href="daftar_produk.php?kategori=anniversary" class="btn-add-cart">Lihat Koleksi</a>
                    </div>
                </div>

                <div class="cat-prod-card m-graduation" data-price="450000">
                    <img src="https://images.unsplash.com/photo-1562184552-997c461abbe6?q=80&w=600" alt="Bunga">
                    <div class="cat-prod-info">
                        <h3>Wisuda</h3>
                        <p class="cat-price">Rp 450.000 - 950.000</p>
                        <div class="cat-rating">⭐ 5.0 <span>(14)</span></div>
                        <a href="daftar_produk.php?kategori=graduation" class="btn-add-cart">Lihat Koleksi</a>
                    </div>
                </div>

            </div>
        </main>
    </div>

    <div class="value-bar-container">
        <div class="value-item">
            <span class="v-icon">🚚</span>
            <div>
                <h4>Pengiriman Cepat</h4>
                <p>Sampai di hari yang sama</p>
            </div>
        </div>
        <div class="value-item">
            <span class="v-icon">🏅</span>
            <div>
                <h4>Bunga Segar Berkualitas</h4>
                <p>Dari petani pilihan terbaik</p>
            </div>
        </div>
        <div class="value-item">
            <span class="v-icon">📦</span>
            <div>
                <h4>Packing Aman & Rapi</h4>
                <p>Dikemas dengan hati-hati</p>
            </div>
        </div>
        <div class="value-item">
            <span class="v-icon">💖</span>
            <div>
                <h4>100% Kepuasan</h4>
                <p>Garansi kepuasan pelanggan</p>
            </div>
        </div>
    </div>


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