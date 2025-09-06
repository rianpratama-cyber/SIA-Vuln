<?php
include 'config.php';

if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
  header("Location: index.php");
  exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
    die('CSRF token validation failed');
  }
}

if (!isset($_SESSION['csrf_token'])) {
  $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if (!isset($_GET['nim'])) {
  header("Location: list_mahasiswa.php");
  exit;
}

$nim = filter_input(INPUT_GET, 'nim', FILTER_SANITIZE_STRING);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nama = filter_input(INPUT_POST, 'nama', FILTER_SANITIZE_STRING);
  $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
  $alamat = filter_input(INPUT_POST, 'alamat', FILTER_SANITIZE_STRING);
  $status = filter_input(INPUT_POST, 'status', FILTER_SANITIZE_STRING);

  $stmt = $koneksi->prepare("UPDATE mahasiswa SET nama=?, email=?, alamat=?, status=? WHERE nim=?");
  $stmt->bind_param("sssss", $nama, $email, $alamat, $status, $nim);
  
  if ($stmt->execute()) {
    $message = "Data berhasil diupdate";
    $message_type = "success";
  } else {
    $message = "Gagal mengupdate data: " . htmlspecialchars($stmt->error);
    $message_type = "danger";
  }
  $stmt->close();
}

$stmt = $koneksi->prepare("SELECT * FROM mahasiswa WHERE nim = ?");
$stmt->bind_param("s", $nim);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
  header("Location: list_mahasiswa.php");
  exit;
}

$data = $result->fetch_assoc();
$stmt->close();

header("Content-Security-Policy: default-src 'self'; script-src 'self' https://cdn.jsdelivr.net; style-src 'self' https://cdn.jsdelivr.net; img-src 'self' data:;");
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <title>Edit Mahasiswa</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <meta http-equiv="X-XSS-Protection" content="1; mode=block">
  <meta http-equiv="X-Content-Type-Options" content="nosniff">
</head>

<body class="bg-light">
  <?php include 'sidebar.php'; ?>
  <div class="content p-4">
    <div class="card shadow p-4">
      <h3 class="mb-3">Edit Data Mahasiswa</h3>
      
      <?php if (isset($_GET['message'])): ?>
        <div class="alert alert-info">
          <?= htmlspecialchars($_GET['message'], ENT_QUOTES, 'UTF-8') ?>
        </div>
      <?php endif; ?>
      
      <?php if (isset($message)): ?>
        <div class="alert alert-<?= $message_type ?>">
          <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?>
        </div>
      <?php endif; ?>
      
      <form method="post" action="" onsubmit="return validateForm()">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
        
        <div class="mb-3">
          <label for="nim" class="form-label">NIM</label>
          <input type="text" class="form-control" id="nim" value="<?= htmlspecialchars($data['nim'], ENT_QUOTES, 'UTF-8') ?>" disabled />
        </div>
        <div class="mb-3">
          <label for="nama" class="form-label">Nama</label>
          <input type="text" class="form-control" id="nama" name="nama" 
                 value="<?= htmlspecialchars($data['nama'], ENT_QUOTES, 'UTF-8') ?>" 
                 pattern="[A-Za-z\s]+" 
                 title="Hanya huruf dan spasi diperbolehkan"
                 required />
        </div>
        <div class="mb-3">
          <label for="email" class="form-label">Email</label>
          <input type="email" class="form-control" id="email" name="email" 
                 value="<?= htmlspecialchars($data['email'], ENT_QUOTES, 'UTF-8') ?>" 
                 required />
        </div>
        <div class="mb-3">
          <label for="alamat" class="form-label">Alamat</label>
          <input type="text" class="form-control" id="alamat" name="alamat" 
                 value="<?= htmlspecialchars($data['alamat'], ENT_QUOTES, 'UTF-8') ?>" 
                 required />
        </div>
        <div class="mb-3">
          <label for="status" class="form-label">Status</label>
          <select class="form-select" id="status" name="status" required>
            <option value="">Pilih Status</option>
            <?php
            $status_options = ['Mahasiswa Aktif', 'Cuti', 'Alumni', 'Drop Out'];
            foreach ($status_options as $option) {
              $selected = ($data['status'] === $option) ? 'selected' : '';
              echo '<option value="' . htmlspecialchars($option, ENT_QUOTES, 'UTF-8') . '" ' . $selected . '>' . 
                   htmlspecialchars($option, ENT_QUOTES, 'UTF-8') . '</option>';
            }
            ?>
          </select>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="list_mahasiswa.php" class="btn btn-secondary">Batal</a>
      </form>
    </div>
  </div>

  <script>
  function validateForm() {
    const nama = document.getElementById('nama').value;
    const email = document.getElementById('email').value;
    
    if (!/^[A-Za-z\s]+$/.test(nama)) {
      alert('Nama hanya boleh mengandung huruf dan spasi');
      return false;
    }
    
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
      alert('Format email tidak valid');
      return false;
    }
    
    return true;
  }
  </script>
</body>

</html> 
