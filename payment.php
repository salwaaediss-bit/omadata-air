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
    SELECT b.*, f.kota_asal, f.kota_tujuan, f.tanggal_berangkat 
    FROM bookings b 
    JOIN flights f ON b.flight_id = f.id 
    WHERE b.id = ? AND b.user_id = ?
");
$booking->execute([$booking_id, $_SESSION['user_id']]);
$booking_data = $booking->fetch(PDO::FETCH_ASSOC);

if(!$booking_data) {
    header("Location: search.php");
    exit;
}

// Proses pembayaran
if($_POST) {
    $metode_bayar = $_POST['metode_bayar'];
    
    // Simpan pembayaran
    $payment = $conn->prepare("INSERT INTO payments (booking_id, metode_bayar, status) VALUES (?, ?, 'sukses')");
    $payment->execute([$booking_id, $metode_bayar]);
    
    // Update status booking
    $update_booking = $conn->prepare("UPDATE bookings SET status = 'dibayar' WHERE id = ?");
    $update_booking->execute([$booking_id]);
    
    header("Location: confirmation.php?booking_id=" . $booking_id);
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran - Omadata Air</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="style.css" rel="stylesheet">
</head>
<body>
    <?php include 'header.php'; ?>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header bg-hijau-pastel">
                        <h4 class="mb-0"><i class="fas fa-credit-card me-2"></i>Pembayaran</h4>
                    </div>
                    <div class="card-body">
                        <!-- Info Booking -->
                        <div class="alert alert-info">
                            <strong>Kode Booking:</strong> <?= $booking_data['kode_booking'] ?><br>
                            <strong>Rute:</strong> <?= $booking_data['kota_asal'] ?> → <?= $booking_data['kota_tujuan'] ?><br>
                            <strong>Tanggal:</strong> <?= date('d M Y', strtotime($booking_data['tanggal_berangkat'])) ?>
                        </div>

                        <form method="POST">
                            <h5 class="mb-3">Pilih Metode Pembayaran</h5>
                            
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="radio" name="metode_bayar" value="transfer_bank" checked>
                                <label class="form-check-label">
                                    <i class="fas fa-university me-2"></i>Transfer Bank
                                </label>
                            </div>
                            
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="radio" name="metode_bayar" value="e_wallet">
                                <label class="form-check-label">
                                    <i class="fas fa-wallet me-2"></i>E-Wallet
                                </label>
                            </div>
                            
                            <div class="form-check mb-4">
                                <input class="form-check-input" type="radio" name="metode_bayar" value="kartu_kredit">
                                <label class="form-check-label">
                                    <i class="fas fa-credit-card me-2"></i>Kartu Kredit
                                </label>
                            </div>

                            <!-- Total -->
                            <div class="card bg-light">
                                <div class="card-body text-center">
                                    <h5>Total Pembayaran</h5>
                                    <h3 class="text-hijau">Rp <?= number_format($booking_data['total_harga'], 0, ',', '.') ?></h3>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-hijau btn-lg w-100 py-3 mt-4">
                                <i class="fas fa-lock me-2"></i>KONFIRMASI PEMBAYARAN
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include 'footer.php'; ?>
</body>
</html>