<?php
session_start();

// Database configuration
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'sia_dummy';

try {
    $koneksi = new mysqli($db_host, $db_user, $db_pass, $db_name);
    if ($koneksi->connect_error) {
        throw new Exception("Koneksi database gagal: " . $koneksi->connect_error);
    }
} catch (Exception $e) {
    error_log($e->getMessage());
    die("Terjadi kesalahan sistem. Silakan coba lagi nanti.");
}

$koneksi->set_charset("utf8mb4");

header("X-Frame-Options: DENY");
header("X-XSS-Protection: 1; mode=block");
header("X-Content-Type-Options: nosniff");
header("Referrer-Policy: strict-origin-when-cross-origin");
if(isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') {
    header("Strict-Transport-Security: max-age=31536000; includeSubDomains");
}

ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
if(isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') {
    ini_set('session.cookie_secure', 1);
}
ini_set('session.cookie_samesite', 'Strict');

if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > 1800)) {
    session_unset();
    session_destroy();
    header("Location: index.php?timeout=1");
    exit;
}
$_SESSION['last_activity'] = time();

if (!isset($_SESSION['created'])) {
    $_SESSION['created'] = time();
} else if (time() - $_SESSION['created'] > 1800) {
    session_regenerate_id(true);
    $_SESSION['created'] = time();
}

function sanitize_input($data) {
    global $koneksi;
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $koneksi->real_escape_string($data);
}

function validate_file_upload($file, $allowed_types = ['jpg', 'jpeg', 'png', 'gif']) {
    $file_extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $file_size = $file['size'];
    $max_size = 5 * 1024 * 1024;

    if ($file_size > $max_size) {
        return ['status' => false, 'message' => 'Ukuran file terlalu besar (maksimal 5MB)'];
    }

    if (!in_array($file_extension, $allowed_types)) {
        return ['status' => false, 'message' => 'Tipe file tidak diizinkan'];
    }

    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime_type = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    $allowed_mimes = [
        'image/jpeg',
        'image/png',
        'image/gif'
    ];

    if (!in_array($mime_type, $allowed_mimes)) {
        return ['status' => false, 'message' => 'Tipe file tidak valid'];
    }

    return ['status' => true, 'message' => 'File valid'];
}

function generate_token($length = 32) {
    return bin2hex(random_bytes($length));
}

function log_activity($user_id, $activity, $details = '') {
    global $koneksi;
    $stmt = $koneksi->prepare("INSERT INTO activity_logs (user_id, activity, details, ip_address) VALUES (?, ?, ?, ?)");
    $ip = $_SERVER['REMOTE_ADDR'];
    $stmt->bind_param("ssss", $user_id, $activity, $details, $ip);
    $stmt->execute();
    $stmt->close();
}
?> 
