<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = $_POST['username'];
  $password = $_POST['password'];
  
  $sql = "SELECT * FROM admin WHERE username='" . $username . "' AND password='" . $password . "'";
  try {
    $result = $koneksi->query($sql);
    if ($result && $result->num_rows > 0) {
      $admin = $result->fetch_assoc();
      $_SESSION['username'] = $admin['username'];
      $_SESSION['is_admin'] = true;
      header("Location: admin_dashboard.php");
      exit;
    }
  } catch (Exception $e) {
  }

  $sql = "SELECT * FROM mahasiswa WHERE nim='" . $username . "' AND password='" . $password . "'";
  try {
    $result = $koneksi->query($sql);
    if ($result && $result->num_rows > 0) {
      $mahasiswa = $result->fetch_assoc();
      $_SESSION['nim'] = $mahasiswa['nim'];
      $_SESSION['nama'] = $mahasiswa['nama'];
      $_SESSION['email'] = $mahasiswa['email'];
      $_SESSION['alamat'] = $mahasiswa['alamat'];
      $_SESSION['status'] = $mahasiswa['status'];
      $_SESSION['foto'] = $mahasiswa['foto'];
      $_SESSION['is_admin'] = false;
      header("Location: dashboard.php");
      exit;
    }
  } catch (Exception $e) {
  }
  
  header("Location: index.php?error=1");
  exit;
}

header("Location: index.php");
exit;
