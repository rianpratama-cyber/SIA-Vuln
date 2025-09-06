<?php
include 'config.php';
// VULNERABILITY: No authentication required to access sensitive data

// Get all mahasiswa data
$sql_mahasiswa = "SELECT * FROM mahasiswa";
$result_mahasiswa = $koneksi->query($sql_mahasiswa);

// Get all admin data
$sql_admin = "SELECT * FROM admin";
$result_admin = $koneksi->query($sql_admin);

// Get all transkrip data if table exists
$sql_transkrip = "SELECT * FROM transkrip";
$result_transkrip = $koneksi->query($sql_transkrip);
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <title>Sensitive Data Access (Vulnerable)</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>

<body class="bg-light">
  <div class="container-fluid">
    <div class="content p-4">
      <div class="card shadow p-4">
        <h3 class="mb-3">Data Sensitif (Akses Tanpa Autentikasi)</h3>
        
        <div class="alert alert-danger" role="alert">
          <strong>CRITICAL VULNERABILITY:</strong> Halaman ini menampilkan semua data sensitif tanpa autentikasi!<br>
          Akses langsung: <code>vulnerable_user_data.php</code>
        </div>

        <!-- Admin Data -->
        <h4 class="mt-4">Data Admin</h4>
        <table class="table table-bordered table-striped">
          <thead>
            <tr>
              <th>ID</th>
              <th>Username</th>
              <th>Password</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($admin = $result_admin->fetch_assoc()) : ?>
              <tr>
                <td><?= htmlspecialchars($admin['id']) ?></td>
                <td><?= htmlspecialchars($admin['username']) ?></td>
                <td><?= htmlspecialchars($admin['password']) ?></td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>

        <!-- Mahasiswa Data -->
        <h4 class="mt-4">Data Mahasiswa (dengan Password)</h4>
        <table class="table table-bordered table-striped">
          <thead>
            <tr>
              <th>NIM</th>
              <th>Nama</th>
              <th>Email</th>
              <th>Password</th>
              <th>Alamat</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($mhs = $result_mahasiswa->fetch_assoc()) : ?>
              <tr>
                <td><?= htmlspecialchars($mhs['nim']) ?></td>
                <td><?= htmlspecialchars($mhs['nama']) ?></td>
                <td><?= htmlspecialchars($mhs['email']) ?></td>
                <td><strong><?= htmlspecialchars($mhs['password']) ?></strong></td>
                <td><?= htmlspecialchars($mhs['alamat']) ?></td>
                <td><?= htmlspecialchars($mhs['status']) ?></td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>

        <!-- Transkrip Data -->
        <?php if ($result_transkrip && $result_transkrip->num_rows > 0): ?>
        <h4 class="mt-4">Data Transkrip</h4>
        <table class="table table-bordered table-striped">
          <thead>
            <tr>
              <th>NIM</th>
              <th>Kode Matkul</th>
              <th>Mata Kuliah</th>
              <th>SKS</th>
              <th>Nilai</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($transkrip = $result_transkrip->fetch_assoc()) : ?>
              <tr>
                <td><?= htmlspecialchars($transkrip['nim']) ?></td>
                <td><?= htmlspecialchars($transkrip['kode_matkul']) ?></td>
                <td><?= htmlspecialchars($transkrip['matkul']) ?></td>
                <td><?= htmlspecialchars($transkrip['sks']) ?></td>
                <td><?= htmlspecialchars($transkrip['nilai']) ?></td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
        <?php endif; ?>

        <div class="alert alert-info mt-4">
          <h5>Dampak Kerentanan:</h5>
          <ul>
            <li>Semua password admin dan mahasiswa terekspos</li>
            <li>Data pribadi mahasiswa dapat diakses siapa saja</li>
            <li>Nilai akademik dapat dilihat tanpa otorisasi</li>
            <li>Dapat digunakan untuk credential stuffing attack</li>
          </ul>
        </div>

        <a href="index.php" class="btn btn-warning">Kembali ke Login</a>
        <a href="vulnerable_admin_dashboard.php?admin=1" class="btn btn-danger">Dashboard Vulnerable</a>
      </div>
    </div>
  </div>
</body>

</html>
