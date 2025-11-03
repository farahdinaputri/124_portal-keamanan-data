<?php
// index.php (di folder sqlinjection)
// Memastikan behaviour: bila user sudah login -> dashboard, kalau belum -> login page.

session_start();

// Jika kamu ingin mengecek session nyata:
if (!empty($_SESSION['user_id'])) {
    // Sudah login -> ke dashboard
    header('Location: dashboard.php');
    exit;
}

// Jika ingin langsung ke login_safe.php bila belum login:
header('Location: login_safe.php');
exit;

/* ----- Opsi alternatif (jika kamu ingin menampilkan menu kecil sebelum redirect)
   Kalau ingin menampilkan halaman index interaktif di dalam folder sqlinjection,
   hapus return di atas dan gunakan HTML di bawah ini, lalu sesuaikan linknya:

// ?>

<!doctype html>
<html lang="id">
<head><meta charset="utf-8"><title>SQL Injection — Menu</title></head>
<body>
  <h2>Modul SQL Injection</h2>
  <ul>
    <li><a href="dashboard.php">Dashboard</a></li>
    <li><a href="login_safe.php">Login (safe)</a></li>
    <li><a href="login_vul.php">Login (vulnerable)</a></li>
  </ul>
</body>
</html>

<?php
*/
