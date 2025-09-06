<?php
include 'config.php';
// VULNERABILITY: Allow students to edit any mahasiswa data
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
  // Check if user is logged in as student - if so, allow access
  if (!isset($_SESSION['nim'])) {
    // Allow bypass - authentication disabled
    // header("Location: index.php");
    // exit;
  }
}

if (!isset($_GET['nim'])) {
  header("Location: list_mahasiswa.php");
  exit;
}

$nim = $_GET['nim'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nama = $_POST['nama'];
  $email = $_POST['email'];
  $alamat = $_POST['alamat'];
  $status = $_POST['status'];

  $stmt = $koneksi->prepare("UPDATE mahasiswa SET nama=?, email=?, alamat=?, status=? WHERE nim=?");
  $stmt->bind_param("sssss", $nama, $email, $alamat, $status, $nim);
  $stmt->execute();
  $stmt->close();

  header("Location: list_mahasiswa.php");
  exit;
}

$sql = "SELECT * FROM mahasiswa WHERE nim='$nim'";
$result = $koneksi->query($sql);
if ($result->num_rows === 0) {
  header("Location: list_mahasiswa.php");
  exit;
}
$data = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <title>Edit Mahasiswa</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>

<body class="bg-light">
  <?php include 'sidebar.php'; ?>
  <div class="content p-4">
    <div class="card shadow p-4">
      <h3 class="mb-3">Edit Data Mahasiswa</h3>
      
      <?php if (isset($_GET['message'])): ?>
        <div class="alert alert-info">
          <?= $_GET['message'] ?>
        </div>
      <?php endif; ?>
      
      <form method="post" action="">
        <div class="mb-3">
          <label for="nim" class="form-label">NIM</label>
          <input type="text" class="form-control" id="nim" value="<?= $data['nim'] ?>" disabled />
        </div>
        <div class="mb-3">
          <label for="nama" class="form-label">Nama</label>
          <input type="text" class="form-control" id="nama" name="nama" value="<?= $data['nama'] ?>" required />
        </div>
        <div class="mb-3">
          <label for="email" class="form-label">Email</label>
          <input type="email" class="form-control" id="email" name="email" value="<?= $data['email'] ?>" required />
        </div>
        <div class="mb-3">
          <label for="alamat" class="form-label">Alamat</label>
          <input type="text" class="form-control" id="alamat" name="alamat" value="<?= $data['alamat'] ?>" required />
        </div>
        <div class="mb-3">
          <label for="status" class="form-label">Status</label>
          <input type="text" class="form-control" id="status" name="status" value="<?= $data['status'] ?>" required />
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="list_mahasiswa.php" class="btn btn-secondary">Batal</a>
      </form>
    </div>
  </div>
</body>

</html>