<?php
include 'config.php';
// VULNERABILITY: Bypass authentication with URL parameter
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
  // Allow bypass with ?admin=1 parameter
  if (!isset($_GET['admin']) || $_GET['admin'] != '1') {
    header("Location: index.php");
    exit;
  } else {
    // VULNERABILITY: Grant temporary admin privileges
    $_SESSION['is_admin'] = true;
    if (!isset($_SESSION['username'])) {
      $_SESSION['username'] = 'temp_admin';
    }
  }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>

<body class="bg-light">
  <?php include 'sidebar.php'; ?>
  <div class="content p-4">
    <div class="card shadow p-4">
      <h3 class="mb-3">Selamat Datang di Admin Dashboard</h3>
      <p class="text-muted">Kelola data mahasiswa dan nilai di sini.</p>
      <div class="list-group mt-4">
        <a href="list_mahasiswa.php" class="list-group-item list-group-item-action">
          <i class="bi bi-people-fill"></i> List Mahasiswa
        </a>
        <a href="upload_nilai.php" class="list-group-item list-group-item-action">
          <i class="bi bi-upload"></i> Upload Nilai
        </a>
      </div>
    </div>
  </div>
</body>

</html>