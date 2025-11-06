<?php
// login_safe.php (VERSI AMAN — tampilan rapi)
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
        $stmt = $pdo->prepare("SELECT id, username, password_hash, full_name FROM users_safe WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['demo_mode'] = 'safe';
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
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Login — Demo Aman</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.8/css/line.css">
  <style>
    :root {
      --bg-gradient: linear-gradient(145deg,#eef5ff 0%,#ffffff 100%);
      --panel:#fff;
      --border:#e5e9f0;
      --text:#1e293b;
      --muted:#6b7280;
      --accent1:#60a5fa;
      --accent2:#a78bfa;
      --error:#ef4444;
      --radius:18px;
      --shadow:0 10px 25px rgba(0,0,0,0.06);
    }
    *{box-sizing:border-box}
    body{
      margin:0;
      min-height:100vh;
      font-family:'Poppins',sans-serif;
      background:var(--bg-gradient);
      display:flex;
      align-items:center;
      justify-content:center;
      color:var(--text);
      padding:20px;
    }
    .card{
      width:100%;
      max-width:420px;
      background:var(--panel);
      border-radius:var(--radius);
      box-shadow:var(--shadow);
      border:1px solid var(--border);
      padding:36px 32px 26px;
      animation:fadeIn .6s ease;
    }
    @keyframes fadeIn{from{opacity:0;transform:translateY(12px)}to{opacity:1;transform:translateY(0)}}
    .logo{
      width:56px;height:56px;
      border-radius:16px;
      background:linear-gradient(135deg,var(--accent1),var(--accent2));
      display:flex;align-items:center;justify-content:center;
      font-weight:700;color:#fff;margin-bottom:14px;font-size:18px;
    }
    h3{margin:0;font-weight:700;font-size:20px;}
    p.lead{margin:6px 0 20px;color:var(--muted);font-size:14px;line-height:1.5;}
    label{display:block;font-size:13px;color:var(--muted);margin-top:14px;}
    input[type="text"],input[type="password"]{
      width:100%;padding:12px 14px;margin-top:6px;
      border-radius:10px;border:1px solid var(--border);
      background:#f9fafb;font-size:14px;color:var(--text);
      transition:border-color .2s,box-shadow .2s;
    }
    input:focus{outline:none;border-color:var(--accent1);box-shadow:0 0 0 3px rgba(96,165,250,.25);background:#fff;}
    .btn{
      margin-top:22px;width:100%;padding:12px;
      border:none;border-radius:10px;
      background:linear-gradient(90deg,var(--accent1),var(--accent2));
      color:#fff;font-weight:600;cursor:pointer;font-size:15px;
      display:flex;align-items:center;justify-content:center;
      transition:transform .15s,box-shadow .15s;
      box-shadow:0 6px 20px rgba(96,165,250,.25);
    }
    .btn:hover{transform:translateY(-3px);box-shadow:0 10px 26px rgba(96,165,250,.35);}
    .message{
      margin-top:12px;background:#fee2e2;color:var(--error);
      border:1px solid #fecaca;border-radius:10px;
      padding:10px 12px;font-size:14px;
    }
    .footer{
      margin-top:20px;color:var(--muted);font-size:13px;text-align:center;
    }
    .footer a{color:var(--accent2);font-weight:600;text-decoration:none;}
    .alert{
      margin-top:16px;background:#f8fafc;color:#334155;font-size:13px;
      border-radius:10px;padding:10px 12px;border:1px solid var(--border);
      display:flex;align-items:flex-start;gap:8px;line-height:1.5;
    }
    .alert i{color:#f59e0b;margin-top:2px;}
    code{background:#f3f4f6;padding:2px 4px;border-radius:4px;font-size:12px;}
  </style>
</head>
<body>
  <div class="card">
    <div class="logo">PD</div>
    <h3>Login — Demo Aman</h3>
    <p class="lead">
      Halaman ini aman dari SQL Injection.<br>
      Password disimpan menggunakan <code>bcrypt</code>.
    </p>

    <?php if (!empty($message)): ?>
      <div class="message"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <form method="post" action="" autocomplete="off">
      <label for="username">Username</label>
      <input id="username" name="username" type="text" required>

      <label for="password">Password</label>
      <input id="password" name="password" type="password" required>

      <button class="btn" type="submit">
        <i class="uil uil-shield-check" style="margin-right:8px;"></i> Masuk Aman
      </button>
    </form>

    <div class="footer">
      Belum punya akun? <a href="register_safe.php">Daftar</a> — Mode: <strong>AMAN</strong>
    </div>

    <div class="alert">
      <i class="uil uil-info-circle"></i>
      <span>Contoh ini <b>menggunakan prepared statement</b> untuk mencegah <code>SQL Injection</code>.<br>
      Gunakan kode ini di server publik dengan aman.</span>
    </div>
  </div>
</body>
</html>
