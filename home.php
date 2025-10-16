<?php 
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Omadata Air - Beranda</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        <?php include 'style.css'; ?>
    </style>
</head>
<body>
    <?php include 'header.php'; ?>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="display-4 fw-bold mb-4">
                        Terbang Nyaman dengan <span class="text-hijau">Omadata Air</span>
                    </h1>
                    <p class="lead mb-4">Pengalaman terbang terbaik ke berbagai destinasi impian Anda dengan pelayanan maksimal dan harga terjangkau.</p>
                </div>
                <div class="col-lg-6">
                    <div class="search-card">
                        <h4 class="mb-4">Cari Penerbangan</h4>
                        <form action="search.php" method="GET">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Kota Asal</label>
                                    <select class="form-select" name="asal" required>
                                        <option value="">Pilih Kota Asal</option>
                                        <option value="Jakarta">Jakarta</option>
                                        <option value="Singapore">Singapore</option>
                                        <option value="Kuala Lumpur">Kuala Lumpur</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Kota Tujuan</label>
                                    <select class="form-select" name="tujuan" required>
                                        <option value="">Pilih Kota Tujuan</option>
                                        <option value="Jakarta">Jakarta</option>
                                        <option value="Singapore">Singapore</option>
                                        <option value="Kuala Lumpur">Kuala Lumpur</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Tanggal Berangkat</label>
                                    <input type="date" class="form-control" name="tanggal" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Jumlah Penumpang</label>
                                    <select class="form-select" name="penumpang">
                                        <option value="1">1 Penumpang</option>
                                        <option value="2">2 Penumpang</option>
                                        <option value="3">3 Penumpang</option>
                                        <option value="4">4 Penumpang</option>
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
            </div>
        </div>
    </section>

    <!-- Promo Section -->
    <section class="py-5">
        <div class="container">
            <h2 class="text-center mb-5 fw-bold">Promo Spesial</h2>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card promo-card">
                        <img src="singapur.jpg" class="card-img-top" alt="Promo 1">
                        <div class="card-body">
                            <h5 class="card-title">Diskon 20% Singapore</h5>
                            <p class="card-text">Nikmati diskon khusus untuk penerbangan ke Singapore</p>
                            <span class="badge bg-success">Berlaku hingga 31 Des</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card promo-card">
                        <img src="keluarga.jpg" class="card-img-top" alt="Promo 2">
                        <div class="card-body">
                            <h5 class="card-title">Paket Keluarga</h5>
                            <p class="card-text">Hemat lebih dengan paket khusus keluarga</p>
                            <span class="badge bg-success">Minimal 3 orang</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card promo-card">
                        <img src="early.jpg" class="card-img-top" alt="Promo 3">
                        <div class="card-body">
                            <h5 class="card-title">Early Bird</h5>
                            <p class="card-text">Pesan 30 hari sebelumnya dapat potongan 25%</p>
                            <span class="badge bg-success">Segera pesan</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Artikel Section -->
<section class="py-5 bg-light">
  <div class="container">
    <h2 class="text-center mb-5 fw-bold">Inspirasi Perjalanan</h2>
    <div class="row g-4">
      
      <div class="col-md-4 d-flex">
        <div class="card article-card flex-fill shadow-sm border-0">
          <img src="5.jpg" class="card-img-top" alt="Artikel 1">
          <div class="card-body d-flex flex-column">
            <h5 class="card-title">5 Tempat Wisata Terbaik di Singapore</h5>
            <p class="card-text flex-grow-1">Jelajahi keindahan Singapore dengan destinasi wajib dikunjungi...</p>
            <a href="#" class="btn btn-outline-success mt-auto">Baca Selengkapnya</a>
          </div>
        </div>
      </div>

      <div class="col-md-4 d-flex">
        <div class="card article-card flex-fill shadow-sm border-0">
          <img src="koper.jpg" class="card-img-top" alt="Artikel 2">
          <div class="card-body d-flex flex-column">
            <h5 class="card-title">Tips Packing Efisien untuk Perjalanan</h5>
            <p class="card-text flex-grow-1">Cara packing yang smart dan efisien untuk perjalanan Anda...</p>
            <a href="#" class="btn btn-outline-success mt-auto">Baca Selengkapnya</a>
          </div>
        </div>
      </div>

      <div class="col-md-4 d-flex">
        <div class="card article-card flex-fill shadow-sm border-0">
          <img src="kuala lumpur.jpg" class="card-img-top" alt="Artikel 3">
          <div class="card-body d-flex flex-column">
            <h5 class="card-title">Kuliner Street Food Kuala Lumpur</h5>
            <p class="card-text flex-grow-1">Jelajahi kuliner legendaris di jalanan Kuala Lumpur...</p>
            <a href="#" class="btn btn-outline-success mt-auto">Baca Selengkapnya</a>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>


    <?php include 'footer.php'; ?>
</body>
</html>