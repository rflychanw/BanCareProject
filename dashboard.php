<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Handle logout
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    session_destroy();
    header('Location: index.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - BanCare</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="styles.css">
    <style>
        .dashboard-container {
            min-height: 100vh;
            background-color: #F5F5F5;
            padding-top: 20px;
            padding-bottom: 20px;
        }
        
        .sidebar {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 20px;
            margin-bottom: 20px;
        }
        
        .sidebar h5 {
            color: #0052CC;
            font-weight: bold;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #0052CC;
        }
        
        .sidebar-item {
            padding: 12px 0;
            border-bottom: 1px solid #E0E0E0;
        }
        
        .sidebar-item:last-child {
            border-bottom: none;
        }
        
        .sidebar-item a {
            color: #333;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s ease;
        }
        
        .sidebar-item a:hover {
            color: #0052CC;
            padding-left: 10px;
        }
        
        .sidebar-item i {
            width: 20px;
            text-align: center;
        }
        
        .main-content {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 30px;
        }
        
        .welcome-section {
            background: linear-gradient(135deg, #0052CC 0%, #DC3545 100%);
            color: white;
            padding: 30px;
            border-radius: 10px;
            margin-bottom: 30px;
        }
        
        .welcome-section h2 {
            margin-bottom: 10px;
        }
        
        .card-stat {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
            text-align: center;
            transition: all 0.3s ease;
            border-top: 4px solid #0052CC;
        }
        
        .card-stat:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0, 82, 204, 0.15);
        }
        
        .card-stat i {
            font-size: 36px;
            color: #0052CC;
            margin-bottom: 10px;
        }
        
        .card-stat h5 {
            color: #333;
            font-weight: bold;
        }
        
        .card-stat .stat-number {
            font-size: 28px;
            font-weight: bold;
            color: #0052CC;
            margin: 10px 0;
        }
        
        .profile-section {
            background: white;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
            margin-top: 30px;
        }
        
        .profile-header {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 25px;
            padding-bottom: 25px;
            border-bottom: 2px solid #E0E0E0;
        }
        
        .profile-avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: linear-gradient(135deg, #0052CC 0%, #DC3545 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 48px;
        }
        
        .profile-info h4 {
            margin: 0;
            color: #333;
            font-weight: bold;
        }
        
        .profile-info p {
            margin: 5px 0 0 0;
            color: #666;
        }
        
        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 15px 0;
            border-bottom: 1px solid #E0E0E0;
        }
        
        .info-row:last-child {
            border-bottom: none;
        }
        
        .info-label {
            color: #666;
            font-weight: 600;
        }
        
        .info-value {
            color: #333;
        }
        
        .btn-logout {
            background: linear-gradient(135deg, #DC3545 0%, #C82333 100%);
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 5px;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-logout:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(220, 53, 69, 0.3);
            color: white;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <?php include 'navbar.php'; ?>
    
    <div class="dashboard-container">
        <div class="container">
            <div class="row">
                <!-- Sidebar -->
                <div class="col-md-3">
                    <div class="sidebar">
                        <h5><i class="fas fa-bars me-2"></i>Menu</h5>
                        <div class="sidebar-item">
                            <a href="dashboard.php">
                                <i class="fas fa-home"></i>
                                <span>Dashboard</span>
                            </a>
                        </div>
                        <div class="sidebar-item">
                            <a href="my-orders.php">
                                <i class="fas fa-shopping-bag"></i>
                                <span>Pesanan Saya</span>
                            </a>
                        </div>
                        <div class="sidebar-item">
                            <a href="my-services.php">
                                <i class="fas fa-tools"></i>
                                <span>Layanan Saya</span>
                            </a>
                        </div>
                        <div class="sidebar-item">
                            <a href="profile.php">
                                <i class="fas fa-user-circle"></i>
                                <span>Profil Saya</span>
                            </a>
                        </div>
                        <div class="sidebar-item">
                            <a href="settings.php">
                                <i class="fas fa-cog"></i>
                                <span>Pengaturan</span>
                            </a>
                        </div>
                        <div class="sidebar-item">
                            <a href="dashboard.php?action=logout" class="text-danger">
                                <i class="fas fa-sign-out-alt"></i>
                                <span>Keluar</span>
                            </a>
                        </div>
                    </div>
                </div>
                
                <!-- Main Content -->
                <div class="col-md-9">
                    <!-- Welcome Section -->
                    <div class="welcome-section">
                        <h2>
                            <i class="fas fa-wave-hand me-2"></i>Selamat Datang, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!
                        </h2>
                        <p class="mb-0">
                            Kelola akun Anda, lihat pesanan, dan nikmati layanan BanCare
                        </p>
                    </div>
                    
                    <!-- Stats Cards -->
                    <div class="row mb-4">
                        <div class="col-md-6 col-lg-4 mb-3">
                            <div class="card-stat">
                                <i class="fas fa-shopping-bag"></i>
                                <h5>Pesanan</h5>
                                <div class="stat-number">2</div>
                                <small class="text-muted">Total pesanan Anda</small>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-4 mb-3">
                            <div class="card-stat">
                                <i class="fas fa-tools" style="color: #DC3545;"></i>
                                <h5>Layanan</h5>
                                <div class="stat-number" style="color: #DC3545;">1</div>
                                <small class="text-muted">Layanan yang sedang berjalan</small>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-4 mb-3">
                            <div class="card-stat">
                                <i class="fas fa-wallet" style="color: #28A745;"></i>
                                <h5>Saldo</h5>
                                <div class="stat-number" style="color: #28A745;">Rp 500.000</div>
                                <small class="text-muted">Saldo akun Anda</small>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Recent Activity -->
                    <div class="main-content">
                        <h4 class="mb-4">
                            <i class="fas fa-history me-2 text-primary"></i>Aktivitas Terbaru
                        </h4>
                        
                        <div class="list-group">
                            <div class="list-group-item">
                                <div class="d-flex w-100 justify-content-between">
                                    <h6 class="mb-1">
                                        <i class="fas fa-check-circle text-success me-2"></i>Pesanan Selesai
                                    </h6>
                                    <small>2 hari yang lalu</small>
                                </div>
                                <p class="mb-1 text-muted">Pesanan #001 - Ban Radial 185/70 R14 telah selesai dikirim</p>
                            </div>
                            
                            <div class="list-group-item">
                                <div class="d-flex w-100 justify-content-between">
                                    <h6 class="mb-1">
                                        <i class="fas fa-tools text-info me-2"></i>Layanan Dimulai
                                    </h6>
                                    <small>5 hari yang lalu</small>
                                </div>
                                <p class="mb-1 text-muted">Layanan tambal ban darurat telah dimulai</p>
                            </div>
                            
                            <div class="list-group-item">
                                <div class="d-flex w-100 justify-content-between">
                                    <h6 class="mb-1">
                                        <i class="fas fa-cart-plus text-warning me-2"></i>Pembelian Baru
                                    </h6>
                                    <small>1 minggu yang lalu</small>
                                </div>
                                <p class="mb-1 text-muted">Anda membeli Oli Mesin 10W-40 1L</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Quick Actions -->
                    <div class="main-content mt-4">
                        <h4 class="mb-4">
                            <i class="fas fa-bolt me-2 text-warning"></i>Aksi Cepat
                        </h4>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <a href="store.php" class="btn btn-primary w-100">
                                    <i class="fas fa-shopping-cart me-2"></i>Belanja Produk
                                </a>
                            </div>
                            <div class="col-md-6 mb-3">
                                <a href="service.php" class="btn btn-danger w-100">
                                    <i class="fas fa-phone me-2"></i>Pesan Layanan
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <p>&copy; 2025 BanCare. Semua hak dilindungi. | Jasa Tambal Ban Profesional</p>
        </div>
    </footer>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
