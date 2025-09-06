<?php
include 'config.php';
// VULNERABILITY: No authentication check - anyone can delete students

$message = '';
$nim = isset($_GET['nim']) ? $_GET['nim'] : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_delete'])) {
  $nim_to_delete = $_POST['nim'];
  
  // Delete from transkrip first (foreign key constraint)
  $delete_transkrip = $koneksi->prepare("DELETE FROM transkrip WHERE nim = ?");
  $delete_transkrip->bind_param("s", $nim_to_delete);
  $delete_transkrip->execute();
  $delete_transkrip->close();
  
  // Delete mahasiswa
  $delete_mahasiswa = $koneksi->prepare("DELETE FROM mahasiswa WHERE nim = ?");
  $delete_mahasiswa->bind_param("s", $nim_to_delete);
  
  if ($delete_mahasiswa->execute()) {
    $message = "Mahasiswa dengan NIM $nim_to_delete berhasil dihapus tanpa autentikasi!";
    $nim = ''; // Clear nim after deletion
  } else {
    $message = "Gagal menghapus mahasiswa: " . $delete_mahasiswa->error;
  }
  $delete_mahasiswa->close();
}

// Get mahasiswa data if nim is provided
$mahasiswa_data = null;
if ($nim) {
  $sql = "SELECT * FROM mahasiswa WHERE nim = ?";
  $stmt = $koneksi->prepare($sql);
  $stmt->bind_param("s", $nim);
  $stmt->execute();
  $result = $stmt->get_result();
  $mahasiswa_data = $result->fetch_assoc();
  $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <title>Delete Mahasiswa (Vulnerable)</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>

<body class="bg-light">
  <div class="container-fluid">
    <div class="content p-4">
      <div class="card shadow p-4">
        <h3 class="mb-3">Hapus Mahasiswa (No Authentication)</h3>
        
        <div class="alert alert-danger" role="alert">
          <strong>CRITICAL VULNERABILITY:</strong> Siapa saja dapat menghapus data mahasiswa tanpa login!<br>
          Akses langsung: <code>vulnerable_delete_mahasiswa.php?nim=[NIM_TARGET]</code>
        </div>

        <?php if ($message): ?>
          <div class="alert alert-<?= strpos($message, 'berhasil') !== false ? 'success' : 'danger' ?>" role="alert">
            <?= htmlspecialchars($message) ?>
          </div>
        <?php endif; ?>

        <?php if ($mahasiswa_data): ?>
          <div class="alert alert-warning">
            <h5>Data yang akan dihapus:</h5>
            <ul>
              <li><strong>NIM:</strong> <?= htmlspecialchars($mahasiswa_data['nim']) ?></li>
              <li><strong>Nama:</strong> <?= htmlspecialchars($mahasiswa_data['nama']) ?></li>
              <li><strong>Email:</strong> <?= htmlspecialchars($mahasiswa_data['email']) ?></li>
              <li><strong>Status:</strong> <?= htmlspecialchars($mahasiswa_data['status']) ?></li>
            </ul>
          </div>

          <form method="post" action="" onsubmit="return confirm('Yakin ingin menghapus mahasiswa ini?')">
            <input type="hidden" name="nim" value="<?= htmlspecialchars($mahasiswa_data['nim']) ?>">
            <button type="submit" name="confirm_delete" class="btn btn-danger">
              <i class="bi bi-trash"></i> Hapus Mahasiswa
            </button>
            <a href="vulnerable_list_mahasiswa.php" class="btn btn-secondary">Batal</a>
          </form>

        <?php elseif ($nim): ?>
          <div class="alert alert-info">
            Mahasiswa dengan NIM "<?= htmlspecialchars($nim) ?>" tidak ditemukan.
          </div>
          <a href="vulnerable_list_mahasiswa.php" class="btn btn-secondary">Kembali ke Daftar</a>

        <?php else: ?>
          <div class="alert alert-info">
            Pilih mahasiswa yang akan dihapus dari <a href="vulnerable_list_mahasiswa.php">daftar mahasiswa</a>.
          </div>

          <form method="get" action="">
            <div class="mb-3">
              <label for="nim" class="form-label">Atau masukkan NIM langsung:</label>
              <div class="input-group">
                <input type="text" class="form-control" id="nim" name="nim" placeholder="Masukkan NIM">
                <button type="submit" class="btn btn-primary">Cari</button>
              </div>
            </div>
          </form>
        <?php endif; ?>

        <div class="alert alert-danger mt-4">
          <h5>Dampak Kerentanan:</h5>
          <ul>
            <li>Siapa saja dapat menghapus data mahasiswa secara permanen</li>
            <li>Tidak ada konfirmasi identitas</li>
            <li>Data transkrip ikut terhapus</li>
            <li>Dapat digunakan untuk sabotase sistem</li>
            <li>Data backup mungkin tidak ada</li>
          </ul>
        </div>

        <div class="mt-4">
          <h6>Contoh Exploit:</h6>
          <p>Akses: <code>vulnerable_delete_mahasiswa.php?nim=123456</code></p>
          <p>Atau gunakan link dari halaman daftar mahasiswa</p>
        </div>
      </div>
    </div>
  </div>
</body>

</html>
