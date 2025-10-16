<?php
session_start();
// Include config untuk koneksi database langsung
include 'database.php';

$hasil_penerbangan = [];
$pesan = "";

if(isset($_GET['asal']) && isset($_GET['tujuan']) && isset($_GET['tanggal'])) {
    $asal = $_GET['asal'];
    $tujuan = $_GET['tujuan'];
    $tanggal = $_GET['tanggal'];
    $penumpang = $_GET['penumpang'] ?? 1;
    
    // Search flights langsung di database
    $stmt = $conn->prepare("SELECT * FROM flights WHERE kota_asal = ? AND kota_tujuan = ? AND tanggal_berangkat = ? AND kursi_tersedia > 0");
    $stmt->execute([$asal, $tujuan, $tanggal]);
    $hasil_penerbangan = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if(empty($hasil_penerbangan)) {
        $pesan = "Maaf, tidak ditemukan penerbangan untuk rute dan tanggal yang dipilih.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cari Penerbangan - Omadata Air</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        <?php include 'style.css'; ?>
    </style>
</head>
<body>
    <?php include 'header.php'; ?>

    <div class="container py-5">
        <!-- Form Pencarian -->
        <div class="card search-card mb-5">
            <div class="card-body">
                <h4 class="card-title mb-4">Cari Penerbangan</h4>
                <form action="search.php" method="GET">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">Kota Asal</label>
                            <select class="form-select" name="asal" required>
                                <option value="">Pilih Kota Asal</option>
                                <option value="Jakarta" <?= ($_GET['asal'] ?? '') == 'Jakarta' ? 'selected' : '' ?>>Jakarta</option>
                                <option value="Singapore" <?= ($_GET['asal'] ?? '') == 'Singapore' ? 'selected' : '' ?>>Singapore</option>
                                <option value="Kuala Lumpur" <?= ($_GET['asal'] ?? '') == 'Kuala Lumpur' ? 'selected' : '' ?>>Kuala Lumpur</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Kota Tujuan</label>
                            <select class="form-select" name="tujuan" required>
                                <option value="">Pilih Kota Tujuan</option>
                                <option value="Jakarta" <?= ($_GET['tujuan'] ?? '') == 'Jakarta' ? 'selected' : '' ?>>Jakarta</option>
                                <option value="Singapore" <?= ($_GET['tujuan'] ?? '') == 'Singapore' ? 'selected' : '' ?>>Singapore</option>
                                <option value="Kuala Lumpur" <?= ($_GET['tujuan'] ?? '') == 'Kuala Lumpur' ? 'selected' : '' ?>>Kuala Lumpur</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Tanggal Berangkat</label>
                            <input type="date" class="form-control" name="tanggal" value="<?= $_GET['tanggal'] ?? '' ?>" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Penumpang</label>
                            <select class="form-select" name="penumpang">
                                <option value="1" <?= ($_GET['penumpang'] ?? 1) == 1 ? 'selected' : '' ?>>1 Penumpang</option>
                                <option value="2" <?= ($_GET['penumpang'] ?? 1) == 2 ? 'selected' : '' ?>>2 Penumpang</option>
                                <option value="3" <?= ($_GET['penumpang'] ?? 1) == 3 ? 'selected' : '' ?>>3 Penumpang</option>
                                <option value="4" <?= ($_GET['penumpang'] ?? 1) == 4 ? 'selected' : '' ?>>4 Penumpang</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-hijau w-100 py-3">
                                <i class="fas fa-search me-2"></i>CARI PENERBANGAN
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Hasil Pencarian -->
        <?php if($pesan): ?>
            <div class="alert alert-info text-center">
                <i class="fas fa-info-circle me-2"></i><?= $pesan ?>
            </div>
        <?php endif; ?>

        <?php if(!empty($hasil_penerbangan)): ?>
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4>Hasil Pencarian</h4>
                <div class="dropdown">
                    <button class="btn btn-outline-success dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        Urutkan: Termurah
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#">Termurah</a></li>
                        <li><a class="dropdown-item" href="#">Tercepat</a></li>
                        <li><a class="dropdown-item" href="#">Paling Awal</a></li>
                    </ul>
                </div>
            </div>

            <?php foreach($hasil_penerbangan as $penerbangan): ?>
                <div class="card flight-card mb-4">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-md-3">
                                <div class="d-flex align-items-center">
                                    <div class="bg-hijau-pastel rounded-circle p-3 me-3">
                                        <i class="fas fa-plane text-hijau fa-2x"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-1">Omadata Air</h6>
                                        <small class="text-muted"><?= $penerbangan['kode_penerbangan'] ?></small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="row text-center">
                                    <div class="col-4">
                                        <h5><?= date('H:i', strtotime($penerbangan['waktu_berangkat'])) ?></h5>
                                        <small class="text-muted"><?= $penerbangan['kota_asal'] ?></small>
                                    </div>
                                    <div class="col-4">
                                        <div class="flight-duration">
                                            <small class="text-muted">
                                                <?php
                                                $waktu_berangkat = strtotime($penerbangan['waktu_berangkat']);
                                                $waktu_tiba = strtotime($penerbangan['waktu_tiba']);
                                                $durasi = ($waktu_tiba - $waktu_berangkat) / 3600;
                                                echo floor($durasi) . 'j ' . (($durasi - floor($durasi)) * 60) . 'm';
                                                ?>
                                            </small>
                                            <div class="flight-line">
                                                <div class="dot start"></div>
                                                <div class="line"></div>
                                                <div class="dot end"></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <h5><?= date('H:i', strtotime($penerbangan['waktu_tiba'])) ?></h5>
                                        <small class="text-muted"><?= $penerbangan['kota_tujuan'] ?></small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-2 text-center">
                                <div class="mb-2">
                                    <span class="badge bg-<?= $penerbangan['kelas'] == 'Bisnis' ? 'warning' : 'success' ?>">
                                        <?= $penerbangan['kelas'] ?>
                                    </span>
                                </div>
                                <small class="text-muted"><?= $penerbangan['kursi_tersedia'] ?> kursi tersedia</small>
                            </div>
                            <div class="col-md-3 text-center">
                                <h4 class="text-hijau mb-2">Rp <?= number_format($penerbangan['harga'], 0, ',', '.') ?></h4>
                                <?php if(isset($_SESSION['user_id'])): ?>
                                    <a href="booking.php?id=<?= $penerbangan['id'] ?>&penumpang=<?= $penumpang ?>" 
                                       class="btn btn-hijau btn-sm">
                                        <i class="fas fa-shopping-cart me-1"></i>Pesan Sekarang
                                    </a>
                                <?php else: ?>
                                    <a href="login.php" class="btn btn-hijau btn-sm">
                                        <i class="fas fa-sign-in-alt me-1"></i>Login untuk Pesan
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <style>
    .flight-duration {
        position: relative;
        padding: 10px 0;
    }

    .flight-line {
        position: relative;
        height: 2px;
        background: #ddd;
        margin: 5px 0;
    }

    .dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        position: absolute;
        top: -3px;
    }

    .dot.start {
        background: var(--hijau-tua);
        left: 0;
    }

    .dot.end {
        background: var(--hijau-tua);
        right: 0;
    }

    .line {
        height: 2px;
        background: var(--hijau-tua);
        width: 100%;
    }
    </style>

    <?php include 'footer.php'; ?>
</body>
</html>