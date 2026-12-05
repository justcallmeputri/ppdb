<?php
require_once 'config/koneksi.php';

$hasil_pencarian = null;
$pesan_error = "";
$nisn_input = "";

// Proses ketika tombol cari ditekan
if (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $nisn_input = mysqli_real_escape_string($conn, trim($_POST['nisn']));

    if (empty($nisn_input)) {
        $pesan_error = "Silakan masukkan Nomor Induk Siswa Nasional (NISN) terlebih dahulu.";
    } else {
        // Query mencari data berdasarkan NISN di tabel pendaftaran
        $query = mysqli_query($conn, "SELECT * FROM pendaftaran WHERE nisn = '$nisn_input'");
        
        if ($query && mysqli_num_rows($query) > 0) {
            $hasil_pencarian = mysqli_fetch_assoc($query);
        } else {
            $pesan_error = "Data pendaftaran dengan NISN <strong>$nisn_input</strong> tidak ditemukan. Pastikan NISN yang Anda masukkan sudah benar.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cek Status & Cetak Bukti - PPDB SMK PGRI 2 Ponorogo</title>
    
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <!-- AOS Animation CSS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>
        :root {
            --primary-navy: #0f3a6d;
            --secondary-navy: #184e8e;
            --accent-gold: #f59e0b;
            --accent-gold-hover: #d97706;
            --light-bg: #f4f7fb;
        }

        html, body {
            height: 100%;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--light-bg);
            color: #1e293b;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
        }

        .main-content {
            flex: 1;
        }

        /* Navbar */
        .navbar {
            background-color: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.05);
        }

        .navbar-brand {
            font-weight: 800;
            color: var(--primary-navy) !important;
            line-height: 1.2;
        }

        /* Search Card Styling */
        .search-card {
            background: #ffffff;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(15, 58, 109, 0.06);
            border: 1px solid #e2e8f0;
            overflow: hidden;
        }

        .search-header {
            background: linear-gradient(135deg, var(--primary-navy) 0%, var(--secondary-navy) 100%);
            color: #ffffff;
            padding: 28px 25px;
            text-align: center;
        }

        .form-control {
            border-radius: 12px;
            padding: 13px 18px;
            border: 1px solid #cbd5e1;
            font-size: 0.95rem;
            transition: all 0.2s ease;
        }

        .form-control:focus {
            border-color: var(--primary-navy);
            box-shadow: 0 0 0 4px rgba(15, 58, 109, 0.1);
        }

        .btn-gold {
            background-color: var(--accent-gold);
            color: #fff;
            font-weight: 700;
            padding: 13px 25px;
            border-radius: 12px;
            border: none;
            transition: transform 0.2s, background-color 0.2s;
        }

        .btn-gold:hover {
            background-color: var(--accent-gold-hover);
            color: #fff;
            transform: translateY(-2px);
        }

        /* Result Box Styling */
        .result-box {
            background: #ffffff;
            border-radius: 20px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.04);
            overflow: hidden;
        }

        .result-header {
            background-color: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            padding: 20px 25px;
        }

        .table-details th {
            width: 35%;
            color: #64748b;
            font-weight: 600;
            background-color: transparent !important;
            padding: 10px 15px;
        }

        .table-details td {
            color: #1e293b;
            font-weight: 600;
            padding: 10px 15px;
        }

        /* Footer Sticky Bottom */
        footer {
            background-color: #092547;
            color: #cbd5e1;
            padding: 20px 0;
            margin-top: auto;
        }

        /* ==========================================================
           PENGATURAN CETAK (PRINT MEDIA) - AGAR PAS DALAM 1 KERTAS
           ========================================================== */
        @media print {
            /* Sembunyikan elemen yang tidak perlu dicetak */
            .navbar, .search-card, footer, .btn-print-hide, .alert-info {
                display: none !important;
            }
            
            /* Atur ulang background dan ukuran container agar pas 1 halaman */
            body {
                background-color: #ffffff !important;
                color: #000000 !important;
                display: block;
                height: auto;
            }

            .main-content {
                padding: 0 !important;
                margin: 0 !important;
            }

            .container {
                max-width: 100% !important;
                padding: 0 !important;
                margin: 0 !important;
            }

            .col-lg-8 {
                width: 100% !important;
                flex: 0 0 100% !important;
            }

            /* Desain Kertas Bukti Cetak */
            .result-box {
                border: 2px solid #0f3a6d !important;
                box-shadow: none !important;
                border-radius: 0 !important;
                page-break-inside: avoid;
                margin: 0 auto;
                width: 100%;
            }

            .result-header {
                background-color: #0f3a6d !important;
                color: #ffffff !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .result-header h5, .result-header .badge {
                color: #ffffff !important;
            }

            .table-details th, .table-details td {
                padding: 8px 12px !important;
                font-size: 12pt;
                color: #000000 !important;
            }
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg fixed-top py-2 btn-print-hide">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="index.php">
                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 38px; height: 38px; background-color: var(--primary-navy) !important;">
                    <i class="bi bi-mortarboard-fill fs-6"></i>
                </div>
                <div>
                    <span class="d-block fs-6">SMK PGRI 2 PONOROGO</span>
                    <small class="text-muted fw-semibold" style="font-size: 0.7rem;">PORTAL CEK STATUS PPDB</small>
                </div>
            </a>
            <div>
                <a href="index.php" class="btn btn-outline-primary btn-sm fw-semibold px-3 py-2 rounded-pill">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Beranda
                </a>
            </div>
        </div>
    </nav>

    <!-- Main Content Wrapper -->
    <div class="main-content container" style="padding-top: 100px; padding-bottom: 50px;">
        <div class="row justify-content-center">
            <div class="col-lg-8" data-aos="fade-up" data-aos-duration="600">
                
                <!-- Card Pencarian -->
                <div class="search-card mb-4 btn-print-hide">
                    <div class="search-header">
                        <h4 class="fw-bold mb-1">Cek Status Pendaftaran</h4>
                        <p class="mb-0 text-white-50 small">Masukkan 10 digit NISN Anda untuk melihat status verifikasi dan bukti pendaftaran.</p>
                    </div>

                    <div class="p-4 p-md-4">
                        <form action="" method="POST" class="row g-3">
                            <div class="col-md-9">
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0 rounded-start-4 ps-3">
                                        <i class="bi bi-search text-muted"></i>
                                    </span>
                                    <input type="text" class="form-control border-start-0 rounded-end-4 ps-0" 
                                           id="nisn" name="nisn" placeholder="Contoh: 0081234567" 
                                           value="<?= htmlspecialchars($nisn_input); ?>" maxlength="10" required>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <button type="submit" class="btn btn-gold w-100 shadow-sm">
                                    Cari Data
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Notifikasi Error jika Data Tidak Ditemukan -->
                <?php if (!empty($pesan_error)) : ?>
                    <div class="alert alert-danger alert-dismissible fade show shadow-sm rounded-4 p-4 border-0 border-start border-5 border-danger mb-4 btn-print-hide" role="alert" data-aos="fade-up">
                        <div class="d-flex align-items-center gap-3">
                            <i class="bi bi-exclamation-triangle-fill text-danger fs-3"></i>
                            <div>
                                <h6 class="fw-bold mb-1">Data Tidak Ditemukan</h6>
                                <p class="mb-0 small text-muted"><?= $pesan_error; ?></p>
                            </div>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <!-- Hasil Pencarian Ditemukan -->
                <?php if ($hasil_pencarian) : ?>
                    <div class="result-box" data-aos="fade-up" data-aos-duration="600">
                        <div class="result-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <div>
                                <span class="badge bg-success-subtle text-dark fw-bold px-3 py-2 rounded-pill mb-1">
                                    <i class="bi bi-check-circle-fill me-1"></i> Data Terverifikasi Sah
                                </span>
                                <h5 class="fw-bold text-dark mb-0">BUKTI PENDAFTARAN SISWA BARU (PPDB)</h5>
                            </div>
                            <div class="btn-print-hide">
                                <button onclick="window.print()" class="btn btn-outline-primary btn-sm fw-semibold px-3 py-2 rounded-pill">
                                    <i class="bi bi-printer me-1"></i> Cetak Bukti / Label
                                </button>
                            </div>
                        </div>

                        <div class="p-4 p-md-4">
                            <div class="table-responsive">
                                <table class="table table-borderless table-details align-middle mb-0">
                                    <tr>
                                        <th>Nama Lengkap</th>
                                        <td>: <strong><?= htmlspecialchars($hasil_pencarian['nama_lengkap']); ?></strong></td>
                                    </tr>
                                    <tr>
                                        <th>Nomor NISN</th>
                                        <td>: <span class="text-primary font-monospace"><?= htmlspecialchars($hasil_pencarian['nisn']); ?></span></td>
                                    </tr>
                                    <tr>
                                        <th>Tempat, Tanggal Lahir</th>
                                        <td>: <?= htmlspecialchars($hasil_pencarian['tempat_lahir']); ?>, <?= date('d-m-Y', strtotime($hasil_pencarian['tanggal_lahir'])); ?></td>
                                    </tr>
                                    <tr>
                                        <th>Jenis Kelamin</th>
                                        <td>: <?= htmlspecialchars($hasil_pencarian['jenis_kelamin']); ?></td>
                                    </tr>
                                    <tr>
                                        <th>Asal Sekolah</th>
                                        <td>: <?= htmlspecialchars($hasil_pencarian['asal_sekolah']); ?></td>
                                    </tr>
                                    <tr>
                                        <th>Nomor HP / WhatsApp</th>
                                        <td>: <?= htmlspecialchars($hasil_pencarian['no_hp']); ?></td>
                                    </tr>
                                    <tr>
                                        <th>Kompetensi Keahlian</th>
                                        <td>: <span class="badge bg-primary px-3 py-2"><?= htmlspecialchars($hasil_pencarian['jurusan']); ?></span></td>
                                    </tr>
                                    <tr>
                                        <th>Alamat Lengkap</th>
                                        <td>: <?= htmlspecialchars($hasil_pencarian['alamat']); ?></td>
                                    </tr>
                                    <tr>
                                        <th>Waktu Pendaftaran</th>
                                        <td>: <span class="text-muted small"><?= htmlspecialchars($hasil_pencarian['tanggal_daftar']); ?></span></td>
                                    </tr>
                                </table>
                            </div>

                            <div class="alert alert-light border rounded-4 p-3 mt-4 small text-secondary d-flex align-items-center gap-3">
                                <i class="bi bi-info-circle-fill text-primary fs-4"></i>
                                <div>
                                    Simpan halaman ini atau klik tombol <strong>Cetak Bukti / Label</strong> untuk dibawa saat melakukan daftar ulang/verifikasi berkas di SMK PGRI 2 Ponorogo. Dokumen ini sah tercetak dari sistem.
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="btn-print-hide">
        <div class="container text-center small">
            © <?= date('Y'); ?> Panitia PPDB SMK PGRI 2 Ponorogo. All Rights Reserved.
        </div>
    </footer>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- AOS Animation JS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <!-- Inisialisasi AOS -->
    <script>
        AOS.init({
            once: true,
            offset: 40
        });
    </script>
</body>
</html>