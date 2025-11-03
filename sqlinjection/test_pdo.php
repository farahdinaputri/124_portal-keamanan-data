<?php
// test_pdo.php - debug koneksi DB (hapus setelah selesai)
$dsn = 'mysql:host=127.0.0.1;dbname=praktek_sqli;charset=utf8mb4';
$dbUser = 'root';
$dbPass = ''; // jika root punya password, ganti di sini

try {
    $pdo = new PDO($dsn, $dbUser, $dbPass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
    echo "PDO: koneksi berhasil. Database 'praktek_sqli' ditemukan.\n\n";

    // cek apakah tabel users_safe ada
    $res = $pdo->query("SHOW TABLES LIKE 'users_safe'")->fetch();
    if ($res) {
        echo "Tabel users_safe: ADA\n";
    } else {
        echo "Tabel users_safe: TIDAK ADA\n";
    }
} catch (Exception $e) {
    echo "<pre style='color:red'>Koneksi gagal:\n" . htmlspecialchars($e->getMessage()) . "</pre>";
}
