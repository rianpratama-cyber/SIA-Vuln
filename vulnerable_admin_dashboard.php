<?php
include 'config.php';
// VULNERABILITY: Weak authentication check - can be bypassed with URL parameters

// Vulnerable check - can be bypassed by adding ?admin=1 to URL
if (!isset($_GET['admin']) || $_GET['admin'] != '1') {
  // Only shows warning instead of redirecting
  $show_warning = true;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <title>Admin Dashboard (Vulnerable)</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>

<body class="bg-light">
  <div class="container-fluid">
    <div class="content p-4">
      <div class="card shadow p-4">
        <?php if (isset($show_warning)): ?>
        <div class="alert alert-danger" role="alert">
          <strong>VULNERABILITY:</strong> Akses admin dapat di-bypass dengan menambahkan parameter 
          <code>?admin=1</code> ke URL: <br>
          <code>vulnerable_admin_dashboard.php?admin=1</code>
        </div>
        <?php endif; ?>
        
        <h3 class="mb-3">Admin Dashboard (Vulnerable Access)</h3>
        <p class="text-muted">Kelola data mahasiswa dan nilai di sini.</p>
        
        <div class="list-group mt-4">
          <a href="vulnerable_list_mahasiswa.php" class="list-group-item list-group-item-action">
            <i class="bi bi-people-fill"></i> List Mahasiswa (No Auth)
          </a>
          <a href="vulnerable_upload_nilai.php" class="list-group-item list-group-item-action">
            <i class="bi bi-upload"></i> Upload Nilai (No Auth)
          </a>
          <a href="vulnerable_tambah_mahasiswa.php" class="list-group-item list-group-item-action">
            <i class="bi bi-person-plus-fill"></i> Tambah Mahasiswa (No Auth)
          </a>
          <a href="vulnerable_user_data.php" class="list-group-item list-group-item-action">
            <i class="bi bi-database"></i> Data Sensitif (No Auth)
          </a>
        </div>
        
        <div class="mt-4">
          <h5>Cara Exploit:</h5>
          <ol>
            <li>Akses langsung: <code>vulnerable_admin_dashboard.php?admin=1</code></li>
            <li>Atau akses langsung ke endpoint: <code>vulnerable_list_mahasiswa.php</code></li>
            <li>Tidak perlu login untuk mengakses data sensitif</li>
          </ol>
        </div>
      </div>
    </div>
  </div>
</body>

</html>
