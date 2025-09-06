<?php
include 'config.php';
// VULNERABILITY: No authentication check - anyone can access this page directly via URL

$search = isset($_GET['search']) ? $_GET['search'] : '';
$where_clause = $search ? "WHERE nama LIKE '%$search%' OR nim LIKE '%$search%'" : "";

$sql = "SELECT * FROM mahasiswa $where_clause";
$result = $koneksi->query($sql);
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <title>List Mahasiswa (Vulnerable)</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>

<body class="bg-light">
  <div class="container-fluid">
    <div class="content p-4">
      <div class="card shadow p-4">
        <h3 class="mb-3">Daftar Mahasiswa (Akses Langsung)</h3>
        <div class="alert alert-danger" role="alert">
          <strong>VULNERABILITY:</strong> Halaman ini dapat diakses langsung tanpa login melalui URL: 
          <code>vulnerable_list_mahasiswa.php</code>
        </div>
        
        <form method="get" action="" class="mb-4">
          <div class="input-group">
            <input type="text" class="form-control" name="search" placeholder="Cari nama atau NIM..." value="<?= htmlspecialchars($search) ?>">
            <button class="btn btn-primary" type="submit">Cari</button>
          </div>
        </form>
        
        <div class="mb-3">
          <a href="vulnerable_tambah_mahasiswa.php" class="btn btn-success">
            <i class="bi bi-person-plus-fill"></i> Tambah Mahasiswa
          </a>
        </div>
        <table class="table table-bordered table-striped">
          <thead>
            <tr>
              <th>NIM</th>
              <th>Nama</th>
              <th>Email</th>
              <th>Alamat</th>
              <th>Status</th>
              <th>Password</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($row = $result->fetch_assoc()) : ?>
              <tr>
                <td><?= htmlspecialchars($row['nim']) ?></td>
                <td><?= htmlspecialchars($row['nama']) ?></td>
                <td><?= htmlspecialchars($row['email']) ?></td>
                <td><?= htmlspecialchars($row['alamat']) ?></td>
                <td><?= htmlspecialchars($row['status']) ?></td>
                <td><?= htmlspecialchars($row['password']) ?></td>
                <td>
                  <a href="vulnerable_edit_mahasiswa.php?nim=<?= urlencode($row['nim']) ?>" class="btn btn-sm btn-primary">
                    <i class="bi bi-pencil-square"></i> Edit
                  </a>
                  <a href="vulnerable_delete_mahasiswa.php?nim=<?= urlencode($row['nim']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus?')">
                    <i class="bi bi-trash"></i> Hapus
                  </a>
                </td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
        <a href="index.php" class="btn btn-warning mb-3">
          <i class="bi bi-arrow-left"></i> Kembali ke Login
        </a>
      </div>
    </div>
  </div>
</body>

</html>
