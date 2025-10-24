<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Serenwita - Ruang Curhat Mahasiswi</title>

    <!-- Font & Bootstrap -->
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@300..700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Terapkan tema sebelum render -->
    <script>
      (function() {
        const savedTheme = localStorage.getItem('theme') || 'light';
        document.documentElement.setAttribute('data-bs-theme', savedTheme);
      })();
    </script>

    <style>
        :root {
            --bs-primary: #f472b6;       
            --bs-secondary: #fce7f3;     
            --bs-light-bg: #fff0f5;      
            --bs-dark-bg: #1b0d13;       
            --bs-dark-card: #2a1821;     
        }

        body {
            font-family: 'Fredoka', sans-serif;
            background-color: var(--bs-light-bg);
            transition: all 0.4s ease;
        }

        .navbar {
            background-color: #fff;
            box-shadow: 0 4px 10px rgba(244, 114, 182, 0.1);
        }

        .navbar-brand {
            color: var(--bs-primary);
            font-weight: 700;
        }

        .navbar-brand i.bi-heart-fill {
            color: var(--bs-primary) !important;
        }

        .hero-section {
            background-color: var(--bs-light-bg);
            padding: 80px 0;
        }

        .hero-section h1 {
            color: var(--bs-primary);
            font-weight: 700;
        }

        .btn-primary {
            background-color: var(--bs-primary);
            border: none;
        }

        .btn-primary:hover {
            background-color: #ec4899;
        }

        .feature-card {
            border-radius: 20px;
            border: 1px solid rgba(244, 114, 182, 0.2);
            background-color: #fff;
            transition: all 0.3s ease;
        }

        .feature-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 10px 25px rgba(244, 114, 182, 0.25);
        }

        .team-profile-img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            border: 4px solid var(--bs-primary);
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .team-profile-img:hover {
            transform: scale(1.05);
        }

        footer {
            background-color: var(--bs-secondary);
        }

        [data-bs-theme="dark"] body {
            background-color: var(--bs-dark-bg);
            color: #f8f9fa;
        }

        [data-bs-theme="dark"] .navbar {
            background-color: var(--bs-dark-card);
            box-shadow: 0 3px 8px rgba(0,0,0,0.4);
        }

        [data-bs-theme="dark"] .hero-section {
            background-color: var(--bs-dark-card);
            color: #fff;
        }

        [data-bs-theme="dark"] .feature-card {
            background-color: var(--bs-dark-card);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        [data-bs-theme="dark"] footer {
            background-color: #24151d;
        }

        [data-bs-theme="dark"] .btn-primary {
            background-color: #f472b6;
        }

        [data-bs-theme="dark"] .btn-outline-secondary {
            border-color: #f9a8d4;
            color: #f9a8d4;
        }

        [data-bs-theme="dark"] .btn-outline-secondary:hover {
            background-color: #f472b6;
            color: #fff;
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">Serenwita <i class="bi bi-heart-fill"></i></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link" href="#tentang">Tentang</a></li>
                    <li class="nav-item"><a class="nav-link" href="#fitur">Fitur</a></li>
                    <li class="nav-item"><a class="nav-link" href="#tim">Tim</a></li>
                    <li class="nav-item ms-lg-3">
                        <div class="form-check form-switch d-flex align-items-center">
                            <i id="theme-icon" class="bi bi-moon-fill me-2 text-secondary"></i>
                            <input class="form-check-input" type="checkbox" id="darkModeToggle">
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <header id="tentang" class="hero-section text-center">
        <div class="container">
            <h1 class="mb-3">Serenwita: Pelukan Virtual untuk Jiwamu 💕</h1>
            <p class="lead mb-5 text-muted">
                Serenwita adalah tempat aman buat semua mahasiswi. Curhat, nangis, atau sekadar butuh didengar — kami di sini buatmu.
            </p>
            <a href="<?= base_url('/curhat'); ?>" class="btn btn-primary btn-lg me-2 shadow">Mulai Curhat (Rahasia!)</a>
            <a href="#fitur" class="btn btn-outline-secondary btn-lg">Lihat Fitur Gemas</a>
        </div>
    </header>

    <!-- Feature Section -->
    <section id="fitur" class="py-5" style="background-color: var(--bs-secondary);">
        <div class="container">
            <h2 class="text-center mb-5 fw-bold">🌷 Fitur-Fitur Spesial Serenwita</h2>
            <div class="row g-4 justify-content-center">
                <div class="col-md-6 col-lg-4">
                    <div class="feature-card p-4 text-center">
                        <i class="bi bi-chat-heart text-primary fs-1 mb-3"></i>
                        <h5 class="fw-bold">Curhat Super Anonim</h5>
                        <p class="text-muted">100% rahasia. Tulis isi hatimu tanpa takut dihakimi 💌</p>
                        <a href="<?= base_url('/curhat'); ?>" class="btn btn-sm btn-primary mt-2">Tulis Sekarang</a>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="feature-card p-4 text-center">
                        <i class="bi bi-balloon-heart text-info fs-1 mb-3"></i>
                        <h5 class="fw-bold">Motivasi Harian</h5>
                        <p class="text-muted">Afirmasi manis dan kata semangat buat hari-harimu 🌸</p>
                        <a href="<?= base_url('/motivasi'); ?>" class="btn btn-sm btn-outline-info mt-2">Lihat Kutipan</a>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="feature-card p-4 text-center">
                        <i class="bi bi-life-preserver text-danger fs-1 mb-3"></i>
                        <h5 class="fw-bold">Kontak Darurat</h5>
                        <p class="text-muted">Akses cepat ke bantuan profesional saat butuh pertolongan ❤️‍🩹</p>
                        <a href="#" onclick="kirimPesanDarurat()" class="btn btn-sm btn-outline-danger mt-2">Hubungi Sekarang</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Tim Section -->
    <section id="tim" class="py-5">
        <div class="container text-center">
            <h2 class="fw-bold mb-4">💗 Tim Pengurus Kecil Serenwita</h2>
            <div class="row g-4 justify-content-center">
                <div class="col-md-4 col-lg-3">
                    <div class="feature-card p-3">
                        <img src="https://placehold.co/150x150/f472b6/ffffff?text=A" class="team-profile-img mb-3">
                        <h6 class="fw-bold mb-0">Amanda Siregar</h6>
                        <small class="text-primary">Founder</small>
                        <p class="text-muted small mt-2">Mahasiswi Psikologi yang suka dengerin cerita orang 💬</p>
                    </div>
                </div>
                <div class="col-md-4 col-lg-3">
                    <div class="feature-card p-3">
                        <img src="https://placehold.co/150x150/f9a8d4/ffffff?text=B" class="team-profile-img mb-3">
                        <h6 class="fw-bold mb-0">Bunga Citra</h6>
                        <small class="text-info">Curator Motivasi</small>
                        <p class="text-muted small mt-2">Penyusun kutipan penyemangat setiap hari 🌷</p>
                    </div>
                </div>
                <div class="col-md-4 col-lg-3">
                    <div class="feature-card p-3">
                        <img src="https://placehold.co/150x150/fce7f3/f472b6?text=C" class="team-profile-img mb-3">
                        <h6 class="fw-bold mb-0">Cinta Dewi</h6>
                        <small class="text-danger">Admin Teknis</small>
                        <p class="text-muted small mt-2">Menjaga agar Serenwita selalu aman dan nyaman 💻</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="py-4 text-center border-top">
        <p class="mb-1 fw-medium">&copy; 2025 Serenwita 💕 <span class="text-primary fw-bold">#SuaramuDidengar</span></p>
        <small class="text-muted">Dibangun dengan sepenuh hati & warna pink lembut</small>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const toggle = document.getElementById('darkModeToggle');
            const html = document.documentElement;
            const icon = document.getElementById('theme-icon');

            function applyTheme() {
                const mode = localStorage.getItem('theme') || 'light';
                html.setAttribute('data-bs-theme', mode);
                toggle.checked = mode === 'dark';
                icon.className = mode === 'dark'
                    ? 'bi bi-sun-fill text-warning me-2'
                    : 'bi bi-moon-fill text-secondary me-2';
            }

            toggle.addEventListener('change', () => {
                const mode = toggle.checked ? 'dark' : 'light';
                localStorage.setItem('theme', mode);
                applyTheme();
            });

            applyTheme();
        });

        // ✅ FIX emoji WhatsApp tidak rusak
        function kirimPesanDarurat() {
            const nomor = "6285723939802"; // Ganti dengan nomor darurat
            const pesan = "Halo aku butuh bantuan darurat 🚨";
            const parts = pesan.split("🚨");
            const teksEncoded = encodeURIComponent(parts[0].trim());
            const finalText = teksEncoded + "%20🚨";
            const url = `https://wa.me/${nomor}?text=${finalText}`;
            window.open(url, "_blank");
        }
    </script>

</body>
</html>
