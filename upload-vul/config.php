<?php
// config.php — versi stabil & siap pakai
// Hindari error "session already started" dan error koneksi

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

// Konfigurasi koneksi database
$host = '127.0.0.1';
$db   = 'upload_vul';   // pastikan database ini ada di phpMyAdmin
$user = 'root';          // ganti jika kamu pakai user lain
$pass = '';              // ganti sesuai password MySQL-mu
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    echo "<pre style='color:red; font-family:monospace'>";
    echo "❌ Koneksi database gagal!\n";
    echo "Pesan error: " . htmlspecialchars($e->getMessage()) . "\n\n";
    echo "💡 Coba langkah ini:\n";
    echo "1️⃣ Buka phpMyAdmin → buat database bernama `upload_vul`\n";
    echo "2️⃣ Pastikan user MySQL (`$user`) dan password (`$pass`) benar.\n";
    echo "3️⃣ Restart Laragon atau Apache lalu coba lagi.\n";
    echo "</pre>";
    exit;
}

// Fungsi proteksi halaman (login check)
function require_login() {
    if (!isset($_SESSION['user_id'])) {
        header('Location: index.php');
        exit();
    }
}
?>
