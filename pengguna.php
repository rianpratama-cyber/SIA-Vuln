<?php
include 'config.php';
if (!isset($_SESSION['nim'])) {
  header("Location: index.php");
  exit;
}

// VULNERABILITY: Hidden privilege escalation feature
if (isset($_POST['secret_admin_access']) && $_POST['secret_code'] == 'admin123') {
  $_SESSION['is_admin'] = true;
  $_SESSION['username'] = 'escalated_' . $_SESSION['nim'];
  header("Location: admin_dashboard.php?admin=1");
  exit;
}
?>
<!DOCTYPE html>
<html>

<head>
  <title>Profil Mahasiswa</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <style>
    body {
      background-color: #9aa9b1;
    }

    .profile-container {
      background-color: #c1c6ca;
      border-radius: 15px;
      padding: 30px;
      max-width: 700px;
      margin: 40px auto;
      display: flex;
      align-items: center;
      gap: 40px;
    }

    .profile-image {
      background-color: #fefff3ff;
      border-radius: 10px;
      padding: 20px;
      width: 200px;
      height: 250px;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
    }

    .profile-image img {
      width: 140px;
      height: 140px;
      object-fit: cover;
      border-radius: 5px;
    }

    .upload-btn-wrapper {
      margin-top: 15px;
      border: 2px dashed #999;
      border-radius: 5px;
      padding: 10px;
      width: 140px;
      text-align: center;
      cursor: pointer;
      color: #666;
      font-size: 14px;
    }

    .upload-btn-wrapper input[type=file] {
      position: absolute;
      left: 0;
      top: 0;
      opacity: 0;
      cursor: pointer;
      width: 140px;
      height: 40px;
    }

    .profile-details {
      flex-grow: 1;
      color: #333;
    }

    .profile-details h4 {
      margin-bottom: 20px;
      font-weight: 600;
    }

    .profile-details p {
      margin: 8px 0;
      font-weight: 500;
    }

    .profile-details p strong {
      display: inline-block;
      width: 80px;
      color: #000;
    }
  </style>
</head>

<body>
  <?php include 'sidebar.php'; ?>
  <div class="content p-4">
    <div class="profile-container">
      <div class="profile-image">
        <img src="<?= $_SESSION['foto'] ?>" alt="Foto Profil">
        <form action="upload_foto.php" method="post" enctype="multipart/form-data" class="upload-btn-wrapper">
          <label for="foto">Ganti Foto Profile</label>
          <input type="file" name="foto" id="foto" onchange="this.form.submit()">
        </form>
      </div>
      <div class="profile-details">
        <h4>Profile</h4>
        <p><strong>Nama :</strong> <span><?= htmlspecialchars($_SESSION['nama']); ?></span></p>
        <p><strong>NIM :</strong> <span><?= htmlspecialchars($_SESSION['nim']); ?></span></p>
        <p><strong>Email :</strong> <span><?= htmlspecialchars($_SESSION['email']); ?></span></p>
        <p><strong>Alamat :</strong> <span><?= htmlspecialchars($_SESSION['alamat']); ?></span></p>
        <p><strong>Status :</strong> <span><?= htmlspecialchars($_SESSION['status']); ?></span></p>
        </div>
      </div>
    </div>
  </div>
</body>

</html>