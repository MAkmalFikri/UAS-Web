<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KomputerQU</title>
    <link rel="icon" href="img/LogoWebsite.png" type="image/x-icon">

    <script src="https://unpkg.com/feather-icons"></script>

    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <nav class="navbar" id="navbar">
        <div class="container">
            <div class="nav-brand" id="navBrand">
                <span>Komputer<strong>QU</strong></span>
            </div>

            <div class="nav-menu" id="navMenu">
                <a href="#home" class="nav-link">Beranda</a>
                <a href="#services" class="nav-link">Layanan</a>
                <a href="#about" class="nav-link">Tentang</a>
                <a href="#portfolio" class="nav-link">Portfolio</a>
                <a href="#contact" class="nav-link">Kontak</a>
            </div>

            <div class="nav-extra">
                <a href="logout.php" id="logout-btn" title="Keluar / Logout">
                    <i data-feather="log-out"></i>
                </a>

                <button class="theme-toggle" id="themeToggle">
                    <i data-feather="sun" id="themeIcon"></i>
                </button>
                <button class="hamburger" id="hamburger">
                    <i data-feather="menu" id="hamburgerIcon"></i>
                </button>
            </div>
        </div>
    </nav>

    <section id="home" class="hero" style="background-image: url('img/umberto-jXd2FSvcRr8-unsplash.jpg');">
        <div class="hero-overlay"></div>
        <div class="container">
            <div class="hero-content">
                <h1>Solusi Terpercaya untuk <span>Servis Komputer</span> Anda</h1>
                <p>Service profesional komputer, laptop, dan PC dengan teknisi berpengalaman. Garansi terjamin!</p>
                <div class="hero-buttons">
                    <a href="#contact" class="btn btn-primary">Hubungi Kami</a>
                    <a href="#services" class="btn btn-outline">Lihat Layanan</a>
                </div>
            </div>
        </div>
    </section>

    <section id="services" class="services">
        <div class="container">
            <div class="section-header">
                <h2>Layanan Kami</h2>
                <p>Berbagai layanan servis komputer dengan kualitas terbaik</p>
            </div>

            <div class="services-grid">
                <div class="service-card">
                    <div class="service-icon">
                        <i data-feather="monitor"></i>
                    </div>
                    <h3>Servis Komputer</h3>
                    <p>Perbaikan semua jenis kerusakan komputer, hardware dan software</p>
                    <ul>
                        <li><i data-feather="check"></i> Rakit PC Custom</li>
                        <li><i data-feather="check"></i> Upgrade Hardware</li>
                        <li><i data-feather="check"></i> Install Aplikasi</li>
                        <li><i data-feather="check"></i> Troubleshooting</li>
                    </ul>
                    <button class="btn-service" onclick="openServiceModal('komputer')">Pesan Layanan</button>
                </div>

                <div class="service-card">
                    <div class="service-icon">
                        <i data-feather="cpu"></i>
                    </div>
                    <h3>Upgrade & Maintenance</h3>
                    <p>Tingkatkan performa komputer dengan upgrade dan perawatan rutin</p>
                    <ul>
                        <li><i data-feather="check"></i> Upgrade RAM & SSD</li>
                        <li><i data-feather="check"></i> Ganti VGA Card</li>
                        <li><i data-feather="check"></i> Cleaning Service</li>
                        <li><i data-feather="check"></i> Thermal Paste</li>
                    </ul>
                    <button class="btn-service" onclick="openServiceModal('upgrade')">Pesan Layanan</button>
                </div>

                <div class="service-card">
                    <div class="service-icon">
                        <i data-feather="wifi"></i>
                    </div>
                    <h3>Jaringan & Internet</h3>
                    <p>Instalasi dan perbaikan jaringan komputer dan internet</p>
                    <ul>
                        <li><i data-feather="check"></i> Setup Jaringan LAN</li>
                        <li><i data-feather="check"></i> Install WiFi</li>
                        <li><i data-feather="check"></i> Setting Router</li>
                        <li><i data-feather="check"></i> CCTV Install</li>
                    </ul>
                    <button class="btn-service" onclick="openServiceModal('jaringan')">Pesan Layanan</button>
                </div>
            </div>
        </div>
    </section>

    <section id="about" class="about">
        <div class="container">
            <div class="section-header">
                <h2>Kenapa Pilih Kami?</h2>
                <p>Komitmen kami memberikan layanan terbaik untuk kepuasan Anda</p>
            </div>

            <div class="about-grid">
                <div class="about-card">
                    <div class="about-icon">
                        <i data-feather="shield"></i>
                    </div>
                    <h3>Garansi Service</h3>
                    <p>Tetap saya garansi satu bulan</p>
                </div>

                <div class="about-card">
                    <div class="about-icon">
                        <i data-feather="clock"></i>
                    </div>
                    <h3>Pengerjaan Cepat</h3>
                    <p>Mayoritas service selesai dalam 1-2 hari kerja</p>
                </div>

                <div class="about-card">
                    <div class="about-icon">
                        <i data-feather="award"></i>
                    </div>
                    <h3>Teknisi Profesional</h3>
                    <p>Ditangani teknisi bersertifikat dan berpengalaman (puh-sepuh)</p>
                </div>

                <div class="about-card">
                    <div class="about-icon">
                        <i data-feather="dollar-sign"></i>
                    </div>
                    <h3>Harga Terjangkau</h3>
                    <p>Harga kompetitif dan transparan tanpa biaya tersembunyi dan tidak di goreng</p>
                </div>
            </div>
        </div>
    </section>

    <section id="portfolio" class="portfolio">
        <div class="container">
            <div class="section-header">
                <h2>Portfolio Kami</h2>
                <p>Beberapa project yang telah kami kerjakan</p>
            </div>

            <div class="portfolio-grid">
                <div class="portfolio-card">
                    <div class="portfolio-image">
                        <img src="img/istockphoto-1314343964-612x612.jpg" alt="Gaming PC Setup">
                    </div>
                    <h3>Gaming PC Setup</h3>
                    <p>Rakit PC gaming abis high-end dengan RTX 5080</p>
                </div>

                <div class="portfolio-card">
                    <div class="portfolio-image">
                        <img src="img/serverinstalasi.jpg" alt="Server Installation">
                    </div>
                    <h3>Server Installation</h3>
                    <p>Setup server untuk kantor dan gedung tinggi</p>
                </div>

                <div class="portfolio-card">
                    <div class="portfolio-image">
                        <img src="img/network.jpg" alt="Network Setup">
                    </div>
                    <h3>Network Setup</h3>
                    <p>Instalasi jaringan LAN untuk warnet, sekolah, dan kantor</p>
                </div>

                <div class="portfolio-card">
                    <div class="portfolio-image">
                        <img src="img/cctv.jpg" alt="CCTV System">
                    </div>
                    <h3>CCTV System</h3>
                    <p>Pemasangan 160 unit CCTV HD untuk toko, sekolah, dan kantor</p>
                </div>
            </div>
        </div>
    </section>

    <section id="contact" class="contact">
        <div class="container">
            <div class="section-header">
                <h2>Hubungi Kami</h2>
                <p>Siap membantu Anda kapan saja</p>
            </div>

            <div class="contact-grid">
                <div class="contact-card">
                    <div class="contact-icon">
                        <i data-feather="phone"></i>
                    </div>
                    <h3>Telepon</h3>
                    <p>+62 812-3456-7890</p>
                    <p>+62 809-8765-4321</p>
                </div>

                <div class="contact-card">
                    <div class="contact-icon">
                        <i data-feather="mail"></i>
                    </div>
                    <h3>Email</h3>
                    <p>SingkongBBqFix@gmail.com</p>
                    <p>supportBBqFix@gmail.com</p>
                </div>

                <div class="contact-card">
                    <div class="contact-icon">
                        <i data-feather="map-pin"></i>
                    </div>
                    <h3>Alamat</h3>
                    <p>Jl. Mejasem Barat No. 123</p>
                    <p>Tegal, 12345</p>
                </div>

                <div class="contact-card">
                    <div class="contact-icon">
                        <i data-feather="clock"></i>
                    </div>
                    <h3>Jam Operasional</h3>
                    <p>Senin - Minggu: 00.00 - 00.00</p>
                    <p>Tutup Kalau Mood saja</p>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION BUKU TAMU -->
    <section class="guestbook">
        <div class="container">
            <div class="section-header">
                <h2>Buku Tamu</h2>
                <p>Tinggalkan pesan Anda untuk kami</p>
            </div>

            <div class="guestbook-content">
                <form action="simpan_kontak.php" method="post" class="guestbook-form">
                    <div class="form-group">
                        <label for="nama">Nama Lengkap</label>
                        <input type="text" name="nama" id="nama" required placeholder="Masukkan nama Anda">
                    </div>

                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" name="email" id="email" required placeholder="contoh@email.com">
                    </div>

                    <div class="form-group">
                        <label for="telepon">No. Telepon</label>
                        <input type="tel" name="telepon" id="telepon" required placeholder="08123456789">
                    </div>

                    <div class="form-group">
                        <label for="pesan">Pesan</label>
                        <textarea name="pesan" id="pesan" rows="4" required placeholder="Tulis pesan Anda di sini"></textarea>
                    </div>

                    <button type="submit" name="submit_kontak" class="btn btn-primary btn-block">
                        <i data-feather="send"></i>
                        Kirim Pesan
                    </button>
                </form>
            </div>
        </div>
    </section>

    <!-- SECTION MAPS -->
    <section class="maps">
        <div class="container">
            <div class="section-header">
                <h2>Lokasi Kami</h2>
                <p>Temukan kami di peta</p>
            </div>

            <div class="maps-wrapper">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d126748.56211042117!2d109.06620077089842!3d-6.869856699999997!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e6fb9f2a5c5f3e1%3A0x2e3a5b34a5c5f3e1!2sTegal%2C%20Kota%20Tegal%2C%20Jawa%20Tengah!5e0!3m2!1sid!2sid!4v1234567890123!5m2!1sid!2sid"
                    width="100%"
                    height="400"
                    style="border:0;"
                    allowfullscreen=""
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>
        </div>
    </section>

    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-brand">
                    <span>Komputer<strong>QU</strong></span>
                </div>
                <p>&copy; 2025 KomputerQU. All Rights Reserved.</p>
            </div>
        </div>
    </footer>

    <div class="modal" id="serviceModal">
        <div class="modal-content">
            <span class="close-modal" onclick="closeServiceModal()">&times;</span>
            <h2 id="modalTitle">Pesan Layanan</h2>
            <p id="modalDescription" class="modal-desc"></p>
            <form id="serviceForm" class="service-form">
                <input type="hidden" id="serviceType" name="serviceType">

                <div class="form-group">
                    <label for="customerName">Nama Lengkap</label>
                    <input type="text" id="customerName" name="customerName" required placeholder="Masukkan nama Anda">
                </div>

                <div class="form-group">
                    <label for="customerEmail">Email</label>
                    <input type="email" id="customerEmail" name="customerEmail" required placeholder="contoh@email.com">
                </div>

                <div class="form-group">
                    <label for="customerPhone">No. Telepon</label>
                    <input type="tel" id="customerPhone" name="customerPhone" required placeholder="08123456789">
                </div>

                <div class="form-group">
                    <label for="serviceDetail">Detail Kerusakan / Kebutuhan</label>
                    <textarea id="serviceDetail" name="serviceDetail" rows="4" required placeholder="Jelaskan masalah atau kebutuhan Anda"></textarea>
                </div>

                <div class="form-group">
                    <label for="serviceDate">Tanggal Service</label>
                    <input type="date" id="serviceDate" name="serviceDate" required>
                </div>

                <button type="submit" class="btn btn-primary btn-block">
                    <i data-feather="send"></i>
                    Kirim Pesanan
                </button>
            </form>
        </div>
    </div>

    <script src="js/script.js"></script>
    <script>
        feather.replace();
    </script>

</body>

</html>