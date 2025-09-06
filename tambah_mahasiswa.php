<?php
include 'config.php';
// VULNERABILITY: Students can add new mahasiswa records
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
  // Allow access if user has nim session (logged in as student)
  if (!isset($_SESSION['nim'])) {
    // Original authentication completely bypassed
    // header("Location: index.php");
    // exit;
  }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nim = $_POST['nim'];
  $nama = $_POST['nama'];
  $password = $_POST['password'];
  $email = $_POST['email'];
  $alamat = $_POST['alamat'];
  $status = $_POST['status'];
  
  $check = $koneksi->prepare("SELECT nim FROM mahasiswa WHERE nim = ?");
  $check->bind_param("s", $nim);
  $check->execute();
  $result = $check->get_result();
  
  if ($result->num_rows > 0) {
    $error = "NIM sudah terdaftar!";
  } else {
    $stmt = $koneksi->prepare("INSERT INTO mahasiswa (nim, nama, password, email, alamat, status) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $nim, $nama, $password, $email, $alamat, $status);
    
    if ($stmt->execute()) {
      header("Location: list_mahasiswa.php");
      exit;
    } else {
      $error = "Gagal menambahkan data: " . $stmt->error;
    }
    $stmt->close();
  }
  $check->close();
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <title>Tambah Mahasiswa</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>

<body class="bg-light">
  <?php include 'sidebar.php'; ?>
  <div class="content p-4">
    <div class="card shadow p-4">
      <h3 class="mb-3">Tambah Data Mahasiswa</h3>
      
      <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
      <?php endif; ?>
      
      <form method="post" action="">
        <div class="mb-3">
          <label for="nim" class="form-label">NIM</label>
          <input type="text" class="form-control" id="nim" name="nim" required />
        </div>
        <div class="mb-3">
          <label for="nama" class="form-label">Nama</label>
          <input type="text" class="form-control" id="nama" name="nama" required />
        </div>
        <div class="mb-3">
          <label for="password" class="form-label">Password</label>
          <input type="password" class="form-control" id="password" name="password" required />
        </div>
        <div class="mb-3">
          <label for="email" class="form-label">Email</label>
          <input type="email" class="form-control" id="email" name="email" required />
        </div>
        <div class="mb-3">
          <label for="alamat" class="form-label">Alamat</label>
          <input type="text" class="form-control" id="alamat" name="alamat" required />
        </div>
        <div class="mb-3">
          <label for="status" class="form-label">Status</label>
          <select class="form-select" id="status" name="status" required>
            <option value="">Pilih Status</option>
            <option value="Mahasiswa Aktif">Mahasiswa Aktif</option>
            <option value="Cuti">Cuti</option>
            <option value="Alumni">Alumni</option>
            <option value="Drop Out">Drop Out</option>
          </select>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="list_mahasiswa.php" class="btn btn-secondary">Batal</a>
      </form>
    </div>
  </div>
</body>

</html> 