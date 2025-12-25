<?php
include 'header.php';
?>
<body>
    <!-- Navigation -->
    <?php include 'navbar.php'; ?>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h2>Layanan Tambal Ban Terpercaya</h2>
            <p>Kami siap membantu Anda dengan jasa tambal ban profesional dan berkualitas</p>
            <div class="hero-buttons">
                <a href="service.php" class="btn btn-primary"><i class="bi bi-lightning-charge me-2"></i>Pesan Layanan</a>
                <a href="store.php" class="btn btn-secondary"><i class="bi bi-cart4 me-2"></i>Belanja Produk</a>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features">
        <div class="container">
            <h2 class="section-title">Mengapa Pilih BanCare?</h2>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-tools"></i>
                    </div>
                    <h3>Profesional</h3>
                    <p>Teknisi berpengalaman dengan peralatan modern</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <h3>Cepat & Efisien</h3>
                    <p>Layanan cepat tanpa mengurangi kualitas</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3>Terjamin</h3>
                    <p>Kualitas terjamin dengan garansi layanan</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <h3>Tersedia 24 Jam</h3>
                    <p>Kami siap melayani kapan saja Anda membutuhkan</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Preview Section -->
    <section class="services-preview">
        <div class="container">
            <h2 class="section-title">Layanan Kami</h2>
            <div class="services-grid">
                <div class="service-preview-card">
                    <div class="service-icon">
                        <i class="fas fa-circle-notch"></i>
                    </div>
                    <h3>Tambal Ban</h3>
                    <p>Perbaikan ban standar untuk kendaraan pribadi dan komersial</p>
                </div>
                <div class="service-preview-card">
                    <div class="service-icon">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <h3>Ban Darurat</h3>
                    <p>Layanan ban darurat 24 jam untuk situasi darurat Anda</p>
                </div>
                <div class="service-preview-card">
                    <div class="service-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <h3>Perawatan Ban</h3>
                    <p>Perawatan rutin untuk memperpanjang umur ban Anda</p>
                </div>
            </div>
            <div style="text-align: center; margin-top: 30px;">
                <a href="service.php" class="btn btn-primary">Lihat Semua Layanan</a>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="contact">
        <div class="container">
            <h2 class="section-title">Hubungi Kami</h2>
            <div class="contact-info">
                <div class="contact-item">
                    <i class="fas fa-phone"></i>
                    <div>
                        <h3>Telepon</h3>
                        <p>(021) 123-4567</p>
                    </div>
                </div>
                <div class="contact-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <div>
                        <h3>Alamat</h3>
                        <p>Jl. Jenderal Sudirman No. 123, Jakarta</p>
                    </div>
                </div>
                <div class="contact-item">
                    <i class="fas fa-envelope"></i>
                    <div>
                        <h3>Email</h3>
                        <p>info@bancare.com</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include 'footer.php'; ?>

</body>
</html>

