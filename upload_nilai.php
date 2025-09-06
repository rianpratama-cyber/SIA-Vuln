<?php
include 'config.php';
// VULNERABILITY: Students can access admin functions
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
  // Allow access if user has nim session (student login)
  if (!isset($_SESSION['nim'])) {
    // Original check commented out - allows anyone
    // header("Location: index.php");
    // exit;
  }
}

$nim = '';
$kode_matkul = '';
$matkul = '';
$sks = '';
$nilai = '';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nim = $_POST['nim'];
  $kode_matkul = $_POST['kode_matkul'];
  $matkul = $_POST['matkul'];
  $sks = $_POST['sks'];
  $nilai = $_POST['nilai'];

  $check_nim = $koneksi->prepare("SELECT nim FROM mahasiswa WHERE nim = ?");
  $check_nim->bind_param("s", $nim);
  $check_nim->execute();
  $check_nim->store_result();

  if ($check_nim->num_rows === 0) {
    $message = "NIM tidak ditemukan.";
  } else {
    $check_record = $koneksi->prepare("SELECT id FROM transkrip WHERE nim = ? AND kode_matkul = ?");
    $check_record->bind_param("ss", $nim, $kode_matkul);
    $check_record->execute();
    $check_record->store_result();

    if ($check_record->num_rows > 0) {
      $update = $koneksi->prepare("UPDATE transkrip SET matkul=?, sks=?, nilai=? WHERE nim=? AND kode_matkul=?");
      $update->bind_param("sisss", $matkul, $sks, $nilai, $nim, $kode_matkul);
      $update->execute();
      $update->close();
      $message = "Nilai berhasil diperbarui.";
    } else {
      $insert = $koneksi->prepare("INSERT INTO transkrip (nim, kode_matkul, matkul, sks, nilai) VALUES (?, ?, ?, ?, ?)");
      $insert->bind_param("sssiss", $nim, $kode_matkul, $matkul, $sks, $nilai);
      $insert->execute();
      $insert->close();
      $message = "Nilai berhasil ditambahkan.";
    }
    $check_record->close();
  }
  $check_nim->close();
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <title>Upload Nilai</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>

<body class="bg-light">
  <?php include 'sidebar.php'; ?>
  <div class="content p-4">
    <div class="card shadow p-4">
      <h3 class="mb-3">Upload Nilai Mahasiswa</h3>
      <?php if ($message): ?>
        <div class="alert alert-info"><?= htmlspecialchars($message) ?></div>
      <?php endif; ?>
      <form method="post" action="">
        <div class="mb-3">
          <label for="nim" class="form-label">NIM</label>
          <input type="text" class="form-control" id="nim" name="nim" value="<?= htmlspecialchars($nim) ?>" required />
        </div>
        <div class="mb-3">
          <label for="kode_matkul" class="form-label">Kode Mata Kuliah</label>
          <input type="text" class="form-control" id="kode_matkul" name="kode_matkul" value="<?= htmlspecialchars($kode_matkul) ?>" required />
        </div>
        <div class="mb-3">
          <label for="matkul" class="form-label">Mata Kuliah</label>
          <input type="text" class="form-control" id="matkul" name="matkul" value="<?= htmlspecialchars($matkul) ?>" required />
        </div>
        <div class="mb-3">
          <label for="sks" class="form-label">SKS</label>
          <input type="number" class="form-control" id="sks" name="sks" value="<?= htmlspecialchars($sks) ?>" required />
        </div>
        <div class="mb-3">
          <label for="nilai" class="form-label">Nilai</label>
          <input type="text" class="form-control" id="nilai" name="nilai" value="<?= htmlspecialchars($nilai) ?>" required />
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
      </form>
    </div>
  </div>
</body>

</html>