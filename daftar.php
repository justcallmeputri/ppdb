<?php
require_once 'config/koneksi.php';

$pesan_sukses = "";
$pesan_error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_lengkap  = mysqli_real_escape_string($conn, trim($_POST['nama_lengkap']));
    $nisn          = mysqli_real_escape_string($conn, trim($_POST['nisn']));
    $tempat_lahir  = mysqli_real_escape_string($conn, trim($_POST['tempat_lahir']));
    $tanggal_lahir = mysqli_real_escape_string($conn, trim($_POST['tanggal_lahir']));
    $jenis_kelamin = mysqli_real_escape_string($conn, trim($_POST['jenis_kelamin']));
    $alamat        = mysqli_real_escape_string($conn, trim($_POST['alamat']));
    $asal_sekolah  = mysqli_real_escape_string($conn, trim($_POST['asal_sekolah']));
    $no_hp         = mysqli_real_escape_string($conn, trim($_POST['no_hp']));
    $jurusan       = mysqli_real_escape_string($conn, trim($_POST['jurusan']));

    $cek_nisn = mysqli_query($conn, "SELECT nisn FROM pendaftaran WHERE nisn = '$nisn'");
    if (mysqli_num_rows($cek_nisn) > 0) {
        $pesan_error = "Pendaftaran gagal! NISN <strong>$nisn</strong> sudah terdaftar dalam sistem.";
    } else {
        $query = "INSERT INTO pendaftaran (nama_lengkap, nisn, tempat_lahir, tanggal_lahir, jenis_kelamin, alamat, asal_sekolah, no_hp, jurusan) 
                  VALUES ('$nama_lengkap', '$nisn', '$tempat_lahir', '$tanggal_lahir', '$jenis_kelamin', '$alamat', '$asal_sekolah', '$no_hp', '$jurusan')";
        
        if (mysqli_query($conn, $query)) {
            $pesan_sukses = "Pendaftaran berhasil! Data Anda telah tersimpan di sistem PPDB SMK PGRI 2 Ponorogo.";
        } else {
            $pesan_error = "Terjadi kesalahan sistem: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir Pendaftaran Online - PPDB SMK PGRI 2 Ponorogo</title>
    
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
            background-color: var(--light-bg);
            color: #1e293b;
            overflow-x: hidden;
        }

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

        .form-card {
            background: #ffffff;
            border-radius: 24px;
            box-shadow: 0 15px 35px rgba(15, 58, 109, 0.08);
            border: 1px solid #e2e8f0;
        }

        .form-header {
            background: linear-gradient(135deg, var(--primary-navy) 0%, var(--secondary-navy) 100%);
            color: #ffffff;
            padding: 35px 30px;
            border-radius: 24px 24px 0 0;
            text-align: center;
        }

        .form-control, .form-select {
            border-radius: 10px;
            padding: 12px 16px;
            border: 1px solid #cbd5e1;
            font-size: 0.95rem;
            transition: all 0.2s ease;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary-navy);
            box-shadow: 0 0 0 4px rgba(15, 58, 109, 0.1);
        }

        .form-label {
            font-weight: 600;
            color: #334155;
            margin-bottom: 8px;
            font-size: 0.9rem;
        }

        .btn-gold {
            background-color: var(--accent-gold);
            color: #fff;
            font-weight: 700;
            padding: 12px 30px;
            border-radius: 12px;
            border: none;
            transition: transform 0.2s, background-color 0.2s;
        }

        .btn-gold:hover {
            background-color: var(--accent-gold-hover);
            color: #fff;
            transform: translateY(-2px);
        }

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
                    <small class="text-muted fw-semibold" style="font-size: 0.75rem;">FORMULIR PPDB ONLINE</small>
                </div>
            </a>
            <div>
                <a href="index.php" class="btn btn-outline-primary btn-sm fw-semibold px-3 py-2 rounded-pill" onclick="return confirmNav()">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Beranda
                </a>
            </div>
        </div>
    </nav>

    <!-- Main Content Form -->
    <div class="container" style="margin-top: 110px; margin-bottom: 80px;">
        <div class="row justify-content-center">
            <div class="col-lg-9" data-aos="fade-up" data-aos-duration="800">
                
                <?php if (!empty($pesan_sukses)) : ?>
                    <div class="alert alert-success alert-dismissible fade show shadow-sm rounded-4 mb-4 p-4 border-0 border-start border-5 border-success" role="alert">
                        <div class="d-flex align-items-center gap-3">
                            <i class="bi bi-check-circle-fill text-success fs-2"></i>
                            <div>
                                <h5 class="fw-bold mb-1">Berhasil Terdaftar!</h5>
                                <p class="mb-2 small text-muted"><?= $pesan_sukses; ?></p>
                                <a href="index.php" class="btn btn-success btn-sm fw-semibold">Kembali ke Beranda</a>
                            </div>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <?php if (!empty($pesan_error)) : ?>
                    <div class="alert alert-danger alert-dismissible fade show shadow-sm rounded-4 mb-4 p-4 border-0 border-start border-5 border-danger" role="alert">
                        <div class="d-flex align-items-center gap-3">
                            <i class="bi bi-exclamation-triangle-fill text-danger fs-2"></i>
                            <div>
                                <h5 class="fw-bold mb-1">Pendaftaran Gagal</h5>
                                <p class="mb-0 small text-muted"><?= $pesan_error; ?></p>
                            </div>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <div class="form-card">
                    <div class="form-header">
                        <h3 class="fw-800 mb-2">FORMULIR PENDAFTARAN SISWA BARU</h3>
                        <p class="mb-0 text-white-55 small">Silakan isi data diri calon peserta didik dengan benar dan lengkap sesuai dokumen asli.</p>
                    </div>
                    
                    <div class="p-4 p-md-5">
                        <!-- Event onsubmit diterapkan pada form -->
                        <form id="formPendaftaran" action="" method="POST" class="needs-validation" novalidate onsubmit="return handleFormSubmit(event)">
                            
                            <h5 class="fw-bold text-primary mb-3 pb-2 border-bottom">
                                <i class="bi bi-person-badge me-2"></i> 1. Informasi Pribadi
                            </h5>

                            <div class="row g-3 mb-4">
                                <div class="col-md-12">
                                    <label for="nama_lengkap" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                    <!-- Event oninput & onkeyup pada nama lengkap -->
                                    <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" 
                                           placeholder="Contoh: Ahmad Fauzi" 
                                           oninput="handleInputNama(this)" 
                                           onkeyup="handleKeyUpNama(event)" 
                                           required>
                                    <div class="invalid-feedback">Nama lengkap wajib diisi.</div>
                                </div>

                                <div class="col-md-6">
                                    <label for="nisn" class="form-label">NISN (Nomor Induk Siswa Nasional) <span class="text-danger">*</span></label>
                                    <!-- Event oninput & onkeyup pada NISN -->
                                    <input type="text" class="form-control" id="nisn" name="nisn" 
                                           placeholder="10 digit NISN" maxlength="10" 
                                           oninput="handleInputNisn(this)" 
                                           onkeyup="handleKeyUpNisn(event)" 
                                           required>
                                    <small id="nisn-feedback" class="text-muted"></small>
                                    <div class="invalid-feedback">NISN wajib diisi (maksimal 10 karakter angka).</div>
                                </div>

                                <div class="col-md-6">
                                    <label for="jenis_kelamin" class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
                                    <!-- Event onchange pada dropdown jenis kelamin -->
                                    <select class="form-select" id="jenis_kelamin" name="jenis_kelamin" onchange="handleChangeJK(this)" required>
                                        <option value="" selected disabled>-- Pilih Jenis Kelamin --</option>
                                        <option value="Laki-laki">Laki-laki</option>
                                        <option value="Perempuan">Perempuan</option>
                                    </select>
                                    <div class="invalid-feedback">Pilih jenis kelamin terlebih dahulu.</div>
                                </div>

                                <div class="col-md-6">
                                    <label for="tempat_lahir" class="form-label">Tempat Lahir <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="tempat_lahir" name="tempat_lahir" placeholder="Contoh: Ponorogo" required>
                                    <div class="invalid-feedback">Tempat lahir wajib diisi.</div>
                                </div>

                                <div class="col-md-6">
                                    <label for="tanggal_lahir" class="form-label">Tanggal Lahir <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir" required>
                                    <div class="invalid-feedback">Tanggal lahir wajib diisi.</div>
                                </div>

                                <div class="col-md-12">
                                    <label for="alamat" class="form-label">Alamat Lengkap <span class="text-danger">*</span></label>
                                    <textarea class="form-control" id="alamat" name="alamat" rows="3" placeholder="Jl. Soekarno Hatta No. 12..." required></textarea>
                                    <div class="invalid-feedback">Alamat lengkap wajib diisi.</div>
                                </div>
                            </div>

                            <h5 class="fw-bold text-primary mb-3 pb-2 border-bottom pt-2">
                                <i class="bi bi-building me-2"></i> 2. Asal Sekolah & Kontak
                            </h5>

                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <label for="asal_sekolah" class="form-label">Asal Sekolah (SMP / MTs) <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="asal_sekolah" name="asal_sekolah" placeholder="Contoh: SMPN 1 Ponorogo" required>
                                    <div class="invalid-feedback">Asal sekolah wajib diisi.</div>
                                </div>

                                <div class="col-md-6">
                                    <label for="no_hp" class="form-label">Nomor HP / WhatsApp Aktif <span class="text-danger">*</span></label>
                                    <input type="tel" class="form-control" id="no_hp" name="no_hp" placeholder="Contoh: 081234567890" oninput="this.value=this.value.replace(/[^0-9]/g,'')" required>
                                    <div class="invalid-feedback">Nomor HP / WhatsApp wajib diisi angka.</div>
                                </div>
                            </div>

                            <h5 class="fw-bold text-primary mb-3 pb-2 border-bottom pt-2">
                                <i class="bi bi-mortarboard me-2"></i> 3. Kompetensi Keahlian
                            </h5>

                            <div class="row g-3 mb-4">
                                <div class="col-md-12">
                                    <label for="jurusan" class="form-label">Pilih Kompetensi Keahlian / Jurusan <span class="text-danger">*</span></label>
                                    <select class="form-select" id="jurusan" name="jurusan" onchange="handleChangeJurusan(this)" required>
                                        <option value="" selected disabled>-- Pilih Kompetensi Keahlian Pilihan Utama --</option>
                                        <option value="DKV">Desain Komunikasi Visual (DKV)</option>
                                        <option value="RPL">Rekayasa Perangkat Lunak (RPL)</option>
                                        <option value="TAB">Teknik Alat Berat (TAB)</option>
                                        <option value="TBKR">Teknik Bodi Kendaraan Ringan (TBKR)</option>
                                        <option value="TKR">Teknik Kendaraan Ringan (TKR)</option>
                                        <option value="TKJ">Teknik Komputer dan Jaringan (TKJ)</option>
                                        <option value="TP">Teknik Pemesinan (TP)</option>
                                        <option value="TPL">Teknik Pengelasan (TPL)</option>
                                        <option value="TSM">Teknik Sepeda Motor (TSM)</option>
                                    </select>
                                    <div class="invalid-feedback">Silakan pilih kompetensi keahlian.</div>
                                </div>
                            </div>

                            <div class="form-check mb-4">
                                <input class="form-check-input" type="checkbox" value="" id="invalidCheck" required>
                                <label class="form-check-label small text-muted" for="invalidCheck">
                                    Saya menyatakan bahwa data yang saya masukkan adalah benar sesuai ketentuan panitia PPDB.
                                </label>
                                <div class="invalid-feedback">Anda harus mencentang persetujuan sebelum mendaftar.</div>
                            </div>

                            <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                                <a href="index.php" class="text-decoration-none text-muted fw-semibold small" onclick="return confirmNav()">
                                    <i class="bi bi-arrow-left"></i> Batal / Kembali
                                </a>
                                <!-- Event onclick pada tombol submit -->
                                <button type="button" class="btn btn-gold px-4 py-3 shadow-sm" data-bs-toggle="modal" data-bs-target="#konfirmasiModal" onclick="prepareModalData()">
                                    <i class="bi bi-send-fill me-2"></i> Kirim Pendaftaran
                                </button>
                            </div>

                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Modal Konfirmasi -->
    <div class="modal fade" id="konfirmasiModal" tabindex="-1" aria-labelledby="konfirmasiModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
          <div class="modal-header bg-primary text-white rounded-top-4">
            <h5 class="modal-title fw-bold" id="konfirmasiModalLabel"><i class="bi bi-question-circle me-2"></i> Konfirmasi Data</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body p-4 text-center">
            <p class="mb-2">Apakah Anda yakin data diri dan pilihan jurusan sudah benar?</p>
            <div id="modal-summary" class="bg-light p-3 rounded-3 small text-start border mb-0"></div>
          </div>
          <div class="modal-footer bg-light rounded-bottom-4 border-0">
            <button type="button" class="btn btn-secondary px-3 rounded-pill" data-bs-dismiss="modal">Periksa Lagi</button>
            <button type="submit" form="formPendaftaran" class="btn btn-gold px-4 rounded-pill" onclick="triggerSubmit()">Ya, Kirim Data</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Footer -->
    <footer class="pt-4 pb-4">
        <div class="container text-center small">
            © <?= date('Y'); ?> Panitia PPDB SMK PGRI 2 Ponorogo. All Rights Reserved.
        </div>
    </footer>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <!-- Implementasi JavaScript Event Handling Lengkap -->
    <script>
        AOS.init({ once: true, offset: 60 });

        // 1. onclick handler contoh
        function confirmNav() {
            return confirm("Apakah Anda yakin ingin meninggalkan halaman pendaftaran?");
        }

        // 2. oninput handler untuk Nama Lengkap (Validasi real-time karakter)
        function handleInputNama(element) {
            // Memberikan notifikasi visual halus jika ada karakter angka
            if (/\d/.test(element.value)) {
                element.style.borderColor = 'orange';
            } else {
                element.style.borderColor = '#cbd5e1';
            }
        }

        // 3. onkeyup handler untuk Nama Lengkap (Mendeteksi tombol keyboard dilepas)
        function handleKeyUpNama(event) {
            console.log('Ketik Nama [onkeyup]: ' + event.target.value);
        }

        // 4. oninput handler untuk NISN (Memastikan hanya angka & max 10 digit)
        function handleInputNisn(element) {
            element.value = element.value.replace(/[^0-9]/g, '');
            const feedback = document.getElementById('nisn-feedback');
            const len = element.value.length;
            feedback.innerText = `Jumlah digit: ${len}/10`;
            if (len === 10) {
                feedback.className = "text-success fw-bold small";
                feedback.innerText = "NISN sudah pas 10 digit.";
            } else {
                feedback.className = "text-muted small";
            }
        }

        // 5. onkeyup handler untuk NISN
        function handleKeyUpNisn(event) {
            if (event.key === 'Enter') {
                event.preventDefault();
                document.getElementById('tempat_lahir').focus();
            }
        }

        // 6. onchange handler untuk Dropdown Jenis Kelamin & Jurusan
        function handleChangeJK(selectElem) {
            console.log('Jenis kelamin diubah [onchange]: ' + selectElem.value);
        }

        function handleChangeJurusan(selectElem) {
            console.log('Jurusan dipilih [onchange]: ' + selectElem.value);
        }

        // 7. onsubmit handler untuk Validasi Form utama
        function handleFormSubmit(event) {
            const form = document.getElementById('formPendaftaran');
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
                form.classList.add('was-validated');
                alert('Mohon lengkapi seluruh kolom formulir yang wajib diisi!');
                return false;
            }
            return true;
        }

        // Fungsi pembantu untuk modal ringkasan data sebelum dikirim
        function prepareModalData() {
            const nama = document.getElementById('nama_lengkap').value || '-';
            const nisn = document.getElementById('nisn').value || '-';
            const jurusan = document.getElementById('jurusan').value || '-';
            
            document.getElementById('modal-summary').innerHTML = `
                <strong>Nama:</strong> ${nama}<br>
                <strong>NISN:</strong> ${nisn}<br>
                <strong>Jurusan:</strong> ${jurusan}
            `;
        }

        function triggerSubmit() {
            const form = document.getElementById('formPendaftaran');
            if (form.checkValidity()) {
                form.submit();
            } else {
                form.classList.add('was-validated');
            }
        }
    </script>
</body>
</html>