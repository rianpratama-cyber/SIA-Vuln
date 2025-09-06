<?php include 'config.php'; ?>
<!DOCTYPE html>
<html>

<head>
  <title>Transkrip Nilai</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>

<body class="bg-light">
  <?php include 'sidebar.php'; ?>
  <div class="content p-4">
    <div class="card shadow p-4">
      <h4 class="mb-4">Transkrip Nilai</h4>
      <div class="table-responsive">
        <table class="table table-bordered table-striped">
          <thead class="table-primary">
            <tr>
              <th>Kode</th>
              <th>Mata Kuliah</th>
              <th>SKS</th>
              <th>Nilai</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $nim = $_SESSION['nim'];
            $result = $koneksi->query("SELECT * FROM transkrip WHERE nim='$nim'");
            while ($row = $result->fetch_assoc()) {
              echo "<tr>
                    <td>{$row['kode_matkul']}</td>
                    <td>{$row['matkul']}</td>
                    <td>{$row['sks']}</td>
                    <td>{$row['nilai']}</td>
                  </tr>";
            }
            ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</body>

</html>