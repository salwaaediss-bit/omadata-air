<?php
session_start();

if(isset($_SESSION['admin_id'])) {
    header("Location: dashboard.php");
    exit;
}

$pesan = "";

if($_POST){
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    // Login sederhana - bisa diganti dengan database nanti
    if($username === 'admin' && $password === 'admin123') {
        $_SESSION['admin_id'] = 1;
        $_SESSION['admin_nama'] = 'Administrator';
        header("Location: dashboard.php");
        exit;
    } else {
        $pesan = "Username atau password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Omadata Air</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .admin-login {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .login-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body class="admin-login">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="login-card p-5">
                    <div class="text-center mb-4">
                        <i class="fas fa-plane fa-3x text-primary mb-3"></i>
                        <h2 class="fw-bold">Admin Panel</h2>
                        <p class="text-muted">Omadata Air Management System</p>
                    </div>
                    
                    <?php if($pesan): ?>
                        <div class="alert alert-danger">
                            <?= $pesan ?>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" class="form-control" name="username" required 
                                   placeholder="Masukkan username">
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label">Password</label>
                            <input type="password" class="form-control" name="password" required 
                                   placeholder="Masukkan password">
                        </div>
                        
                        <button type="submit" class="btn btn-primary w-100 py-3 mb-3">
                            <i class="fas fa-sign-in-alt me-2"></i>LOGIN ADMIN
                        </button>
                        
                        <div class="text-center">
                            <small class="text-muted">
                                <strong>Default Login:</strong><br>
                                Username: <code>admin</code> / Password: <code>admin123</code>
                            </small>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>