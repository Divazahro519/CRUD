<?php
// JANGAN mulai session di awal!
// Session akan dimulai hanya setelah login berhasil

// Cek jika ada session yang masih aktif
if (session_status() === PHP_SESSION_NONE) {
    // Tidak ada session yang aktif
} else if (isset($_SESSION['user_id'])) {
    // Jika sudah login, redirect
    header('Location: ../index.php?page=home');
    exit();
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    // Validasi input
    if (empty($username) || empty($password)) {
        $error = "Username dan password harus diisi!";
    } else {
        // Hardcoded credentials
        if ($username === 'admin' && $password === 'admin123') {
            // Mulai session hanya setelah login berhasil
            session_start();
            $_SESSION['user_id'] = 1;
            $_SESSION['username'] = 'admin';
            $_SESSION['role'] = 'admin';
            $_SESSION['user_logged_in'] = true;
            
            // Redirect ke dashboard
            header('Location: ../index.php?page=home');
            exit();
        } else {
            $error = "Username atau password salah!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Skincare Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #66bceaff 0%, #d5e3e6ff 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .login-box {
            background: white;
            border-radius: 15px;
            padding: 40px;
            width: 100%;
            max-width: 400px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }
        
        .alert-danger {
            background: #fee;
            color: #c00;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 4px solid #c00;
        }
        
        .form-control {
            margin-bottom: 20px;
            padding: 12px;
        }
        
        .btn-primary {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #66c5eaff 0%, #bae6f3ff 100%);
            border: none;
        }
    </style>
</head>
<body>
    <div class="login-box">
        <h2 class="text-center mb-4">
            <i class="fas fa-spa text-primary"></i><br>
            Skincare Management
        </h2>
        
        <?php if ($error): ?>
            <div class="alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="mb-3">
                <label>Username</label>
                <input type="text" name="username" class="form-control" value="admin" required>
            </div>
            
            <div class="mb-3">
                <label>Password</label>
                <input type="password" name="password" class="form-control" value="admin123" required>
            </div>
            
            <button type="submit" class="btn btn-primary">Login</button>
        </form>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>