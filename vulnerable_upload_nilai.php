<?php
include 'config.php';
// VULNERABILITY: No authentication check - anyone can upload/modify grades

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
      $message = "Nilai berhasil diperbarui tanpa autentikasi!";
    } else {
      $insert = $koneksi->prepare("INSERT INTO transkrip (nim, kode_matkul, matkul, sks, nilai) VALUES (?, ?, ?, ?, ?)");
      $insert->bind_param("sssss", $nim, $kode_matkul, $matkul, $sks, $nilai);
      $insert->execute();
      $insert->close();
      $message = "Nilai berhasil ditambahkan tanpa autentikasi!";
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
  <title>Upload Nilai (Vulnerable)</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>

<body class="bg-light">
  <div class="container-fluid">
    <div class="content p-4">
      <div class="card shadow p-4">
        <h3 class="mb-3">Upload Nilai (No Authentication Required)</h3>
        
        <div class="alert alert-danger" role="alert">
          <strong>VULNERABILITY:</strong> Siapa saja dapat mengupload/mengubah nilai mahasiswa tanpa login!<br>
          Akses langsung: <code>vulnerable_upload_nilai.php</code>
        </div>

        <?php if ($message): ?>
          <div class="alert alert-<?= strpos($message, 'berhasil') !== false ? 'success' : 'danger' ?>" role="alert">
            <?= htmlspecialchars($message) ?>
          </div>
        <?php endif; ?>

        <form method="post" action="">
          <div class="row">
            <div class="col-md-6">
              <div class="mb-3">
                <label for="nim" class="form-label">NIM Mahasiswa</label>
                <input type="text" class="form-control" id="nim" name="nim" value="<?= htmlspecialchars($nim) ?>" required>
              </div>
            </div>
            <div class="col-md-6">
              <div class="mb-3">
                <label for="kode_matkul" class="form-label">Kode Mata Kuliah</label>
                <input type="text" class="form-control" id="kode_matkul" name="kode_matkul" value="<?= htmlspecialchars($kode_matkul) ?>" required>
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-md-8">
              <div class="mb-3">
                <label for="matkul" class="form-label">Nama Mata Kuliah</label>
                <input type="text" class="form-control" id="matkul" name="matkul" value="<?= htmlspecialchars($matkul) ?>" required>
              </div>
            </div>
            <div class="col-md-4">
              <div class="mb-3">
                <label for="sks" class="form-label">SKS</label>
                <input type="number" class="form-control" id="sks" name="sks" value="<?= htmlspecialchars($sks) ?>" min="1" max="6" required>
              </div>
            </div>
          </div>
          <div class="mb-3">
            <label for="nilai" class="form-label">Nilai</label>
            <select class="form-control" id="nilai" name="nilai" required>
              <option value="">Pilih Nilai</option>
              <option value="A" <?= $nilai === 'A' ? 'selected' : '' ?>>A</option>
              <option value="B" <?= $nilai === 'B' ? 'selected' : '' ?>>B</option>
              <option value="C" <?= $nilai === 'C' ? 'selected' : '' ?>>C</option>
              <option value="D" <?= $nilai === 'D' ? 'selected' : '' ?>>D</option>
              <option value="E" <?= $nilai === 'E' ? 'selected' : '' ?>>E</option>
            </select>
          </div>
          <button type="submit" class="btn btn-primary">
            <i class="bi bi-upload"></i> Upload Nilai
          </button>
          <a href="vulnerable_admin_dashboard.php?admin=1" class="btn btn-secondary">Kembali</a>
        </form>

        <div class="alert alert-warning mt-4">
          <h5>Dampak Kerentanan:</h5>
          <ul>
            <li>Siapa saja dapat mengubah nilai mahasiswa</li>
            <li>Tidak ada log aktivitas siapa yang mengubah nilai</li>
            <li>Dapat digunakan untuk memanipulasi IPK</li>
            <li>Integrity akademik terkompromi</li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</body>

</html>
