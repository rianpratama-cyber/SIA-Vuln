CREATE DATABASE IF NOT EXISTS sia;
USE sia;
CREATE TABLE IF NOT EXISTS mahasiswa (
  nim VARCHAR(20) PRIMARY KEY,
  nama VARCHAR(100),
  password VARCHAR(255),
  email VARCHAR(100),
  alamat VARCHAR(255),
  status VARCHAR(50),
  foto VARCHAR(255) DEFAULT 'img/user.png'
);
INSERT INTO mahasiswa (nim, nama, password, email, alamat, status)
VALUES (
    '21024109',
    'Yulita Tawalujan',
    '123456',
    'user@gmail.com',
    'Politeknik',
    'Mahasiswa Aktif'
  );
CREATE TABLE IF NOT EXISTS transkrip (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nim VARCHAR(20),
  kode_matkul VARCHAR(10),
  matkul VARCHAR(100),
  sks INT,
  nilai VARCHAR(2),
  FOREIGN KEY (nim) REFERENCES mahasiswa(nim)
);
INSERT INTO transkrip (nim, kode_matkul, matkul, sks, nilai)
VALUES ('21024109', 'TI401', 'Keamanan Jaringan', 3, 'A'),
  ('21024109', 'TI402', 'Pemrograman Web', 3, 'A');
CREATE TABLE IF NOT EXISTS admin (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) UNIQUE,
  password VARCHAR(255)
);
INSERT INTO admin (username, password)
VALUES ('admin', 'admin123');