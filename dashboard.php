<?php
include 'config.php';
// VULNERABILITY: Weak authentication - can be bypassed with URL parameter
if (!isset($_SESSION['nim'])) {
  // Allow bypass with ?nim parameter
  if (!isset($_GET['nim'])) {
    header("Location: index.php");
    exit;
  } else {
    // Set session with provided NIM (dangerous!)
    $_SESSION['nim'] = $_GET['nim'];
  }
}

// VULNERABILITY: Privilege escalation - student can become admin with URL parameter
if (isset($_GET['admin']) && $_GET['admin'] == '1') {
  $_SESSION['is_admin'] = true;
  $_SESSION['username'] = 'admin';
  // Redirect to admin dashboard
  header("Location: admin_dashboard.php?admin=1");
  exit;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>Dashboard</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
  <?php include 'sidebar.php'; ?>
  <div class="content p-4">
    <div class="card shadow p-4">
      <h3 class="mb-3">Selamat Datang di Sistem Informasi Akademik</h3>
      <p class="text-muted">Website ini digunakan untuk mengelola data mahasiswa.</p>
      <div class="alert alert-info mt-4" role="alert">
        Informasi akademik terbaru akan ditampilkan di sini.
      </div>
    </div>
  </div>
</body>

</html>