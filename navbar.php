<?php
// navbar.php - Navbar component yang dapat digunakan di semua halaman

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Tentukan halaman aktif berdasarkan nama file saat ini
$current_page = basename($_SERVER['PHP_SELF']);
?>

<!-- Navigation -->
<nav class="navbar navbar-expand-lg navbar-light bg-light sticky-top shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold text-primary" href="index.php">
            <img src="img/logo.png" style="width: 150px; height: auto;" alt="">
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link <?php echo ($current_page == 'index.php') ? 'active' : ''; ?>" href="index.php">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($current_page == 'store.php') ? 'active' : ''; ?>" href="store.php">Toko</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($current_page == 'service.php') ? 'active' : ''; ?>" href="service.php">Layanan</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="index.php#contact">Kontak</a>
                </li>
                
                <!-- User Menu atau Login/Register -->
                <?php if (isset($_SESSION['user_id'])): ?>
                <!-- User Dropdown -->
                <li class="nav-item dropdown ms-2">
                    <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-user-circle"></i> <?php echo htmlspecialchars($_SESSION['user_name']); ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                        <?php if ($current_page == 'store.php'): ?>
                        <li><a class="dropdown-item" href="#" data-bs-toggle="offcanvas" data-bs-target="#cartOffcanvas" aria-controls="cartOffcanvas">
                            <i class="fas fa-shopping-cart me-2"></i>Keranjang (<span id="cartCount">0</span>)
                        </a></li>
                        <li><hr class="dropdown-divider"></li>
                        <?php endif; ?>
                        <li><a class="dropdown-item" href="dashboard.php">
                            <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                        </a></li>
                        <li><a class="dropdown-item" href="profile.php">
                            <i class="fas fa-user me-2"></i>Profil Saya
                        </a></li>
                        <li><a class="dropdown-item" href="my-orders.php">
                            <i class="fas fa-shopping-bag me-2"></i>Pesanan Saya
                        </a></li>
                        <li><a class="dropdown-item" href="my-services.php">
                            <i class="fas fa-tools me-2"></i>Layanan Saya
                        </a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="dashboard.php?action=logout">
                            <i class="fas fa-sign-out-alt me-2"></i>Keluar
                        </a></li>
                    </ul>
                </li>
                <?php else: ?>
                <!-- Login/Register Buttons -->
                <li class="nav-item ms-2">
                    <a class="btn btn-outline-primary btn-sm" href="login.php">
                        <i class="fas fa-sign-in-alt me-1"></i>Masuk
                    </a>
                </li>
                <!-- <li class="nav-item ms-2">
                    <a class="btn btn-primary btn-sm" href="register.php">
                        <i class="fas fa-user-plus me-1"></i>Daftar
                    </a>
                </li> -->
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
