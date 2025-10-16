<?php
session_start();
include 'database.php';

// Cek login
if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Ambil riwayat booking user
$bookings = $conn->prepare("
    SELECT b.*, f.kota_asal, f.kota_tujuan, f.tanggal_berangkat, f.waktu_berangkat 
    FROM bookings b 
    JOIN flights f ON b.flight_id = f.id 
    WHERE b.user_id = ? 
    ORDER BY b.created_at DESC
");
$bookings->execute([$_SESSION['user_id']]);
$bookings_data = $bookings->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tiket Saya - Omadata Air</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="style.css" rel="stylesheet">
</head>
<body>
    <?php include 'header.php'; ?>

    <div class="container py-5">
        <h2 class="mb-4"><i class="fas fa-ticket-alt me-2"></i>Tiket Saya</h2>

        <?php if(empty($bookings_data)): ?>
            <div class="card">
                <div class="card-body text-center py-5">
                    <i class="fas fa-ticket-alt fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">Belum ada tiket</h5>
                    <p class="text-muted">Anda belum melakukan pemesanan tiket penerbangan.</p>
                    <a href="search.php" class="btn btn-hijau">Cari Penerbangan</a>
                </div>
            </div>
        <?php else: ?>
            <?php foreach($bookings_data as $booking): ?>
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-md-3">
                                <div class="d-flex align-items-center">
                                    <div class="bg-hijau-pastel rounded-circle p-3 me-3">
                                        <i class="fas fa-plane text-hijau fa-2x"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-1">Omadata Air</h6>
                                        <small class="text-muted"><?= $booking['kode_booking'] ?></small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <small class="text-muted">Rute</small>
                                <h6><?= $booking['kota_asal'] ?> → <?= $booking['kota_tujuan'] ?></h6>
                            </div>
                            <div class="col-md-2">
                                <small class="text-muted">Tanggal</small>
                                <h6><?= date('d M Y', strtotime($booking['tanggal_berangkat'])) ?></h6>
                            </div>
                            <div class="col-md-2">
                                <small class="text-muted">Status</small>
                                <span class="badge bg-<?= 
                                    $booking['status'] == 'dibayar' ? 'success' : 
                                    ($booking['status'] == 'menunggu_bayar' ? 'warning' : 'danger') 
                                ?>">
                                    <?= $booking['status'] ?>
                                </span>
                            </div>
                            <div class="col-md-2 text-end">
                                <a href="booking-detail.php?id=<?= $booking['id'] ?>" class="btn btn-outline-success btn-sm">
                                    Lihat Detail
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <?php include 'footer.php'; ?>
</body>
</html>