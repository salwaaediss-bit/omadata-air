<?php
session_start();
include '../database.php';

// Cek login admin
if(!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

$pesan = "";
$jenis_pesan = "";

// PROSES TAMBAH PENERBANGAN
if(isset($_POST['tambah_penerbangan'])) {
    $kode_penerbangan = $_POST['kode_penerbangan'];
    $kota_asal = $_POST['kota_asal'];
    $kota_tujuan = $_POST['kota_tujuan'];
    $tanggal_berangkat = $_POST['tanggal_berangkat'];
    $waktu_berangkat = $_POST['waktu_berangkat'];
    $waktu_tiba = $_POST['waktu_tiba'];
    $harga = $_POST['harga'];
    $kelas = $_POST['kelas'];
    $kursi_tersedia = $_POST['kursi_tersedia'];
    
    try {
        $stmt = $conn->prepare("INSERT INTO flights (kode_penerbangan, kota_asal, kota_tujuan, tanggal_berangkat, waktu_berangkat, waktu_tiba, harga, kelas, kursi_tersedia) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$kode_penerbangan, $kota_asal, $kota_tujuan, $tanggal_berangkat, $waktu_berangkat, $waktu_tiba, $harga, $kelas, $kursi_tersedia]);
        
        $pesan = "Penerbangan berhasil ditambahkan!";
        $jenis_pesan = "success";
    } catch(PDOException $e) {
        $pesan = "Error: " . $e->getMessage();
        $jenis_pesan = "danger";
    }
}

// PROSES EDIT PENERBANGAN
if(isset($_POST['edit_penerbangan'])) {
    $id = $_POST['id'];
    $kode_penerbangan = $_POST['kode_penerbangan'];
    $kota_asal = $_POST['kota_asal'];
    $kota_tujuan = $_POST['kota_tujuan'];
    $tanggal_berangkat = $_POST['tanggal_berangkat'];
    $waktu_berangkat = $_POST['waktu_berangkat'];
    $waktu_tiba = $_POST['waktu_tiba'];
    $harga = $_POST['harga'];
    $kelas = $_POST['kelas'];
    $kursi_tersedia = $_POST['kursi_tersedia'];
    
    try {
        $stmt = $conn->prepare("UPDATE flights SET kode_penerbangan=?, kota_asal=?, kota_tujuan=?, tanggal_berangkat=?, waktu_berangkat=?, waktu_tiba=?, harga=?, kelas=?, kursi_tersedia=? WHERE id=?");
        $stmt->execute([$kode_penerbangan, $kota_asal, $kota_tujuan, $tanggal_berangkat, $waktu_berangkat, $waktu_tiba, $harga, $kelas, $kursi_tersedia, $id]);
        
        $pesan = "Penerbangan berhasil diupdate!";
        $jenis_pesan = "success";
    } catch(PDOException $e) {
        $pesan = "Error: " . $e->getMessage();
        $jenis_pesan = "danger";
    }
}

// PROSES HAPUS PENERBANGAN
if(isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    
    try {
        // Cek dulu apakah ada booking yang menggunakan flight ini
        $cek_booking = $conn->prepare("SELECT COUNT(*) FROM bookings WHERE flight_id = ?");
        $cek_booking->execute([$id]);
        $jumlah_booking = $cek_booking->fetchColumn();
        
        if($jumlah_booking > 0) {
            $pesan = "Tidak bisa menghapus! Penerbangan ini sudah memiliki pemesanan.";
            $jenis_pesan = "danger";
        } else {
            $stmt = $conn->prepare("DELETE FROM flights WHERE id = ?");
            $stmt->execute([$id]);
            
            $pesan = "Penerbangan berhasil dihapus!";
            $jenis_pesan = "success";
        }
    } catch(PDOException $e) {
        $pesan = "Error: " . $e->getMessage();
        $jenis_pesan = "danger";
    }
}

// Ambil data penerbangan untuk tabel
$flights = $conn->query("SELECT * FROM flights ORDER BY tanggal_berangkat, waktu_berangkat")->fetchAll(PDO::FETCH_ASSOC);

// Ambil data untuk edit
$flight_to_edit = null;
if(isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $flight_to_edit = $conn->prepare("SELECT * FROM flights WHERE id = ?");
    $flight_to_edit->execute([$id]);
    $flight_to_edit = $flight_to_edit->fetch(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Penerbangan - Omadata Air</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .sidebar {
            background: #2c3e50;
            min-height: 100vh;
            color: white;
        }
        .sidebar .nav-link {
            color: #bdc3c7;
            padding: 12px 20px;
            border-left: 3px solid transparent;
        }
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            color: white;
            background: #34495e;
            border-left-color: #3498db;
        }
        .table-actions {
            white-space: nowrap;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-2 sidebar p-0">
                <div class="p-3 text-center border-bottom">
                    <h5 class="mb-0">
                        <i class="fas fa-plane me-2"></i>Omadata Air
                    </h5>
                    <small class="text-muted">Admin Panel</small>
                </div>
                
                <nav class="nav flex-column mt-3">
                    <a class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : '' ?>" href="dashboard.php">
                        <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                    </a>
                    <a class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'manage_flights.php' ? 'active' : '' ?>" href="manage_flights.php">
                        <i class="fas fa-plane me-2"></i>Penerbangan
                    </a>
                    <a class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'manage_bookings.php' ? 'active' : '' ?>" href="manage_bookings.php">
                        <i class="fas fa-ticket-alt me-2"></i>Pemesanan
                    </a>
                    <a class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'manage_users.php' ? 'active' : '' ?>" href="manage_users.php">
                        <i class="fas fa-users me-2"></i>Users
                    </a>
                    <a class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'manage_payments.php' ? 'active' : '' ?>" href="manage_payments.php">
                        <i class="fas fa-credit-card me-2"></i>Pembayaran
                    </a>
                    <a class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'manage_promo.php' ? 'active' : '' ?>" href="manage_promo.php">
                        <i class="fas fa-percentage me-2"></i>Promo
                    </a>
                    <a class="nav-link" href="../home.php" target="_blank">
                        <i class="fas fa-external-link-alt me-2"></i>Lihat Website
                    </a>
                    <a class="nav-link text-danger" href="logout.php">
                        <i class="fas fa-sign-out-alt me-2"></i>Logout
                    </a>
                </nav>
            </div>

            <!-- Main Content -->
            <div class="col-md-10 p-4">
                <!-- Header -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="fw-bold">
                        <i class="fas fa-plane me-2"></i>Manajemen Penerbangan
                    </h2>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambahModal">
                        <i class="fas fa-plus me-2"></i>Tambah Penerbangan
                    </button>
                </div>

                <?php if($pesan): ?>
                    <div class="alert alert-<?= $jenis_pesan ?> alert-dismissible fade show">
                        <?= $pesan ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <!-- Tabel Penerbangan -->
                <div class="card">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Daftar Penerbangan</h5>
                        <span class="badge bg-primary"><?= count($flights) ?> Penerbangan</span>
                    </div>
                    <div class="card-body">
                        <?php if(empty($flights)): ?>
                            <div class="text-center py-5">
                                <i class="fas fa-plane fa-3x text-muted mb-3"></i>
                                <h5 class="text-muted">Belum ada data penerbangan</h5>
                                <p class="text-muted">Tambahkan penerbangan pertama Anda</p>
                            </div>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Kode</th>
                                            <th>Rute</th>
                                            <th>Tanggal</th>
                                            <th>Waktu</th>
                                            <th>Kelas</th>
                                            <th>Harga</th>
                                            <th>Kursi</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach($flights as $flight): ?>
                                            <tr>
                                                <td>
                                                    <strong><?= $flight['kode_penerbangan'] ?></strong>
                                                </td>
                                                <td>
                                                    <?= $flight['kota_asal'] ?> → <?= $flight['kota_tujuan'] ?>
                                                </td>
                                                <td>
                                                    <?= date('d M Y', strtotime($flight['tanggal_berangkat'])) ?>
                                                </td>
                                                <td>
                                                    <?= date('H:i', strtotime($flight['waktu_berangkat'])) ?> - 
                                                    <?= date('H:i', strtotime($flight['waktu_tiba'])) ?>
                                                </td>
                                                <td>
                                                    <span class="badge bg-<?= 
                                                        $flight['kelas'] == 'Bisnis' ? 'warning' : 
                                                        ($flight['kelas'] == 'Premium' ? 'info' : 'success')
                                                    ?>">
                                                        <?= $flight['kelas'] ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <strong>Rp <?= number_format($flight['harga'], 0, ',', '.') ?></strong>
                                                </td>
                                                <td>
                                                    <span class="badge bg-<?= $flight['kursi_tersedia'] > 10 ? 'success' : ($flight['kursi_tersedia'] > 0 ? 'warning' : 'danger') ?>">
                                                        <?= $flight['kursi_tersedia'] ?> kursi
                                                    </span>
                                                </td>
                                                <td class="table-actions">
                                                    <a href="?edit=<?= $flight['id'] ?>" class="btn btn-sm btn-outline-primary me-1" data-bs-toggle="modal" data-bs-target="#editModal">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <a href="?hapus=<?= $flight['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Yakin hapus penerbangan <?= $flight['kode_penerbangan'] ?>?')">
                                                        <i class="fas fa-trash"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Tambah Penerbangan -->
    <div class="modal fade" id="tambahModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-plus me-2"></i>Tambah Penerbangan Baru
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Kode Penerbangan</label>
                                <input type="text" class="form-control" name="kode_penerbangan" required 
                                       placeholder="OA001" value="OA<?= rand(100, 999) ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Kelas</label>
                                <select class="form-select" name="kelas" required>
                                    <option value="Ekonomi">Ekonomi</option>
                                    <option value="Premium">Premium</option>
                                    <option value="Bisnis">Bisnis</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Kota Asal</label>
                                <select class="form-select" name="kota_asal" required>
                                    <option value="">Pilih Kota Asal</option>
                                    <option value="Jakarta">Jakarta</option>
                                    <option value="Singapore">Singapore</option>
                                    <option value="Kuala Lumpur">Kuala Lumpur</option>
                                    <option value="Bangkok">Bangkok</option>
                                    <option value="Tokyo">Tokyo</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Kota Tujuan</label>
                                <select class="form-select" name="kota_tujuan" required>
                                    <option value="">Pilih Kota Tujuan</option>
                                    <option value="Jakarta">Jakarta</option>
                                    <option value="Singapore">Singapore</option>
                                    <option value="Kuala Lumpur">Kuala Lumpur</option>
                                    <option value="Bangkok">Bangkok</option>
                                    <option value="Tokyo">Tokyo</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Tanggal Berangkat</label>
                                <input type="date" class="form-control" name="tanggal_berangkat" required 
                                       min="<?= date('Y-m-d') ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Waktu Berangkat</label>
                                <input type="time" class="form-control" name="waktu_berangkat" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Waktu Tiba</label>
                                <input type="time" class="form-control" name="waktu_tiba" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Harga Tiket</label>
                                <input type="number" class="form-control" name="harga" required 
                                       placeholder="1500000" min="0">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Kursi Tersedia</label>
                                <input type="number" class="form-control" name="kursi_tersedia" required 
                                       value="50" min="1" max="500">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" name="tambah_penerbangan" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Simpan Penerbangan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Edit Penerbangan -->
    <?php if($flight_to_edit): ?>
    <div class="modal fade" id="editModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-edit me-2"></i>Edit Penerbangan
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <input type="hidden" name="id" value="<?= $flight_to_edit['id'] ?>">
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Kode Penerbangan</label>
                                <input type="text" class="form-control" name="kode_penerbangan" required 
                                       value="<?= $flight_to_edit['kode_penerbangan'] ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Kelas</label>
                                <select class="form-select" name="kelas" required>
                                    <option value="Ekonomi" <?= $flight_to_edit['kelas'] == 'Ekonomi' ? 'selected' : '' ?>>Ekonomi</option>
                                    <option value="Premium" <?= $flight_to_edit['kelas'] == 'Premium' ? 'selected' : '' ?>>Premium</option>
                                    <option value="Bisnis" <?= $flight_to_edit['kelas'] == 'Bisnis' ? 'selected' : '' ?>>Bisnis</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Kota Asal</label>
                                <select class="form-select" name="kota_asal" required>
                                    <option value="Jakarta" <?= $flight_to_edit['kota_asal'] == 'Jakarta' ? 'selected' : '' ?>>Jakarta</option>
                                    <option value="Singapore" <?= $flight_to_edit['kota_asal'] == 'Singapore' ? 'selected' : '' ?>>Singapore</option>
                                    <option value="Kuala Lumpur" <?= $flight_to_edit['kota_asal'] == 'Kuala Lumpur' ? 'selected' : '' ?>>Kuala Lumpur</option>
                                    <option value="Bangkok" <?= $flight_to_edit['kota_asal'] == 'Bangkok' ? 'selected' : '' ?>>Bangkok</option>
                                    <option value="Tokyo" <?= $flight_to_edit['kota_asal'] == 'Tokyo' ? 'selected' : '' ?>>Tokyo</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Kota Tujuan</label>
                                <select class="form-select" name="kota_tujuan" required>
                                    <option value="Jakarta" <?= $flight_to_edit['kota_tujuan'] == 'Jakarta' ? 'selected' : '' ?>>Jakarta</option>
                                    <option value="Singapore" <?= $flight_to_edit['kota_tujuan'] == 'Singapore' ? 'selected' : '' ?>>Singapore</option>
                                    <option value="Kuala Lumpur" <?= $flight_to_edit['kota_tujuan'] == 'Kuala Lumpur' ? 'selected' : '' ?>>Kuala Lumpur</option>
                                    <option value="Bangkok" <?= $flight_to_edit['kota_tujuan'] == 'Bangkok' ? 'selected' : '' ?>>Bangkok</option>
                                    <option value="Tokyo" <?= $flight_to_edit['kota_tujuan'] == 'Tokyo' ? 'selected' : '' ?>>Tokyo</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Tanggal Berangkat</label>
                                <input type="date" class="form-control" name="tanggal_berangkat" required 
                                       value="<?= $flight_to_edit['tanggal_berangkat'] ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Waktu Berangkat</label>
                                <input type="time" class="form-control" name="waktu_berangkat" required
                                       value="<?= $flight_to_edit['waktu_berangkat'] ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Waktu Tiba</label>
                                <input type="time" class="form-control" name="waktu_tiba" required
                                       value="<?= $flight_to_edit['waktu_tiba'] ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Harga Tiket</label>
                                <input type="number" class="form-control" name="harga" required 
                                       value="<?= $flight_to_edit['harga'] ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Kursi Tersedia</label>
                                <input type="number" class="form-control" name="kursi_tersedia" required 
                                       value="<?= $flight_to_edit['kursi_tersedia'] ?>">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" name="edit_penerbangan" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Update Penerbangan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    // Auto open edit modal if edit parameter exists
    document.addEventListener('DOMContentLoaded', function() {
        <?php if(isset($_GET['edit']) && $flight_to_edit): ?>
            var editModal = new bootstrap.Modal(document.getElementById('editModal'));
            editModal.show();
        <?php endif; ?>
        
        // Set default time for new flights
        document.querySelector('input[name="waktu_berangkat"]').value = '08:00';
        document.querySelector('input[name="waktu_tiba"]').value = '11:00';
        document.querySelector('input[name="tanggal_berangkat"]').min = new Date().toISOString().split('T')[0];
    });
    </script>
</body>
</html>