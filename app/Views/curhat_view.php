<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
  <script>
    // Terapkan tema SEBELUM halaman dirender supaya tidak flicker
    (function() {
      const savedTheme = localStorage.getItem('theme') || 'light';
      document.documentElement.setAttribute('data-bs-theme', savedTheme);
    })();
  </script>

  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Curhatan Mahasiswi - Serenwita</title>

  <!-- Font & Bootstrap -->
  <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@300..700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="https://cdn.datatables.net/2.3.4/css/dataTables.dataTables.min.css">

  <style>
    :root {
      --pink-primary: #f472b6;
      --pink-light: #fce7f3;
      --pink-bg: #fff0f5;
      --dark-bg: #2b1b27;
      --dark-card: #3a2434;
      --dark-text: #f8d7e6;
      --dark-subtext: #c8a5b8;
    }

    body {
      font-family: 'Fredoka', sans-serif;
      background-color: var(--pink-bg);
      transition: background-color 0.4s ease, color 0.4s ease;
    }

    [data-bs-theme="dark"] body {
      background-color: var(--dark-bg);
      color: var(--dark-text);
    }

    /* Navbar */
    .navbar {
      background-color: #fff;
      box-shadow: 0 4px 10px rgba(244, 114, 182, 0.15);
    }
    [data-bs-theme="dark"] .navbar {
      background-color: var(--dark-card);
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
    }

    .navbar-brand {
      color: var(--pink-primary);
      font-weight: 700;
    }

    h2 {
      color: var(--pink-primary);
      font-weight: 700;
    }

    /* Tombol utama */
    .pink-btn {
      background-color: var(--pink-primary);
      border: none;
      color: #fff;
      font-weight: 600;
      border-radius: 50px;
      padding: 10px 22px;
      transition: 0.3s ease;
    }
    .pink-btn:hover {
      background-color: #e11d74;
      transform: translateY(-2px);
    }

    footer {
      background-color: var(--pink-light);
    }
    [data-bs-theme="dark"] footer {
      background-color: var(--dark-card);
    }

    /* DataTable styling */
    table.dataTable {
      background-color: #fff;
      border-radius: 15px;
      overflow: hidden;
      box-shadow: 0 4px 15px rgba(244, 114, 182, 0.15);
    }

    [data-bs-theme="dark"] table.dataTable {
      background-color: var(--dark-card);
      color: var(--dark-text);
    }

    [data-bs-theme="dark"] table.dataTable thead {
      background-color: #3c202b !important;
    }

    .dataTables_wrapper .dataTables_filter input {
      border-radius: 10px;
      border: 1px solid #f9a8d4;
      padding: 5px 10px;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button.current {
      background: var(--pink-primary) !important;
      color: #fff !important;
      border: none !important;
      border-radius: 8px;
    }

    .alert-success {
      background-color: #fce7f3;
      color: #9d174d;
      border: none;
      border-radius: 15px;
      font-weight: 500;
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg sticky-top">
  <div class="container">
    <a class="navbar-brand" href="<?= base_url('/dashboard'); ?>">Serenwita <i class="bi bi-heart-fill"></i></a>
    <a href="<?= base_url('/dashboard'); ?>" class="pink-btn"><i class="bi bi-arrow-left"></i> Kembali</a>
  </div>
</nav>

<!-- Konten -->
<div class="container my-5">
  <h2 class="text-center mb-4">💌 Curhatan Mahasiswi Serenwita</h2>

  <?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success text-center">
      <?= session()->getFlashdata('success'); ?>
    </div>
  <?php endif; ?>

  <?php if (empty($curhat)): ?>
    <div class="alert alert-info text-center">Belum ada curhatan, yuk jadi yang pertama curhat! 💖</div>
  <?php else: ?>
    <div class="table-responsive">
      <table id="curhatTable" class="display table align-middle w-100">
        <thead>
          <tr>
            <th>No</th>
            <th>Tanggal & Waktu</th>
            <th>Isi Curhatan</th>
          </tr>
        </thead>
        <tbody>
          <?php $no = 1; foreach ($curhat as $c): ?>
          <tr>
            <td><?= $no++; ?></td>
            <td><?= date('d M Y, H:i', strtotime($c['TANGGAL_WAKTU'])); ?></td>
            <td><?= nl2br(htmlspecialchars($c['ISI'])); ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>

  <div class="text-center mt-5">
    <button class="pink-btn px-4" data-bs-toggle="modal" data-bs-target="#curhatModal"">
      <i class="bi bi-pencil-square"></i> Tulis Curhatan
    </button>
  </div>
</div>

<!-- Modal -->
<div class="modal fade" id="curhatModal" tabindex="-1" aria-labelledby="curhatModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
      <div class="modal-header" style="background-color: #fce7f3; border-top-left-radius: 20px; border-top-right-radius: 20px;">
        <h5 class="modal-title fw-bold" id="curhatModalLabel">💌 Tulis Curhatanmu</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <form action="<?= base_url('/curhat/tambah'); ?>" method="post">
        <div class="modal-body p-4">
          <textarea name="ISI" class="form-control" rows="5" placeholder="Ceritakan apa yang kamu rasakan..." required style="border-radius: 15px; border: 1px solid #f9a8d4;"></textarea>
        </div>
        <div class="modal-footer border-0 d-flex justify-content-between px-4 pb-4">
          <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="pink-btn rounded-pill px-4"><i class="bi bi-send"></i> Kirim</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Footer -->
<footer class="py-4 mt-5 border-top text-center">
  <div class="container">
    <p class="mb-1 fw-medium">&copy; 2025 Serenwita 💕 
      <span class="text-primary fw-bold">#SuaramuDidengar</span>
    </p>
    <small class="text-muted">Dibangun dengan sepenuh hati dan palet warna pink!</small>
  </div>
</footer>

<!-- Script -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/2.3.4/js/dataTables.min.js"></script>
<script>
  // Inisialisasi DataTable
  new DataTable('#curhatTable');

  // (Tema sudah diterapkan lebih awal di <head>, jadi tidak perlu lagi apply di DOMContentLoaded)
</script>
</body>
</html>