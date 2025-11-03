<?php
// index.php (upload-vul) — perbaikan: session_start + password_verify
session_start();
require 'config.php'; // pastikan file ini menginisialisasi $pdo dengan benar

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    // Ambil hash password berdasarkan username
    $stmt = $pdo->prepare("SELECT id, password FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && !empty($user['password']) && password_verify($password, $user['password'])) {
        // login success
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $username;
        header('Location: dashboard.php');
        exit();
    } else {
        $error = "Username atau password salah!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Login - Demo App</title>
    <style>
      body{font-family:Arial,monospace;background:#0b0f0b;color:#dfffe6;padding:30px}
      .card{background:#07100a;padding:20px;border-radius:8px;max-width:420px;margin:auto;border:1px solid rgba(0,255,127,0.06)}
      input{width:100%;padding:8px;margin:6px 0;border-radius:6px;border:1px solid #123}
      button{padding:10px 14px;border-radius:6px;border:none;background:#00ff7f;color:#002}
      .error{color:#ffb3b3}
    </style>
</head>
<body>
  <div class="card">
    <h2>Login</h2>
    <?php if (!empty($error)): ?>
      <p class="error"><?=htmlspecialchars($error)?></p>
    <?php endif; ?>
    <form method="post" autocomplete="off">
        <label>Username</label>
        <input type="text" name="username" required>
        <label>Password</label>
        <input type="password" name="password" required>
        <div style="margin-top:12px">
          <button type="submit">Login</button>
        </div>
    </form>
    <p style="font-size:13px;margin-top:10px;color:#9fbfa9">Belum punya akun? <a href="register.php" style="color:#bfffd9">Daftar</a></p>
  </div>
</body>
</html>
