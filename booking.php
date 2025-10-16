<?php
include 'header.php';
include 'database.php';
include 'Flight.php';
include 'booking.php';

// Cek apakah user sudah login
if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$database = new Database();
$db = $database->getConnection();
$flight = new Flight($db);
$booking = new Booking($db);

$pesan = "";
$flight_data = null;

// Cek parameter ID penerbangan
if(!isset($_GET['id']) || !isset($_GET['penumpang'])) {
    header("Location: search.php");
    exit;
}

$flight_id = $_GET['id'];
$jumlah_penumpang = $_GET['penumpang'];

// Ambil data penerbangan
$flight_data = $flight->getFlightById($flight_id);
if(!$flight_data) {
    header("Location: search.php");
    exit;
}

// Proses booking jika form disubmit
if($_POST) {
    $booking->user_id = $_SESSION['user_id'];
    $booking->flight_id = $flight_id;
    $booking->jumlah_penumpang = $jumlah_penumpang;
    $booking->total_harga = $flight_data['harga'] * $jumlah_penumpang;
    
    // Generate kode booking unik
    $booking->kode_booking = 'OA' . date('Ymd') . rand(1000, 9999);
    
    if($booking->create()) {
        // Redirect ke halaman pembayaran
        header("Location: payment.php?booking_id=" . $booking->id);
        exit;
    } else {
        $pesan = "Maaf, terjadi kesalahan saat memproses booking. Silakan coba lagi.";
    }
}
?>

<div class="container py-5">
    <div class="row">
        <!-- Detail Penerbangan -->
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-header bg-hijau-pastel">
                    <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Detail Penerbangan</h5>
                </div>
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-2 text-center">
                            <div class="bg-hijau-pastel rounded-circle p-3 d-inline-block">
                                <i class="fas fa-plane text-hijau fa-2x"></i>
                            </div>
                            <div class="mt-2">
                                <small class="text-muted"><?= $flight_data['kode_penerbangan'] ?></small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="row text-center">
                                <div class="col-5">
                                    <h5><?= date('H:i', strtotime($flight_data['waktu_berangkat'])) ?></h5>
                                    <small class="text-muted"><?= $flight_data['kota_asal'] ?></small>
                                    <br>
                                    <small class="text-muted"><?= date('d M Y', strtotime($flight_data['tanggal_berangkat'])) ?></small>
                                </div>
                                <div class="col-2">
                                    <div class="flight-duration">
                                        <small class="text-muted">
                                            <?php
                                            $waktu_berangkat = strtotime($flight_data['waktu_berangkat']);
                                            $waktu_tiba = strtotime($flight_data['waktu_tiba']);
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
                                <div class="col-5">
                                    <h5><?= date('H:i', strtotime($flight_data['waktu_tiba'])) ?></h5>
                                    <small class="text-muted"><?= $flight_data['kota_tujuan'] ?></small>
                                    <br>
                                    <small class="text-muted"><?= date('d M Y', strtotime($flight_data['tanggal_berangkat'])) ?></small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 text-center">
                            <span class="badge bg-<?= $flight_data['kelas'] == 'Bisnis' ? 'warning' : 'success' ?> fs-6">
                                <?= $flight_data['kelas'] ?>
                            </span>
                            <div class="mt-2">
                                <small class="text-muted"><?= $flight_data['kursi_tersedia'] ?> kursi tersedia</small>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Fasilitas -->
                    <div class="mt-4">
                        <h6>Fasilitas Penerbangan:</h6>
                        <div class="row">
                            <div class="col-md-6">
                                <ul class="list-unstyled">
                                    <li><i class="fas fa-suitcase text-hijau me-2"></i> Bagasi 20kg</li>
                                    <li><i class="fas fa-utensils text-hijau me-2"></i> Makanan & Minuman</li>
                                    <li><i class="fas fa-tv text-hijau me-2"></i> Hiburan Dalam Penerbangan</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <ul class="list-unstyled">
                                    <li><i class="fas fa-shield-alt text-hijau me-2"></i> Asuransi Perjalanan</li>
                                    <li><i class="fas fa-exchange-alt text-hijau me-2"></i> Kebijakan Refund Fleksibel</li>
                                    <li><i class="fas fa-wifi text-hijau me-2"></i> Wi-Fi Gratis</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Form Data Penumpang -->
            <div class="card">
                <div class="card-header bg-hijau-pastel">
                    <h5 class="mb-0"><i class="fas fa-users me-2"></i>Data Penumpang</h5>
                </div>
                <div class="card-body">
                    <?php if($pesan): ?>
                        <div class="alert alert-danger"><?= $pesan ?></div>
                    <?php endif; ?>

                    <form method="POST">
                        <?php for($i = 1; $i <= $jumlah_penumpang; $i++): ?>
                            <div class="penumpang-section mb-4 p-3 border rounded">
                                <h6 class="text-hijau">Penumpang <?= $i ?></h6>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Nama Lengkap</label>
                                        <input type="text" class="form-control" name="nama_penumpang[]" required 
                                               placeholder="Masukkan nama lengkap">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Nomor KTP / Paspor</label>
                                        <input type="text" class="form-control" name="no_ktp[]" required 
                                               placeholder="Masukkan nomor KTP atau paspor">
                                    </div>
                                </div>
                            </div>
                        <?php endfor; ?>

                        <div class="mt-4">
                            <button type="submit" class="btn btn-hijau btn-lg w-100 py-3">
                                <i class="fas fa-credit-card me-2"></i>LANJUT KE PEMBAYARAN
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Ringkasan Harga -->
        <div class="col-lg-4">
            <div class="card sticky-top" style="top: 100px;">
                <div class="card-header bg-hijau-pastel">
                    <h5 class="mb-0"><i class="fas fa-receipt me-2"></i>Ringkasan Harga</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Tiket (<?= $jumlah_penumpang ?> penumpang)</span>
                        <span>Rp <?= number_format($flight_data['harga'] * $jumlah_penumpang, 0, ',', '.') ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Biaya Layanan</span>
                        <span>Rp <?= number_format(25000 * $jumlah_penumpang, 0, ',', '.') ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Pajak Bandara</span>
                        <span>Rp <?= number_format(50000 * $jumlah_penumpang, 0, ',', '.') ?></span>
                    </div>
                    <hr>
                    <?php
                    $subtotal = $flight_data['harga'] * $jumlah_penumpang;
                    $biaya_layanan = 25000 * $jumlah_penumpang;
                    $pajak = 50000 * $jumlah_penumpang;
                    $total = $subtotal + $biaya_layanan + $pajak;
                    ?>
                    <div class="d-flex justify-content-between mb-3">
                        <strong>Total</strong>
                        <strong class="text-hijau fs-5">Rp <?= number_format($total, 0, ',', '.') ?></strong>
                    </div>
                    
                    <div class="alert alert-info small">
                        <i class="fas fa-info-circle me-2"></i>
                        Harga sudah termasuk semua pajak dan biaya layanan
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.penumpang-section {
    background-color: #f8f9fa;
    border: 1px solid #e9ecef !important;
}

.sticky-top {
    position: -webkit-sticky;
    position: sticky;
}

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