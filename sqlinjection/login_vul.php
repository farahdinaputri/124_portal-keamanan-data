<?php
// login_vul.php  (VERSI RENTAN — DEMO)
// NOTE: purposely vulnerable demo — do NOT deploy to public servers
session_start();

$dsn = 'mysql:host=127.0.0.1;dbname=praktek_sqli;charset=utf8mb4';
$dbUser = 'root';
$dbPass = '';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    try {
        $pdo = new PDO($dsn, $dbUser, $dbPass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

        // --- pola rentan: concatenation langsung dengan input user (demo only) ---
        $sql = "SELECT id, username, password, full_name FROM users_vul
                WHERE username = '" . $username . "' AND password = '" . $password . "'";
        $stmt = $pdo->query($sql);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['demo_mode'] = 'vul';
            header('Location: dashboard.php');
            exit;
        } else {
            $message = 'Username atau password salah.';
        }
    } catch (PDOException $e) {
        $message = 'Terjadi kesalahan server.';
    }
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Login — VERSI RENTAN (Demo)</title>

  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.8/css/line.css">

  <style>
    /* Tema terang / pastel — hanya CSS diubah, logika PHP tetap sama */
    :root{
      --bg:#f6fbff;                /* very light background */
      --panel:#ffffff;             /* card */
      --accent1:#60a5fa;           /* light-blue */
      --accent2:#a78bfa;           /* soft-violet */
      --text:#0f1724;
      --muted:#6b7280;
      --danger:#ef4444;
      --border:#eef3fb;
      --radius:14px;
      --shadow: 0 12px 30px rgba(16,24,40,0.06);
    }

    *{box-sizing:border-box}
    body{
      margin:0;
      min-height:100vh;
      display:flex;
      align-items:center;
      justify-content:center;
      font-family:'Poppins',system-ui,Segoe UI,Arial;
      background: linear-gradient(135deg,#f0f8ff 0%, #ffffff 100%);
      color:var(--text);
      padding:28px;
    }

    .card{
      width:100%;
      max-width:480px;
      background:var(--panel);
      border-radius:var(--radius);
      padding:30px;
      border:1px solid var(--border);
      box-shadow: var(--shadow);
      position:relative;
      overflow:hidden;
    }

    .brand {
      display:flex;
      align-items:center;
      gap:12px;
      margin-bottom:8px;
    }
    .brand .logo{
      width:54px;height:54px;border-radius:12px;
      display:flex;align-items:center;justify-content:center;
      background: linear-gradient(135deg,var(--accent1),var(--accent2));
      color:#fff;font-weight:700;font-size:20px;
    }
    h3{margin:0 0 8px 0;font-size:20px}
    p.lead{margin:0 0 18px 0;color:var(--muted);font-size:14px}

    form{display:block}
    label{display:block;margin-top:12px;font-size:13px;color:var(--muted)}
    input[type="text"], input[type="password"]{
      width:100%;
      padding:12px 14px;
      margin-top:8px;
      border-radius:10px;
      border:1px solid var(--border);
      background:#fbfdff;
      color:var(--text);
      font-size:14px;
      outline: none;
      transition: box-shadow .18s ease, background .18s ease, border-color .18s ease;
    }
    input:focus{
      box-shadow: 0 10px 30px rgba(96,165,250,0.12);
      background: #fff;
      border-color: var(--accent1);
    }

    .btn {
      margin-top:18px;
      width:100%;
      padding:12px;
      border-radius:10px;
      border:none;
      cursor:pointer;
      font-weight:600;
      font-size:15px;
      background: linear-gradient(90deg,var(--accent1),var(--accent2));
      color:#fff;
      box-shadow: 0 10px 30px rgba(96,165,250,0.16);
      transition: transform .14s ease, opacity .14s ease;
    }
    .btn:hover{transform: translateY(-3px); opacity:0.98}

    .message {
      margin-top:10px;
      padding:10px 12px;
      border-radius:8px;
      font-size:14px;
      background:#fff5f5;
      color:var(--danger);
      border:1px solid rgba(239,68,68,0.08);
    }
    .note {
      margin-top:14px;
      font-size:13px;
      color:var(--muted);
      background: #f8fafc;
      padding:10px 12px;
      border-radius:8px;
      border:1px solid var(--border);
    }

    .foot {
      margin-top:14px;
      display:flex;
      justify-content:space-between;
      align-items:center;
      gap:10px;
      color:var(--muted);
      font-size:13px;
    }

    .foot a{
      color:var(--accent2);
      font-weight:600;
      text-decoration:none;
    }

    /* subtle decorative shapes (light) */
    .card::before, .card::after{
      content:"";
      position:absolute;
      border-radius:50%;
      pointer-events:none;
      filter: blur(36px);
      opacity:0.12;
    }
    .card::before{
      width:220px;height:220px; right:-60px; top:-60px;
      background: radial-gradient(circle at 30% 30%, var(--accent2), transparent 40%);
    }
    .card::after{
      width:160px;height:160px; left:-40px; bottom:-40px;
      background: radial-gradient(circle at 60% 60%, var(--accent1), transparent 40%);
    }

    @media (max-width:520px){
      .card{padding:22px}
      .brand .logo{width:48px;height:48px}
    }
  </style>
</head>
<body>
  <div class="card" role="region" aria-label="Login demo rentan">
    <div class="brand">
      <div class="logo">PD</div>
      <div>
        <h3>Login — Demo Rentan</h3>
        <p class="lead">Halaman demo rentan (hanya untuk praktikum lokal).</p>
      </div>
    </div>

    <?php if (!empty($message)): ?>
      <div class="message"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <form method="post" action="">
      <label for="username">Username</label>
      <input id="username" name="username" type="text" autocomplete="off" required>

      <label for="password">Password</label>
      <input id="password" name="password" type="password" autocomplete="off" required>

      <button class="btn" type="submit"><i class="uil uil-sign-in-alt" style="margin-right:8px;"></i>Masuk</button>
    </form>

    <div class="foot">
      <div>Belum punya akun? <a href="register.php" style="color:var(--accent2);text-decoration:none;font-weight:600">Daftar</a></div>
      <div style="font-size:12px;color:var(--muted)">Mode: <strong style="color:var(--accent1)">RENTAN</strong></div>
    </div>

    <div class="note" role="note">
      Catatan: contoh ini sengaja rentan (string concatenation pada query & password plaintext). Jalankan hanya di lingkungan lokal yang terisolasi.
    </div>
  </div>
</body>
</html>
