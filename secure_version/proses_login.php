<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = $_POST['username'];
  $password = $_POST['password'];
  
  $stmt = $koneksi->prepare("SELECT * FROM admin WHERE username = ?");
  $stmt->bind_param("s", $username);
  $stmt->execute();
  $result = $stmt->get_result();
  
  if ($result->num_rows > 0) {
    $admin = $result->fetch_assoc();
    if (password_verify($password, $admin['password'])) {
      session_regenerate_id(true);
      $_SESSION['user_token'] = bin2hex(random_bytes(32));
      $_SESSION['username'] = $admin['username'];
      $_SESSION['is_admin'] = true;
      $_SESSION['last_activity'] = time();
      
      $log_stmt = $koneksi->prepare("INSERT INTO login_logs (username, status, ip_address) VALUES (?, 'success', ?)");
      $log_stmt->bind_param("ss", $username, $_SERVER['REMOTE_ADDR']);
      $log_stmt->execute();
      
      header("Location: admin_dashboard.php");
      exit;
    }
  }

  $stmt = $koneksi->prepare("SELECT * FROM mahasiswa WHERE nim = ?");
  $stmt->bind_param("s", $username);
  $stmt->execute();
  $result = $stmt->get_result();
  
  if ($result->num_rows > 0) {
    $mahasiswa = $result->fetch_assoc();
    if (password_verify($password, $mahasiswa['password'])) {
      session_regenerate_id(true);
      $_SESSION['user_token'] = bin2hex(random_bytes(32));
      $_SESSION['nim'] = $mahasiswa['nim'];
      $_SESSION['nama'] = $mahasiswa['nama'];
      $_SESSION['email'] = $mahasiswa['email'];
      $_SESSION['alamat'] = $mahasiswa['alamat'];
      $_SESSION['status'] = $mahasiswa['status'];
      $_SESSION['foto'] = $mahasiswa['foto'];
      $_SESSION['is_admin'] = false;
      $_SESSION['last_activity'] = time();
      
      $log_stmt = $koneksi->prepare("INSERT INTO login_logs (username, status, ip_address) VALUES (?, 'success', ?)");
      $log_stmt->bind_param("ss", $username, $_SERVER['REMOTE_ADDR']);
      $log_stmt->execute();
      
      header("Location: dashboard.php");
      exit;
    }
  }
  
  $log_stmt = $koneksi->prepare("INSERT INTO login_logs (username, status, ip_address) VALUES (?, 'failed', ?)");
  $log_stmt->bind_param("ss", $username, $_SERVER['REMOTE_ADDR']);
  $log_stmt->execute();
  
  sleep(1);
  
  header("Location: index.php?error=1");
  exit;
}

header("Location: index.php");
exit; 
