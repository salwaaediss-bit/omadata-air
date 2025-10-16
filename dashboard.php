<?php
session_start();
include '../database.php';

// Cek login admin
if(!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

// Ambil statistik
$total_penerbangan = $conn->query("SELECT COUNT(*) FROM flights")->fetchColumn();
$total_pemesanan = $conn->query("SELECT COUNT(*) FROM bookings")->fetchColumn();
$total_users = $conn->query("SELECT COUNT(*) FROM users")->fetchColumn();
$pendapatan = $conn->query("SELECT COALESCE(SUM(total_harga), 0) FROM bookings WHERE status = 'dibayar'")->fetchColumn();

// Data untuk chart (pemesanan 7 hari terakhir)
$chart_data = $conn->query("
    SELECT DATE(created_at) as tanggal, COUNT(*) as jumlah 
    FROM bookings 
    WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
    GROUP BY DATE(created_at)
    ORDER BY tanggal
")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Omadata Air</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
        .sidebar .nav-link i {
            width: 20px;
            text-align: center;
        }
        .stat-card {
            border-radius: 10px;
            border: none;
            transition: transform 0.3s;
        }
        .stat-card:hover {
            transform: translateY(-5px);
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <?php include 'sidebar.php'; ?>

            <!-- Main Content -->
            <div class="col-md-10 p-4">
                <!-- Header -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="fw-bold">
                        <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                    </h2>
                    <div class="text-muted">
                        Welcome, <strong><?= $_SESSION['admin_nama'] ?></strong>
                    </div>
                </div>

                <!-- Statistik Cards -->
                <div class="row g-4 mb-5">
                    <div class="col-md-3">
                        <div class="card stat-card bg-primary text-white">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="flex-grow-1">
                                        <h4 class="mb-0"><?= $total_penerbangan ?></h4>
                                        <small>Total Penerbangan</small>
                                    </div>
                                    <div class="flex-shrink-0">
                                        <i class="fas fa-plane fa-2x opacity-50"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card stat-card bg-success text-white">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="flex-grow-1">
                                        <h4 class="mb-0"><?= $total_pemesanan ?></h4>
                                        <small>Total Pemesanan</small>
                                    </div>
                                    <div class="flex-shrink-0">
                                        <i class="fas fa-ticket-alt fa-2x opacity-50"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card stat-card bg-warning text-dark">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="flex-grow-1">
                                        <h4 class="mb-0"><?= $total_users ?></h4>
                                        <small>Total Users</small>
                                    </div>
                                    <div class="flex-shrink-0">
                                        <i class="fas fa-users fa-2x opacity-50"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card stat-card bg-info text-white">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="flex-grow-1">
                                        <h4 class="mb-0">Rp <?= number_format($pendapatan, 0, ',', '.') ?></h4>
                                        <small>Total Pendapatan</small>
                                    </div>
                                    <div class="flex-shrink-0">
                                        <i class="fas fa-money-bill-wave fa-2x opacity-50"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Chart dan Data Terbaru -->
                <div class="row g-4">
                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-header bg-white">
                                <h5 class="mb-0">
                                    <i class="fas fa-chart-line me-2"></i>Pemesanan 7 Hari Terakhir
                                </h5>
                            </div>
                            <div class="card-body">
                                <canvas id="bookingChart" height="250"></canvas>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-header bg-white">
                                <h5 class="mb-0">
                                    <i class="fas fa-clock me-2"></i>Pemesanan Terbaru
                                </h5>
                            </div>
                            <div class="card-body">
                                <?php
                                $recent_bookings = $conn->query("
                                    SELECT b.kode_booking, u.nama_lengkap, f.kota_asal, f.kota_tujuan, b.status 
                                    FROM bookings b 
                                    JOIN users u ON b.user_id = u.id 
                                    JOIN flights f ON b.flight_id = f.id 
                                    ORDER BY b.created_at DESC 
                                    LIMIT 5
                                ")->fetchAll(PDO::FETCH_ASSOC);
                                
                                if(empty($recent_bookings)): ?>
                                    <p class="text-muted text-center">Belum ada pemesanan</p>
                                <?php else: ?>
                                    <?php foreach($recent_bookings as $booking): ?>
                                        <div class="border-bottom pb-2 mb-2">
                                            <div class="d-flex justify-content-between">
                                                <strong><?= $booking['kode_booking'] ?></strong>
                                                <span class="badge bg-<?= 
                                                    $booking['status'] == 'dibayar' ? 'success' : 
                                                    ($booking['status'] == 'menunggu_bayar' ? 'warning' : 'danger')
                                                ?>">
                                                    <?= $booking['status'] ?>
                                                </span>
                                            </div>
                                            <small class="text-muted">
                                                <?= $booking['nama_lengkap'] ?> - 
                                                <?= $booking['kota_asal'] ?> → <?= $booking['kota_tujuan'] ?>
                                            </small>
                                        </div>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
    // Chart.js
    const ctx = document.getElementById('bookingChart').getContext('2d');
    const bookingChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: [<?= implode(',', array_map(function($item) { 
                return "'" . date('d M', strtotime($item['tanggal'])) . "'"; 
            }, $chart_data)) ?>],
            datasets: [{
                label: 'Jumlah Pemesanan',
                data: [<?= implode(',', array_column($chart_data, 'jumlah')) ?>],
                borderColor: '#3498db',
                backgroundColor: 'rgba(52, 152, 219, 0.1)',
                borderWidth: 2,
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            }
        }
    });
    </script>
</body>
</html>