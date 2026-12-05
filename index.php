<?php
require_once 'config/koneksi.php';

// Mengambil total pendaftar secara real-time dari tabel pendaftaran
$query_total = mysqli_query($conn, "SELECT COUNT(*) AS total FROM pendaftaran");
$data_total  = mysqli_fetch_assoc($query_total);
$total_pendaftar = $data_total['total'] ?? 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PPDB Online - SMK PGRI 2 Ponorogo</title>
    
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

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #ffffff;
            color: #1e293b;
            overflow-x: hidden;
        }

        /* Navbar Styling */
        .navbar {
            background-color: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
        }

        .navbar-brand {
            font-weight: 800;
            color: var(--primary-navy) !important;
            line-height: 1.2;
        }

        .nav-link {
            font-weight: 600;
            color: #334155 !important;
            margin: 0 8px;
            transition: color 0.2s;
        }

        .nav-link:hover, .nav-link.active {
            color: var(--primary-navy) !important;
        }

        .btn-gold {
            background-color: var(--accent-gold);
            color: #fff;
            font-weight: 700;
            border: none;
            transition: transform 0.2s, background-color 0.2s;
        }

        .btn-gold:hover {
            background-color: var(--accent-gold-hover);
            color: #fff;
            transform: translateY(-2px);
        }

        .btn-navy {
            background-color: var(--primary-navy);
            color: #fff;
            font-weight: 600;
            border: none;
            transition: transform 0.2s, background-color 0.2s;
        }

        .btn-navy:hover {
            background-color: var(--secondary-navy);
            color: #fff;
            transform: translateY(-2px);
        }

        /* Tambahan CSS Hover Card untuk 9 Jurusan */
        .hover-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border: 1px solid #e2e8f0 !important;
        }
        
        .hover-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(15, 58, 109, 0.1) !important;
        }

        /* Hero Section */
        .hero-section {
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            position: relative;
            padding: 110px 0 80px;
            overflow: hidden;
        }

        .hero-wave {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 120px;
            background: var(--primary-navy);
            clip-path: polygon(0 45%, 100% 0%, 100% 100%, 0% 100%);
            z-index: 1;
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .hero-title {
            font-weight: 800;
            color: var(--primary-navy);
            font-size: 2.75rem;
            line-height: 1.2;
        }

        .hero-img-wrapper {
            position: relative;
            z-index: 2;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(15, 58, 109, 0.2);
            border: 5px solid #ffffff;
        }

        /* Info PPDB Cards */
        .info-section {
            background-color: var(--primary-navy);
            padding: 40px 0 80px;
        }

        .info-wrapper-card {
            background: #ffffff;
            border-radius: 20px;
            padding: 35px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.12);
        }

        .sub-card {
            background: var(--light-bg);
            border-radius: 14px;
            padding: 22px;
            height: 100%;
            border: 1px solid #e2e8f0;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .sub-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(15, 58, 109, 0.08);
        }

        .sub-card-title {
            font-weight: 700;
            color: var(--primary-navy);
            font-size: 1.05rem;
            border-bottom: 2px solid #cbd5e1;
            padding-bottom: 10px;
            margin-bottom: 15px;
            text-align: center;
        }

        /* Step Circles */
        .step-badge {
            width: 34px;
            height: 34px;
            background-color: var(--primary-navy);
            color: #fff;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.9rem;
        }

        /* Jurusan Cards */
        .jurusan-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 25px 15px;
            text-align: center;
            height: 100%;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03);
        }

        .jurusan-card:hover {
            border-color: var(--primary-navy);
            transform: translateY(-7px);
            box-shadow: 0 12px 24px rgba(15, 58, 109, 0.12);
        }

        .jurusan-icon {
            width: 64px;
            height: 64px;
            background-color: #eff6ff;
            color: var(--primary-navy);
            border-radius: 16px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            margin-bottom: 15px;
            transition: all 0.3s ease;
        }

        .jurusan-card:hover .jurusan-icon {
            background-color: var(--primary-navy);
            color: #ffffff;
        }

        /* Footer */
        footer {
            background-color: #092547;
            color: #cbd5e1;
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg fixed-top py-3">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="index.php">
                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 42px; height: 42px; background-color: var(--primary-navy) !important;">
                    <i class="bi bi-mortarboard-fill fs-5"></i>
                </div>
                <div>
                    <span class="d-block fs-6">SMK PGRI 2 PONOROGO</span>
                    <small class="text-muted fw-semibold" style="font-size: 0.75rem;">PORTAL PPDB ONLINE</small>
                </div>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item"><a class="nav-link active" href="#beranda">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="#info-ppdb">Info PPDB</a></li>
                    <li class="nav-item"><a class="nav-link" href="#keunggulan">Keunggulan</a></li>
                    <li class="nav-item"><a class="nav-link" href="#jurusan">Kompetensi Keahlian</a></li>
                    <li class="nav-item"><a class="nav-link" href="#kontak">Kontak</a></li>
                </ul>
                <div class="d-flex gap-2">
                    <a href="cek_status.php" class="btn btn-outline-primary fw-semibold px-3">
                        <i class="bi bi-search me-1"></i> Cek Status
                    </a>
                    <a href="daftar.php" class="btn btn-gold px-4 shadow-sm">
                        Daftar Sekarang
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Bagian Informasi & Galeri Prestasi -->
<section class="py-5 bg-white mt-5">
    <div class="container py-4">
        <div class="row align-items-center g-5">
            
            <!-- Sisi Kiri: Teks Informasi / Keunggulan -->
            <div class="col-lg-6" data-aos="fade-right" data-aos-duration="800">
                <span class="badge bg-primary-subtle text-primary fw-bold px-3 py-2 rounded-pill mb-3">PRESTASI & UNGGULAN</span>
                <h2 class="fw-800 text-dark mb-4">Melahirkan Generasi Unggul, Kompeten, dan Berprestasi</h2>
                <p class="text-muted mb-4">
                    SMK PGRI 2 Ponorogo secara konsisten mendampingi siswa-siswi dalam mengembangkan potensi akademik maupun non-akademik, dibuktikan dengan berbagai raihan juara di tingkat regional hingga nasional.
                </p>
                <div class="row g-3">
                    <div class="col-sm-6">
                        <div class="d-flex align-items-center gap-3 p-3 rounded-3 bg-light border">
                            <i class="bi bi-trophy-fill text-warning fs-3"></i>
                            <div>
                                <h6 class="fw-bold mb-0">Juara Nasional</h6>
                                <small class="text-muted">Kompetensi Keahlian</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="d-flex align-items-center gap-3 p-3 rounded-3 bg-light border">
                            <i class="bi bi-patch-check-fill text-primary fs-3"></i>
                            <div>
                                <h6 class="fw-bold mb-0">100% Terserap</h6>
                                <small class="text-muted">Dunia Industri & Kerja</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sisi Kanan: Foto / Dokumentasi Prestasi (Simetris & Matching) -->
            <div class="col-lg-6" data-aos="fade-left" data-aos-duration="800">
                <div class="position-relative">
                    <!-- Efek background aksen dekoratif di belakang foto -->
                    <div class="position-absolute top-0 start-0 w-100 h-100 bg-primary rounded-4 transform-rotate shadow-sm" style="opacity: 0.1; transform: rotate(2deg);"></div>
                    
                    <!-- Wrapper Gambar Utama -->
                    <div class="position-relative rounded-4 overflow-hidden shadow-lg border border-3 border-white">
                        <img src="https://images.unsplash.com/photo-1567168544813-cc03465b4fa8?auto=format&fit=crop&w=900&q=80" 
                             alt="Prestasi Siswa SMK PGRI 2 Ponorogo" 
                             class="img-fluid w-100"
                             style="object-fit: cover; height: 380px;">
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

    <!-- Info PPDB Section -->
    <section id="info-ppdb" class="info-section">
        <div class="container">
            <div class="info-wrapper-card" data-aos="fade-up" data-aos-duration="800">
                <div class="text-center mb-4">
                    <h2 class="fw-800" style="color: var(--primary-navy); font-weight: 800;">INFORMASI PPDB</h2>
                    <p class="text-muted">Panduan lengkap pendaftaran calon peserta didik baru</p>
                </div>

                <div class="row g-4">
                    <!-- 1. Jalur Pendaftaran -->
                    <div class="col-md-6 col-lg-3">
                        <div class="sub-card">
                            <h5 class="sub-card-title">JALUR PENDAFTARAN</h5>
                            <div class="row g-3 text-center mt-1">
                                <div class="col-6">
                                    <div class="p-2 bg-white rounded-3 shadow-sm">
                                        <i class="bi bi-person-check fs-3 text-primary"></i>
                                        <p class="small fw-bold mb-0 mt-1">Jalur Reguler</p>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="p-2 bg-white rounded-3 shadow-sm">
                                        <i class="bi bi-trophy fs-3 text-warning"></i>
                                        <p class="small fw-bold mb-0 mt-1">Jalur Prestasi</p>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="p-2 bg-white rounded-3 shadow-sm">
                                        <i class="bi bi-heart-pulse fs-3 text-danger"></i>
                                        <p class="small fw-bold mb-0 mt-1">Jalur Afirmasi</p>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="p-2 bg-white rounded-3 shadow-sm">
                                        <i class="bi bi-people fs-3 text-success"></i>
                                        <p class="small fw-bold mb-0 mt-1">Keluarga PGRI</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 2. Syarat Daftar -->
                    <div class="col-md-6 col-lg-3">
                        <div class="sub-card">
                            <h5 class="sub-card-title">SYARAT DAFTAR</h5>
                            <ul class="list-unstyled mb-0 d-flex flex-column gap-2 small fw-medium">
                                <li><i class="bi bi-check-circle-fill text-success me-2"></i>Fotokopi Ijazah / SKL</li>
                                <li><i class="bi bi-check-circle-fill text-success me-2"></i>Fotokopi KK & Akta Lahir</li>
                                <li><i class="bi bi-check-circle-fill text-success me-2"></i>Pas Foto Ukuran 3x4</li>
                                <li><i class="bi bi-check-circle-fill text-success me-2"></i>Nomor Induk Siswa Nasional (NISN)</li>
                                <li><i class="bi bi-check-circle-fill text-success me-2"></i>Nomor HP / WhatsApp Aktif</li>
                            </ul>
                        </div>
                    </div>

                    <!-- 3. Alur PPDB -->
                    <div class="col-md-6 col-lg-3">
                        <div class="sub-card">
                            <h5 class="sub-card-title">ALUR PPDB ONLINE</h5>
                            <div class="d-flex justify-content-between align-items-center my-3 px-1">
                                <span class="step-badge">1</span>
                                <i class="bi bi-arrow-right text-muted"></i>
                                <span class="step-badge">2</span>
                                <i class="bi bi-arrow-right text-muted"></i>
                                <span class="step-badge">3</span>
                                <i class="bi bi-arrow-right text-muted"></i>
                                <span class="step-badge">4</span>
                            </div>
                            <ol class="small fw-medium ps-3 mb-0 text-secondary">
                                <li>Klik tombol <strong>Daftar Sekarang</strong></li>
                                <li>Isi biodata & pilih kompetensi keahlian</li>
                                <li>Validasi & simpan data pendaftaran</li>
                                <li>Cetak bukti pendaftaran</li>
                            </ol>
                        </div>
                    </div>

                    <!-- 4. Jadwal Gelombang -->
                    <div class="col-md-6 col-lg-3">
                        <div class="sub-card">
                            <h5 class="sub-card-title">JADWAL GELOMBANG</h5>
                            <div class="d-flex flex-column gap-2 small">
                                <div class="p-2 bg-white rounded-3 border-start border-4 border-primary">
                                    <span class="fw-bold d-block text-primary">Gelombang 1 (Inden)</span>
                                    <span class="text-muted">Januari – Maret 2026</span>
                                </div>
                                <div class="p-2 bg-white rounded-3 border-start border-4 border-warning">
                                    <span class="fw-bold d-block text-dark">Gelombang 2 (Reguler)</span>
                                    <span class="text-muted">April – Mei 2026</span>
                                </div>
                                <div class="p-2 bg-white rounded-3 border-start border-4 border-success">
                                    <span class="fw-bold d-block text-success">Gelombang 3</span>
                                    <span class="text-muted">Juni – Juli 2026</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Kenapa Memilih Kami -->
    <section id="keunggulan" class="py-5 bg-white">
        <div class="container py-4">
            <div class="text-center mb-5" data-aos="fade-up">
                <h2 class="fw-800" style="color: var(--primary-navy); font-weight: 800;">KENAPA SMK PGRI 2 PONOROGO?</h2>
                <p class="text-muted">Mencetak lulusan kompeten, berkarakter industri, dan berakhlak mulia</p>
            </div>
            <div class="row g-4 text-center">
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="p-4 rounded-4 bg-light h-100 border">
                        <i class="bi bi-award-fill text-warning display-4 mb-3"></i>
                        <h5 class="fw-bold">Terakreditasi A & Link Match</h5>
                        <p class="text-muted small mb-0">Kurikulum diselaraskan langsung dengan kebutuhan dunia usaha dan dunia industri (DUDI) nasional.</p>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="p-4 rounded-4 bg-light h-100 border">
                        <i class="bi bi-building-gear text-primary display-4 mb-3"></i>
                        <h5 class="fw-bold">Fasilitas Bengkel & Lab Lengkap</h5>
                        <p class="text-muted small mb-0">Dilengkapi peralatan praktik standar industri serta fasilitas asrama pondok pesantren yang nyaman.</p>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="p-4 rounded-4 bg-light h-100 border">
                        <i class="bi bi-briefcase-fill text-success display-4 mb-3"></i>
                        <h5 class="fw-bold">Penyaluran Kerja (BKK)</h5>
                        <p class="text-muted small mb-0">Bursa Kerja Khusus aktif menyalurkan lulusan ke berbagai perusahaan multinasional sebelum lulus.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Bagian Kompetensi Keahlian (9 Jurusan) -->
<section id="jurusan" class="py-5 bg-white">
    <div class="container py-4">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="badge bg-primary-subtle text-primary fw-bold px-3 py-2 rounded-pill mb-2">KOMPETENSI KEAHLIAN</span>
            <h2 class="fw-800 text-dark">Pilih Jurusan Sesuai Minat dan Bakat Masa Depanmu</h2>
            <p class="text-muted">SMK PGRI 2 Ponorogo menyediakan 9 program kejuruan unggulan yang didukung fasilitas industri modern.</p>
        </div>

        <div class="row g-4 justify-content-center">
            
            <!-- 1. DKV -->
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <div class="card h-100 border-0 shadow-sm rounded-4 p-4 hover-card transition-all">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="bg-light-primary text-primary rounded-3 p-3 d-flex align-items-center justify-content-center" style="width: 55px; height: 55px; background: #eef2f7;">
                            <i class="bi bi-palette-fill fs-4 text-primary"></i>
                        </div>
                        <span class="badge bg-primary-subtle text-primary fw-bold px-2 py-1">DKV</span>
                    </div>
                    <h5 class="fw-bold text-dark mb-2">Desain Komunikasi Visual</h5>
                    <p class="text-muted small mb-0">Desain grafis, ilustrasi digital, videografi, fotografi, dan media periklanan kreatif.</p>
                </div>
            </div>

            <!-- 2. RPL -->
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <div class="card h-100 border-0 shadow-sm rounded-4 p-4 hover-card transition-all">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="bg-light-primary text-primary rounded-3 p-3 d-flex align-items-center justify-content-center" style="width: 55px; height: 55px; background: #eef2f7;">
                            <i class="bi bi-code-slash fs-4 text-primary"></i>
                        </div>
                        <span class="badge bg-primary-subtle text-primary fw-bold px-2 py-1">RPL</span>
                    </div>
                    <h5 class="fw-bold text-dark mb-2">Rekayasa Perangkat Lunak</h5>
                    <p class="text-muted small mb-0">Pengembangan web, aplikasi mobile, UI/UX design, dan sistem manajemen basis data.</p>
                </div>
            </div>

            <!-- 3. TAB -->
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                <div class="card h-100 border-0 shadow-sm rounded-4 p-4 hover-card transition-all">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="bg-light-primary text-primary rounded-3 p-3 d-flex align-items-center justify-content-center" style="width: 55px; height: 55px; background: #eef2f7;">
                            <i class="bi bi-truck-front-fill fs-4 text-primary"></i>
                        </div>
                        <span class="badge bg-primary-subtle text-primary fw-bold px-2 py-1">TAB</span>
                    </div>
                    <h5 class="fw-bold text-dark mb-2">Teknik Alat Berat</h5>
                    <p class="text-muted small mb-0">Pemeliharaan sistem hidrolik, kelistrikan, dan mesin alat berat sektor pertambangan & industri.</p>
                </div>
            </div>

            <!-- 4. TBKR -->
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <div class="card h-100 border-0 shadow-sm rounded-4 p-4 hover-card transition-all">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="bg-light-primary text-primary rounded-3 p-3 d-flex align-items-center justify-content-center" style="width: 55px; height: 55px; background: #eef2f7;">
                            <i class="bi bi-car-front-fill fs-4 text-primary"></i>
                        </div>
                        <span class="badge bg-primary-subtle text-primary fw-bold px-2 py-1">TBKR</span>
                    </div>
                    <h5 class="fw-bold text-dark mb-2">Teknik Bodi Kendaraan Ringan</h5>
                    <p class="text-muted small mb-0">Perbaikan rangka, panel bodi, restorasi, dan teknik pengecatan kendaraan berstandar pabrik.</p>
                </div>
            </div>

            <!-- 5. TKR -->
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <div class="card h-100 border-0 shadow-sm rounded-4 p-4 hover-card transition-all">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="bg-light-primary text-primary rounded-3 p-3 d-flex align-items-center justify-content-center" style="width: 55px; height: 55px; background: #eef2f7;">
                            <i class="bi bi-gear-wide-connected fs-4 text-primary"></i>
                        </div>
                        <span class="badge bg-primary-subtle text-primary fw-bold px-2 py-1">TKR</span>
                    </div>
                    <h5 class="fw-bold text-dark mb-2">Teknik Kendaraan Ringan</h5>
                    <p class="text-muted small mb-0">Perawatan dan perbaikan sistem mekanik serta kelistrikan mesin mobil injeksi modern.</p>
                </div>
            </div>

            <!-- 6. TKJ -->
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                <div class="card h-100 border-0 shadow-sm rounded-4 p-4 hover-card transition-all">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="bg-light-primary text-primary rounded-3 p-3 d-flex align-items-center justify-content-center" style="width: 55px; height: 55px; background: #eef2f7;">
                            <i class="bi bi-hdd-network-fill fs-4 text-primary"></i>
                        </div>
                        <span class="badge bg-primary-subtle text-primary fw-bold px-2 py-1">TKJ</span>
                    </div>
                    <h5 class="fw-bold text-dark mb-2">Teknik Komputer dan Jaringan</h5>
                    <p class="text-muted small mb-0">Instalasi jaringan LAN/WAN/Fiber Optic, administrasi server, dan perbaikan perangkat komputer.</p>
                </div>
            </div>

            <!-- 7. TP -->
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <div class="card h-100 border-0 shadow-sm rounded-4 p-4 hover-card transition-all">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="bg-light-primary text-primary rounded-3 p-3 d-flex align-items-center justify-content-center" style="width: 55px; height: 55px; background: #eef2f7;">
                            <i class="bi bi-cpu-fill fs-4 text-primary"></i>
                        </div>
                        <span class="badge bg-primary-subtle text-primary fw-bold px-2 py-1">TP</span>
                    </div>
                    <h5 class="fw-bold text-dark mb-2">Teknik Pemesinan</h5>
                    <p class="text-muted small mb-0">Pengoperasian mesin bubut konvensional, frais (milling), dan pemrograman CNC industri.</p>
                </div>
            </div>

            <!-- 8. TPL -->
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <div class="card h-100 border-0 shadow-sm rounded-4 p-4 hover-card transition-all">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="bg-light-primary text-primary rounded-3 p-3 d-flex align-items-center justify-content-center" style="width: 55px; height: 55px; background: #eef2f7;">
                            <i class="bi bi-fire fs-4 text-primary"></i>
                        </div>
                        <span class="badge bg-primary-subtle text-primary fw-bold px-2 py-1">TPL</span>
                    </div>
                    <h5 class="fw-bold text-dark mb-2">Teknik Pengelasan</h5>
                    <p class="text-muted small mb-0">Keahlian teknik las SMAW, GMAW (MIG), GTAW (TIG), serta konstruksi logam bangunan & industri.</p>
                </div>
            </div>

            <!-- 9. TSM -->
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                <div class="card h-100 border-0 shadow-sm rounded-4 p-4 hover-card transition-all">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="bg-light-primary text-primary rounded-3 p-3 d-flex align-items-center justify-content-center" style="width: 55px; height: 55px; background: #eef2f7;">
                            <i class="bi bi-bicycle fs-4 text-primary"></i>
                        </div>
                        <span class="badge bg-primary-subtle text-primary fw-bold px-2 py-1">TSM</span>
                    </div>
                    <h5 class="fw-bold text-dark mb-2">Teknik Sepeda Motor</h5>
                    <p class="text-muted small mb-0">Teknologi injeksi bahan bakar, sistem kelistrikan, tune-up, dan servis sepeda motor modern.</p>
                </div>
            </div>

        </div>
    </div>
</section>

    <!-- Footer -->
    <footer id="kontak" class="pt-5 pb-4">
        <div class="container">
            <div class="row g-4 pb-4 border-bottom border-secondary">
                <div class="col-lg-5">
                    <h5 class="text-white fw-bold mb-3">SMK PGRI 2 PONOROGO</h5>
                    <p class="small">
                        <i class="bi bi-geo-alt-fill text-warning me-2"></i> Jl. Soekarno Hatta No. 12, Ponorogo, Jawa Timur
                    </p>
                    <p class="small">
                        <i class="bi bi-telephone-fill text-warning me-2"></i> (0352) 481234 / 0812-3456-7890
                    </p>
                    <p class="small mb-0">
                        <i class="bi bi-envelope-fill text-warning me-2"></i> ppdb@smkpgri2ponorogo.sch.id
                    </p>
                </div>
                <div class="col-lg-4">
                    <h6 class="text-white fw-bold mb-3">TAUTAN CEPAT</h6>
                    <ul class="list-unstyled small d-flex flex-column gap-2">
                        <li><a href="daftar.php" class="text-decoration-none text-light">Formulir Pendaftaran Online</a></li>
                        <li><a href="cek_status.php" class="text-decoration-none text-light">Cek Status & Cetak Bukti</a></li>
                        <li><a href="#info-ppdb" class="text-decoration-none text-light">Persyaratan & Jadwal</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 text-lg-end">
                    <h6 class="text-white fw-bold mb-3">IKUTI KAMI</h6>
                    <div class="d-flex gap-2 justify-content-lg-end">
                        <a href="#" class="btn btn-outline-light btn-sm rounded-circle"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="btn btn-outline-light btn-sm rounded-circle"><i class="bi bi-instagram"></i></a>
                        <a href="#" class="btn btn-outline-light btn-sm rounded-circle"><i class="bi bi-youtube"></i></a>
                    </div>
                </div>
            </div>
            <div class="text-center pt-3 small">
                © <?= date('Y'); ?> Panitia PPDB SMK PGRI 2 Ponorogo. All Rights Reserved.
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- AOS Animation JS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <!-- Custom JS untuk Animasi & Counter -->
    <script>
        // 1. Inisialisasi AOS (Animate On Scroll)
        AOS.init({
            once: true,
            offset: 60
        });

        // 2. Efek Shadow Navbar saat di-scroll
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 30) {
                navbar.classList.add('shadow');
            } else {
                navbar.classList.remove('shadow');
            }
        });

        // 3. Animasi Angka Counter Pendaftar
        document.addEventListener("DOMContentLoaded", () => {
            const counters = document.querySelectorAll('.counter');
            counters.forEach(counter => {
                const target = +counter.getAttribute('data-target');
                const duration = 1200; // 1.2 detik
                const increment = Math.max(1, Math.ceil(target / (duration / 30)));
                let current = 0;

                const updateCounter = () => {
                    current += increment;
                    if (current < target) {
                        counter.innerText = current;
                        setTimeout(updateCounter, 30);
                    } else {
                        counter.innerText = target;
                    }
                };

                if (target > 0) {
                    updateCounter();
                } else {
                    counter.innerText = 0;
                }
            });
        });
    </script>
</body>
</html>