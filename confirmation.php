<?php
session_start();
include 'database.php';

// Cek login
if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if(!isset($_GET['booking_id'])) {
    header("Location: search.php");
    exit;
}

$booking_id = $_GET['booking_id'];

// Ambil data booking
$booking = $conn->prepare("
    SELECT b.*, f.*, u.nama_lengkap, u.email 
    FROM bookings b 
    JOIN flights f ON b.flight_id = f.id 
    JOIN users u ON b.user_id = u.id 
    WHERE b.id = ? AND b.user_id = ?
");
$booking->execute([$booking_id, $_SESSION['user_id']]);
$booking_data = $booking->fetch(PDO::FETCH_ASSOC);

if(!$booking_data) {
    header("Location: search.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi - Omadata Air</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="style.css" rel="stylesheet">
</head>
<body>
    <?php include 'header.php'; ?>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card border-success">
                    <div class="card-header bg-success text-white text-center">
                        <i class="fas fa-check-circle fa-3x mb-3"></i>
                        <h3 class="mb-0">Pembayaran Berhasil!</h3>
                    </div>
                    <div class="card-body text-center">
                        <h5 class="text-success mb-4">Terima kasih telah memesan dengan Omadata Air</h5>
                        
                        <div class="row mb-4">
                            <div class="col-md-6 mb-3">
                                <div class="card">
                                    <div class="card-body">
                                        <h6>Kode Booking</h6>
                                        <h4 class="text-hijau"><?= $booking_data['kode_booking'] ?></h4>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="card">
                                    <div class="card-body">
                                        <h6>Total</h6>
                                        <h4 class="text-hijau">Rp <?= number_format($booking_data['total_harga'], 0, ',', '.') ?></h4>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Detail Penerbangan -->
                        <div class="card mb-4">
                            <div class="card-body">
                                <h6 class="mb-3">Detail Penerbangan</h6>
                                <div class="row">
                                    <div class="col-md-4 mb-2">
                                        <strong>Rute</strong><br>
                                        <?= $booking_data['kota_asal'] ?> → <?= $booking_data['kota_tujuan'] ?>
                                    </div>
                                    <div class="col-md-4 mb-2">
                                        <strong>Tanggal</strong><br>
                                        <?= date('d M Y', strtotime($booking_data['tanggal_berangkat'])) ?>
                                    </div>
                                    <div class="col-md-4 mb-2">
                                        <strong>Waktu</strong><br>
                                        <?= date('H:i', strtotime($booking_data['waktu_berangkat'])) ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="alert alert-info text-start">
                            <h6><i class="fas fa-info-circle me-2"></i>Informasi:</h6>
                            <ul class="mb-0">
                                <li>E-ticket telah dikirim ke email: <strong><?= $booking_data['email'] ?></strong></li>
                                <li>Tiba di bandara minimal 2 jam sebelum keberangkatan</li>
                                <li>Bawa KTP/paspor asli</li>
                            </ul>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-center">
                            <a href="my-bookings.php" class="btn btn-hijau me-2">
                                <i class="fas fa-list me-2"></i>Lihat Tiket Saya
                            </a>
                            <button onclick="window.print()" class="btn btn-outline-success me-2">
                                <i class="fas fa-print me-2"></i>Cetak Tiket
                            </a>
                            <a href="home.php" class="btn btn-outline-secondary">
                                <i class="fas fa-home me-2"></i>Beranda
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include 'footer.php'; ?>
</body>
</html>