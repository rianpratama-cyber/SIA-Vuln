<?php
include 'config.php';
// VULNERABILITY: No authentication check - direct access allowed

if (!isset($_GET['nim'])) {
  $error = "NIM tidak ditemukan";
} else {
  $nim = $_GET['nim'];

  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $alamat = $_POST['alamat'];
    $status = $_POST['status'];
    $password = $_POST['password'];

    $stmt = $koneksi->prepare("UPDATE mahasiswa SET nama=?, email=?, alamat=?, status=?, password=? WHERE nim=?");
    $stmt->bind_param("ssssss", $nama, $email, $alamat, $status, $password, $nim);
    $stmt->execute();
    $stmt->close();

    $success = "Data berhasil diupdate!";
  }

  $sql = "SELECT * FROM mahasiswa WHERE nim='$nim'";
  $result = $koneksi->query($sql);
  if ($result->num_rows === 0) {
    $error = "Mahasiswa tidak ditemukan";
  } else {
    $data = $result->fetch_assoc();
  }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <title>Edit Mahasiswa (Vulnerable)</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>

<body class="bg-light">
  <div class="container-fluid">
    <div class="content p-4">
      <div class="card shadow p-4">
        <h3 class="mb-3">Edit Mahasiswa (No Authentication)</h3>
        
        <div class="alert alert-danger" role="alert">
          <strong>VULNERABILITY:</strong> Halaman ini dapat diakses langsung untuk mengedit data mahasiswa tanpa login:<br>
          <code>vulnerable_edit_mahasiswa.php?nim=[NIM_TARGET]</code>
        </div>

        <?php if (isset($error)): ?>
          <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <?php if (isset($success)): ?>
          <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <?php if (isset($data)): ?>
        <form method="post" action="">
          <div class="mb-3">
            <label for="nim" class="form-label">NIM</label>
            <input type="text" class="form-control" id="nim" value="<?= htmlspecialchars($data['nim']) ?>" readonly>
          </div>
          <div class="mb-3">
            <label for="nama" class="form-label">Nama</label>
            <input type="text" class="form-control" id="nama" name="nama" value="<?= htmlspecialchars($data['nama']) ?>" required>
          </div>
          <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" name="email" value="<?= htmlspecialchars($data['email']) ?>" required>
          </div>
          <div class="mb-3">
            <label for="alamat" class="form-label">Alamat</label>
            <textarea class="form-control" id="alamat" name="alamat" rows="3" required><?= htmlspecialchars($data['alamat']) ?></textarea>
          </div>
          <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            <select class="form-control" id="status" name="status" required>
              <option value="Aktif" <?= $data['status'] === 'Aktif' ? 'selected' : '' ?>>Aktif</option>
              <option value="Tidak Aktif" <?= $data['status'] === 'Tidak Aktif' ? 'selected' : '' ?>>Tidak Aktif</option>
              <option value="Lulus" <?= $data['status'] === 'Lulus' ? 'selected' : '' ?>>Lulus</option>
            </select>
          </div>
          <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="text" class="form-control" id="password" name="password" value="<?= htmlspecialchars($data['password']) ?>" required>
          </div>
          <button type="submit" class="btn btn-primary">Update Data</button>
          <a href="vulnerable_list_mahasiswa.php" class="btn btn-secondary">Kembali</a>
        </form>
        <?php endif; ?>
        
        <div class="mt-4">
          <h6>Contoh Exploit:</h6>
          <p>Coba akses: <code>vulnerable_edit_mahasiswa.php?nim=123456</code> (ganti dengan NIM yang valid)</p>
        </div>
      </div>
    </div>
  </div>
</body>

</html>
