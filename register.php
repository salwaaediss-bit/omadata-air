<?php
session_start();
// Include config untuk koneksi database langsung
include 'database.php';

$pesan = "";
$jenis_pesan = "";

if($_POST){
    $nama_lengkap = $_POST['nama_lengkap'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $nomor_hp = $_POST['nomor_hp'];
    
    // Validasi email sudah ada
    $cek_email = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $cek_email->execute([$email]);
    
    if($cek_email->rowCount() > 0){
        $pesan = "Email sudah terdaftar!";
        $jenis_pesan = "danger";
    } else {
        // Hash password dan insert user
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        
        $insert = $conn->prepare("INSERT INTO users (nama_lengkap, email, password, nomor_hp) VALUES (?, ?, ?, ?)");
        
        if($insert->execute([$nama_lengkap, $email, $password_hash, $nomor_hp])){
            $pesan = "Registrasi berhasil! Silakan login.";
            $jenis_pesan = "success";
        } else {
            $pesan = "Registrasi gagal. Silakan coba lagi.";
            $jenis_pesan = "danger";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Omadata Air</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        <?php include 'style.css'; ?>
    </style>
</head>
<body>
    <?php include 'header.php'; ?>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-body p-5">
                        <h3 class="text-center mb-4 text-hijau">Daftar Akun Baru</h3>
                        
                        <?php if($pesan): ?>
                            <div class="alert alert-<?= $jenis_pesan ?>">
                                <?= $pesan ?>
                            </div>
                        <?php endif; ?>
                        
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label">Nama Lengkap</label>
                                <input type="text" class="form-control" name="nama_lengkap" required 
                                       value="<?= $_POST['nama_lengkap'] ?? '' ?>">
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" name="email" required
                                       value="<?= $_POST['email'] ?? '' ?>">
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Nomor HP</label>
                                <input type="tel" class="form-control" name="nomor_hp" required
                                       value="<?= $_POST['nomor_hp'] ?? '' ?>">
                            </div>
                            
                            <div class="mb-4">
                                <label class="form-label">Password</label>
                                <input type="password" class="form-control" name="password" required minlength="6">
                                <div class="form-text">Minimal 6 karakter</div>
                            </div>
                            
                            <button type="submit" class="btn btn-hijau w-100 py-3 mb-3">
                                <i class="fas fa-user-plus me-2"></i>DAFTAR SEKARANG
                            </button>
                            
                            <div class="text-center">
                                <span class="text-muted">Sudah punya akun?</span>
                                <a href="login.php" class="text-hijau text-decoration-none">Login di sini</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include 'footer.php'; ?>
</body>
</html>