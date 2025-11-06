<?php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? AND password = ?");
    $stmt->execute([$username, $password]);
    $user = $stmt->fetch();

    if ($user) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $username;
        header('Location: dashboard.php');
        exit();
    } else {
        $error = "Username atau password salah!";
    }
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Login — Portal Demo</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
  <style>
    :root{
      --accentA: #00e5ff;
      --accentB: #ff2fb7;
      --cta: linear-gradient(90deg,var(--accentA),var(--accentB));
      --shadow: 0 12px 30px rgba(15,23,42,0.08);
      --muted: #6b7280;
      --radius: 14px;
    }

    *{box-sizing:border-box;margin:0;padding:0}
    body{
      min-height:100vh;
      display:flex;
      align-items:center;
      justify-content:center;
      font-family:Inter,system-ui,-apple-system,Segoe UI,Roboto,"Helvetica Neue",Arial;
      background:linear-gradient(180deg,#eef3fa,#f7fafc);
      color:#0f1724;
      -webkit-font-smoothing:antialiased;
      -moz-osx-font-smoothing:grayscale;
      padding:20px;
    }

    .card{
      width:100%;
      max-width:420px;
      background: linear-gradient(180deg, rgba(255,255,255,0.98), rgba(255,255,255,0.96));
      border-radius:var(--radius);
      padding:32px;
      box-shadow:var(--shadow);
      border:1px solid rgba(15,23,42,0.02);
      text-align:center;
    }

    .logo{
      width:68px;height:68px;
      background:linear-gradient(135deg,var(--accentA),var(--accentB));
      border-radius:16px;
      display:flex;align-items:center;justify-content:center;
      color:#fff;font-weight:700;font-size:22px;
      margin:0 auto 18px;
    }

    h2{margin:0 0 6px;font-size:24px;font-weight:700}
    p.desc{color:var(--muted);margin-bottom:22px;font-size:15px}

    label{display:block;font-size:13px;color:#374151;margin-bottom:8px;font-weight:600;text-align:left}
    input[type="text"],input[type="password"]{
      width:100%;padding:12px 14px;border-radius:10px;border:1px solid #e6eaf0;
      background:#fff;outline:none;font-size:15px;color:#0f1724;margin-bottom:14px;
      box-shadow:inset 0 1px 2px rgba(16,24,40,0.02);
      transition:border-color .15s,box-shadow .15s;
    }
    input:focus{border-color:#c7def5;box-shadow:0 6px 18px rgba(14,165,233,0.06)}

    .btn{
      display:inline-block;width:100%;
      padding:12px 18px;border-radius:12px;border:0;color:#fff;font-weight:700;
      background:var(--cta);cursor:pointer;text-decoration:none;font-size:15px;
      box-shadow:0 8px 20px rgba(79,33,130,0.08);
      margin-top:4px;
    }

    .note{margin-top:12px;color:var(--muted);font-size:14px}
    .link{color:#2563eb;text-decoration:none;font-weight:600}
    .link:hover{text-decoration:underline}

    .error{
      background:#fff1f2;color:#9f1239;border-radius:8px;padding:10px 12px;
      border:1px solid rgba(159,18,57,0.1);margin-bottom:14px;font-weight:600;text-align:left;
    }
  </style>
</head>
<body>
  <div class="card">
    <div class="logo">PD</div>
    <h2>Login</h2>
    <p class="desc">Masuk untuk memulai latihan. Gunakan akun dari tabel <code>users</code>.</p>

    <?php if (isset($error)) : ?>
      <div class="error" role="alert"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="post" autocomplete="off" novalidate>
      <label for="username">Username</label>
      <input id="username" name="username" type="text" required>

      <label for="password">Password</label>
      <input id="password" name="password" type="password" required>

      <button type="submit" class="btn">Masuk</button>

      <div class="note">
        Belum punya akun? <a class="link" href="register.php">Daftar sekarang</a>.
      </div>
    </form>
  </div>
</body>
</html>
