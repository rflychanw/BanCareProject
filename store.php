<?php
include 'header.php';
?>
<body>
    <!-- Navigation -->
    <?php include 'navbar.php'; ?>

    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <h1>Toko BanCare</h1>
            <p>Produk berkualitas untuk kendaraan Anda</p>
        </div>
    </section>

    <!-- Filter Section -->
    <section class="store-section">
        <div class="container">
            <div class="filter-bar">
                <button class="filter-btn active" onclick="filterProducts('semua')">Semua</button>
                <button class="filter-btn" onclick="filterProducts('ban')">Ban</button>
                <button class="filter-btn" onclick="filterProducts('oli')">Oli</button>
                <button class="filter-btn" onclick="filterProducts('aksesoris')">Aksesoris</button>
            </div>

            <!-- Products Grid -->
            <div class="products-grid" id="productsGrid">
                <!-- Ban -->
                <div class="product-card" data-category="ban" data-id="1" data-name="Ban Radial 185/70 R14" data-price="450000">
                    <div class="product-image">
                        <i class="fas fa-tire"></i>
                    </div>
                    <h3>Ban Radial 185/70 R14</h3>
                    <p class="product-category">Ban</p>
                    <p class="product-description">Ban berkualitas tinggi untuk penggunaan sehari-hari</p>
                    <div class="product-footer">
                        <span class="price">Rp 450.000</span>
                        <div class="d-flex gap-2 align-items-center">
                            <input type="number" class="qty-input" value="1" min="1" max="100">
                            <button class="btn btn-small btn-primary add-to-cart">
                                <i class="fas fa-shopping-cart"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="product-card" data-category="ban" data-id="2" data-name="Ban Tubeless 195/65 R15" data-price="650000">
                    <div class="product-image">
                        <i class="fas fa-tire"></i>
                    </div>
                    <h3>Ban Tubeless 195/65 R15</h3>
                    <p class="product-category">Ban</p>
                    <p class="product-description">Ban tubeless modern dengan daya cengkeram maksimal</p>
                    <div class="product-footer">
                        <span class="price">Rp 650.000</span>
                        <div class="d-flex gap-2 align-items-center">
                            <input type="number" class="qty-input" value="1" min="1" max="100">
                            <button class="btn btn-small btn-primary add-to-cart">
                                <i class="fas fa-shopping-cart"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="product-card" data-category="ban" data-id="3" data-name="Ban All Season 205/60 R16" data-price="850000">
                    <div class="product-image">
                        <i class="fas fa-tire"></i>
                    </div>
                    <h3>Ban All Season 205/60 R16</h3>
                    <p class="product-category">Ban</p>
                    <p class="product-description">Ban serba guna cocok untuk semua musim</p>
                    <div class="product-footer">
                        <span class="price">Rp 850.000</span>
                        <div class="d-flex gap-2 align-items-center">
                            <input type="number" class="qty-input" value="1" min="1" max="100">
                            <button class="btn btn-small btn-primary add-to-cart">
                                <i class="fas fa-shopping-cart"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Oli -->
                <div class="product-card" data-category="oli" data-id="4" data-name="Oli Mesin 10W-40 1L" data-price="75000">
                    <div class="product-image">
                        <i class="fas fa-oil-can"></i>
                    </div>
                    <h3>Oli Mesin 10W-40 1L</h3>
                    <p class="product-category">Oli</p>
                    <p class="product-description">Oli mesin semi sintetik untuk performa optimal</p>
                    <div class="product-footer">
                        <span class="price">Rp 75.000</span>
                        <div class="d-flex gap-2 align-items-center">
                            <input type="number" class="qty-input" value="1" min="1" max="100">
                            <button class="btn btn-small btn-primary add-to-cart">
                                <i class="fas fa-shopping-cart"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="product-card" data-category="oli" data-id="5" data-name="Oli Mesin 5W-30 4L" data-price="320000">
                    <div class="product-image">
                        <i class="fas fa-oil-can"></i>
                    </div>
                    <h3>Oli Mesin 5W-30 4L</h3>
                    <p class="product-category">Oli</p>
                    <p class="product-description">Oli sintetis full untuk mesin modern</p>
                    <div class="product-footer">
                        <span class="price">Rp 320.000</span>
                        <div class="d-flex gap-2 align-items-center">
                            <input type="number" class="qty-input" value="1" min="1" max="100">
                            <button class="btn btn-small btn-primary add-to-cart">
                                <i class="fas fa-shopping-cart"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="product-card" data-category="oli" data-id="6" data-name="Oli Transmisi ATF 1L" data-price="120000">
                    <div class="product-image">
                        <i class="fas fa-oil-can"></i>
                    </div>
                    <h3>Oli Transmisi ATF 1L</h3>
                    <p class="product-category">Oli</p>
                    <p class="product-description">Oli transmisi otomatis berkualitas premium</p>
                    <div class="product-footer">
                        <span class="price">Rp 120.000</span>
                        <div class="d-flex gap-2 align-items-center">
                            <input type="number" class="qty-input" value="1" min="1" max="100">
                            <button class="btn btn-small btn-primary add-to-cart">
                                <i class="fas fa-shopping-cart"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Aksesoris -->
                <div class="product-card" data-category="aksesoris" data-id="7" data-name="Kompresor Angin Portabel" data-price="250000">
                    <div class="product-image">
                        <i class="fas fa-compress"></i>
                    </div>
                    <h3>Kompresor Angin Portabel</h3>
                    <p class="product-category">Aksesoris</p>
                    <p class="product-description">Pompa angin mobil bertenaga baterai</p>
                    <div class="product-footer">
                        <span class="price">Rp 250.000</span>
                        <div class="d-flex gap-2 align-items-center">
                            <input type="number" class="qty-input" value="1" min="1" max="100">
                            <button class="btn btn-small btn-primary add-to-cart">
                                <i class="fas fa-shopping-cart"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="product-card" data-category="aksesoris" data-id="8" data-name="Kit Tambal Ban Lengkap" data-price="150000">
                    <div class="product-image">
                        <i class="fas fa-wrench"></i>
                    </div>
                    <h3>Kit Tambal Ban Lengkap</h3>
                    <p class="product-category">Aksesoris</p>
                    <p class="product-description">Perlengkapan tambal ban untuk darurat</p>
                    <div class="product-footer">
                        <span class="price">Rp 150.000</span>
                        <div class="d-flex gap-2 align-items-center">
                            <input type="number" class="qty-input" value="1" min="1" max="100">
                            <button class="btn btn-small btn-primary add-to-cart">
                                <i class="fas fa-shopping-cart"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="product-card" data-category="aksesoris" data-id="9" data-name="Pengukur Tekanan Ban Digital" data-price="180000">
                    <div class="product-image">
                        <i class="fas fa-tachometer-alt"></i>
                    </div>
                    <h3>Pengukur Tekanan Ban Digital</h3>
                    <p class="product-category">Aksesoris</p>
                    <p class="product-description">Alat ukur tekanan ban akurat dan mudah digunakan</p>
                    <div class="product-footer">
                        <span class="price">Rp 180.000</span>
                        <div class="d-flex gap-2 align-items-center">
                            <input type="number" class="qty-input" value="1" min="1" max="100">
                            <button class="btn btn-small btn-primary add-to-cart">
                                <i class="fas fa-shopping-cart"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Offcanvas Cart Sidebar -->
    <div class="offcanvas offcanvas-end" tabindex="-1" id="cartOffcanvas" aria-labelledby="cartOffcanvasLabel">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title" id="cartOffcanvasLabel">
                <i class="fas fa-shopping-cart"></i> Keranjang Belanja
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body p-0">
            <div id="cartItems" class="cart-items">
                <div class="empty-cart-message text-center p-4">
                    <i class="fas fa-shopping-cart" style="font-size: 48px; color: #ccc;"></i>
                    <p class="text-muted mt-3">Keranjang Anda kosong</p>
                </div>
            </div>
        </div>
        <div class="cart-footer border-top p-3">
            <div class="d-flex justify-content-between mb-3">
                <strong>Total:</strong>
                <strong id="cartTotal">Rp 0</strong>
            </div>
            <button class="btn btn-primary w-100 mb-2" id="checkoutBtn" disabled>
                <i class="fas fa-credit-card"></i> Checkout
            </button>
            <button class="btn btn-secondary w-100" data-bs-dismiss="offcanvas">Lanjut Belanja</button>
        </div>
    </div>

    <?php include 'footer.php'; ?>

</body>
</html>

