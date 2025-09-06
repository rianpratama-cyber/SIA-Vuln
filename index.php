<?php session_start(); ?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>Login - SIA</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

  <style>
    body {
      background-image: url('img/background-image.jpg');
      background-size: cover;
      background-position: center;
    }

    .login-card {
      background-color: rgba(11, 9, 54, 0.8);
      border-radius: 1rem;
      padding: 2rem;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
    }

    .icon {
      font-size: 48px;
    }

    .text-blue-dark {
      color: rgba(2, 6, 24, 0.8);
    }
  </style>
</head>

<body class="d-flex align-items-center justify-content-center vh-100">
  <div class="login-card">
    <div class="text-center mb-4">
      <h5 class="mt-2 text-white">SISTEM INFORMASI AKADEMIK</h5>
    </div>
    
    <?php if (isset($_GET['error'])): ?>
      <div class="alert alert-danger">Login gagal! Username/NIM atau password salah.</div>
    <?php endif; ?>
    
    <form action="proses_login.php" method="post">
      <div class="mb-3">
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-person"></i></span>
          <input type="text" class="form-control" name="username" placeholder="Username Admin / NIM Mahasiswa" required>
        </div>
      </div>
      <div class="mb-3">
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
          <input type="password" class="form-control" name="password" placeholder="Password" required>
        </div>
      </div>
      <button type="submit" class="text-blue-dark btn btn-warning w-100 fw-bold">Masuk</button>
    </form>
  </div>

</body>

</html>