<?php
session_start();

// Check if user is already logged in
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit();
}

$error = '';
$success = '';

// Handle registration form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $password = isset($_POST['password']) ? trim($_POST['password']) : '';
    $password_confirm = isset($_POST['password_confirm']) ? trim($_POST['password_confirm']) : '';
    $phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
    
    // Validation
    if (empty($name) || empty($email) || empty($password) || empty($phone)) {
        $error = 'Semua field harus diisi!';
    } elseif (strlen($name) < 3) {
        $error = 'Nama minimal 3 karakter!';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Format email tidak valid!';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter!';
    } elseif ($password !== $password_confirm) {
        $error = 'Password tidak sesuai!';
    } elseif (!preg_match('/^(\+62|0)[0-9]{9,12}$/', $phone)) {
        $error = 'Nomor telepon tidak valid!';
    } else {
        $success = 'Registrasi berhasil! Silakan login.';
        // In real application, save to database
        $_SESSION['temp_message'] = $success;
        header('Location: login.php');
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - BanCare</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="styles.css">
    <style>
        body {
            background: linear-gradient(135deg, #0052CC 0%, #DC3545 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .register-container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            overflow: hidden;
            max-width: 500px;
            width: 100%;
        }
        
        .register-header {
            background: linear-gradient(135deg, #0052CC 0%, #DC3545 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        
        .register-header h2 {
            margin: 0;
            font-weight: bold;
            font-size: 28px;
        }
        
        .register-header p {
            margin: 10px 0 0 0;
            opacity: 0.9;
            font-size: 14px;
        }
        
        .register-body {
            padding: 30px;
        }
        
        .form-control {
            border-radius: 5px;
            border: 1px solid #E0E0E0;
            padding: 12px 15px;
            font-size: 14px;
        }
        
        .form-control:focus {
            border-color: #0052CC;
            box-shadow: 0 0 0 0.2rem rgba(0, 82, 204, 0.25);
        }
        
        .form-label {
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
        }
        
        .btn-register {
            background: linear-gradient(135deg, #0052CC 0%, #DC3545 100%);
            border: none;
            border-radius: 5px;
            padding: 12px;
            font-weight: 600;
            color: white;
            width: 100%;
            transition: all 0.3s ease;
        }
        
        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(0, 82, 204, 0.3);
            color: white;
        }
        
        .alert {
            border-radius: 5px;
            border: none;
            margin-bottom: 20px;
        }
        
        .register-footer {
            background-color: #F5F5F5;
            padding: 20px 30px;
            text-align: center;
            border-top: 1px solid #E0E0E0;
        }
        
        .register-footer p {
            margin: 0;
            color: #555;
            font-size: 14px;
        }
        
        .register-footer a {
            color: #0052CC;
            text-decoration: none;
            font-weight: 600;
        }
        
        .register-footer a:hover {
            text-decoration: underline;
        }
        
        .password-strength {
            margin-top: 8px;
            font-size: 12px;
        }
        
        .strength-bar {
            height: 5px;
            background-color: #E0E0E0;
            border-radius: 3px;
            overflow: hidden;
            margin-top: 5px;
        }
        
        .strength-fill {
            height: 100%;
            width: 0%;
            background-color: #DC3545;
            transition: width 0.3s ease;
        }
    </style>
</head>
<body>
    <div class="register-container">
        <!-- Register Header -->
        <div class="register-header">
            <div style="font-size: 48px; margin-bottom: 15px;">
                <i class="fas fa-tire"></i>
            </div>
            <h2>BanCare</h2>
            <p>Daftar Akun Baru</p>
        </div>
        
        <!-- Register Body -->
        <div class="register-body">
            <!-- Error Alert -->
            <?php if ($error): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>
                <?php echo htmlspecialchars($error); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php endif; ?>
            
            <!-- Register Form -->
            <form method="POST" action="register.php" novalidate>
                <!-- Name Input -->
                <div class="mb-3">
                    <label for="name" class="form-label">
                        <i class="fas fa-user me-2"></i>Nama Lengkap
                    </label>
                    <input 
                        type="text" 
                        class="form-control" 
                        id="name" 
                        name="name" 
                        placeholder="Masukkan nama lengkap"
                        value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>"
                        required
                    >
                </div>
                
                <!-- Email Input -->
                <div class="mb-3">
                    <label for="email" class="form-label">
                        <i class="fas fa-envelope me-2"></i>Email
                    </label>
                    <input 
                        type="email" 
                        class="form-control" 
                        id="email" 
                        name="email" 
                        placeholder="Masukkan email"
                        value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>"
                        required
                    >
                </div>
                
                <!-- Phone Input -->
                <div class="mb-3">
                    <label for="phone" class="form-label">
                        <i class="fas fa-phone me-2"></i>Nomor Telepon
                    </label>
                    <input 
                        type="text" 
                        class="form-control" 
                        id="phone" 
                        name="phone" 
                        placeholder="Contoh: 081234567890"
                        value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>"
                        required
                    >
                </div>
                
                <!-- Password Input -->
                <div class="mb-3">
                    <label for="password" class="form-label">
                        <i class="fas fa-lock me-2"></i>Password
                    </label>
                    <input 
                        type="password" 
                        class="form-control" 
                        id="password" 
                        name="password" 
                        placeholder="Minimal 6 karakter"
                        required
                        onkeyup="updatePasswordStrength()"
                    >
                    <div class="password-strength">
                        <small>Kekuatan: <strong id="strength-text">Lemah</strong></small>
                        <div class="strength-bar">
                            <div class="strength-fill" id="strength-fill"></div>
                        </div>
                    </div>
                </div>
                
                <!-- Confirm Password Input -->
                <div class="mb-3">
                    <label for="password_confirm" class="form-label">
                        <i class="fas fa-lock me-2"></i>Konfirmasi Password
                    </label>
                    <input 
                        type="password" 
                        class="form-control" 
                        id="password_confirm" 
                        name="password_confirm" 
                        placeholder="Ulangi password"
                        required
                    >
                </div>
                
                <!-- Register Button -->
                <button type="submit" class="btn btn-register">
                    <i class="fas fa-user-plus me-2"></i>Daftar
                </button>
            </form>
        </div>
        
        <!-- Register Footer -->
        <div class="register-footer">
            <p>
                Sudah punya akun? 
                <a href="login.php">Masuk di sini</a>
            </p>
        </div>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        function updatePasswordStrength() {
            const password = document.getElementById('password').value;
            const strengthFill = document.getElementById('strength-fill');
            const strengthText = document.getElementById('strength-text');
            
            let strength = 0;
            
            // Check length
            if (password.length >= 6) strength++;
            if (password.length >= 10) strength++;
            
            // Check for uppercase
            if (/[A-Z]/.test(password)) strength++;
            
            // Check for lowercase
            if (/[a-z]/.test(password)) strength++;
            
            // Check for numbers
            if (/[0-9]/.test(password)) strength++;
            
            // Check for special characters
            if (/[^A-Za-z0-9]/.test(password)) strength++;
            
            // Update strength bar
            const strengthPercent = (strength / 6) * 100;
            strengthFill.style.width = strengthPercent + '%';
            
            // Update strength text and color
            let text = 'Lemah';
            let color = '#DC3545';
            
            if (strength >= 4) {
                text = 'Kuat';
                color = '#198754';
            } else if (strength >= 2) {
                text = 'Sedang';
                color = '#FFC107';
            }
            
            strengthText.textContent = text;
            strengthFill.style.backgroundColor = color;
        }
    </script>
</body>
</html>
