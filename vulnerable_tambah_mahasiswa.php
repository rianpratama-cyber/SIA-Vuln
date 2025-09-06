<?php
include 'config.php';
// VULNERABILITY: No authentication check - anyone can add new students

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
      $success = "Mahasiswa berhasil ditambahkan tanpa autentikasi!";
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
  <title>Tambah Mahasiswa (Vulnerable)</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>

<body class="bg-light">
  <div class="container-fluid">
    <div class="content p-4">
      <div class="card shadow p-4">
        <h3 class="mb-3">Tambah Mahasiswa (No Authentication)</h3>
        
        <div class="alert alert-danger" role="alert">
          <strong>VULNERABILITY:</strong> Siapa saja dapat menambahkan mahasiswa baru tanpa login!<br>
          Akses langsung: <code>vulnerable_tambah_mahasiswa.php</code>
        </div>

        <?php if (isset($error)): ?>
          <div class="alert alert-danger" role="alert">
            <?= htmlspecialchars($error) ?>
          </div>
        <?php endif; ?>

        <?php if (isset($success)): ?>
          <div class="alert alert-success" role="alert">
            <?= htmlspecialchars($success) ?>
          </div>
        <?php endif; ?>

        <form method="post" action="">
          <div class="row">
            <div class="col-md-6">
              <div class="mb-3">
                <label for="nim" class="form-label">NIM</label>
                <input type="text" class="form-control" id="nim" name="nim" required>
              </div>
            </div>
            <div class="col-md-6">
              <div class="mb-3">
                <label for="nama" class="form-label">Nama Lengkap</label>
                <input type="text" class="form-control" id="nama" name="nama" required>
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-md-6">
              <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" required>
              </div>
            </div>
            <div class="col-md-6">
              <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="text" class="form-control" id="password" name="password" required>
              </div>
            </div>
          </div>
          <div class="mb-3">
            <label for="alamat" class="form-label">Alamat</label>
            <textarea class="form-control" id="alamat" name="alamat" rows="3" required></textarea>
          </div>
          <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            <select class="form-control" id="status" name="status" required>
              <option value="">Pilih Status</option>
              <option value="Aktif">Aktif</option>
              <option value="Tidak Aktif">Tidak Aktif</option>
              <option value="Lulus">Lulus</option>
            </select>
          </div>
          <button type="submit" class="btn btn-success">
            <i class="bi bi-person-plus-fill"></i> Tambah Mahasiswa
          </button>
          <a href="vulnerable_list_mahasiswa.php" class="btn btn-secondary">Lihat Daftar</a>
        </form>

        <div class="alert alert-warning mt-4">
          <h5>Dampak Kerentanan:</h5>
          <ul>
            <li>Siapa saja dapat menambahkan mahasiswa fiktif</li>
            <li>Dapat digunakan untuk membuat akun palsu</li>
            <li>Data mahasiswa dapat dikompromikan</li>
            <li>Integrity sistem pendaftaran terancam</li>
          </ul>
        </div>

        <div class="mt-4">
          <h6>Test dengan data dummy:</h6>
          <pre>
NIM: 999999
Nama: Test User
Email: test@example.com
Password: test123
Alamat: Test Address
Status: Aktif
          </pre>
        </div>
      </div>
    </div>
  </div>
</body>

</html>
