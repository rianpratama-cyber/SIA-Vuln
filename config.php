<?php
session_start();
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "sia";

$koneksi = new mysqli($host, $user, $pass, $dbname);

if ($koneksi->connect_error) {
  die("Koneksi gagal: " . $koneksi->connect_error);
}
