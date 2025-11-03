<?php
// C:\laragonn\www\Portal_Keamanan_Data\xss\index.php
// Simple index: jika sudah login -> dashboard.php, kalau belum -> login.php
// Jika file dashboard/login tidak ada akan fallback ke post_vul.php

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

// Prioritas file yang ingin dijalankan saat user membuka folder
$targets = [
    'dashboard.php',
    'login.php',
    'post_vul.php',
    'post_safe.php'
];

foreach ($targets as $t) {
    if (file_exists(__DIR__ . DIRECTORY_SEPARATOR . $t)) {
        // jika dashboard ada dan user belum login, arahkan ke login
        if ($t === 'dashboard.php') {
            if (!empty($_SESSION['user_id'])) {
                header('Location: dashboard.php');
                exit;
            } else {
                // jika ada login.php, pakai itu
                if (file_exists(__DIR__ . DIRECTORY_SEPARATOR . 'login.php')) {
                    header('Location: login.php');
                    exit;
                }
                header('Location: dashboard.php');
                exit;
            }
        } else {
            header('Location: ' . $t);
            exit;
        }
    }
}

// Jika tidak ada target yang ditemukan tampil pesan informatif
http_response_code(404);
echo "<h2>File index tidak ditemukan</h2>";
echo "<p>Folder ini berisi file, tapi tidak ada file index yang bisa dijalankan otomatis.</p>";
echo "<p>Periksa apakah <code>login.php</code> atau <code>dashboard.php</code> ada di folder ini.</p>";
exit;
