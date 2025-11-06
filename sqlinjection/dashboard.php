<?php
// dashboard.php (versi terang, selaras dengan tema login)
session_start();

// Terima login dari dua mode: safe & rentan
if (!isset($_SESSION['user_id']) && !isset($_SESSION['username'])) {
    header('Location: login_safe.php');
    exit;
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Dashboard — Portal Keamanan Data</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.8/css/line.css">

  <style>
    :root {
      --bg: linear-gradient(145deg, #eef5ff, #ffffff);
      --accent1: #60a5fa;
      --accent2: #a78bfa;
      --text: #1e293b;
      --muted: #6b7280;
    }

    * { box-sizing: border-box; }

    body {
      margin: 0;
      font-family: "Poppins", sans-serif;
      background: var(--bg);
      color: var(--text);
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      min-height: 100vh;
      text-align: center;
      padding: 20px;
    }

    h1 {
      font-size: 30px;
      font-weight: 700;
      background: linear-gradient(90deg, var(--accent1), var(--accent2));
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      margin-bottom: 10px;
    }

    p {
      font-size: 16px;
      color: var(--muted);
      margin: 6px 0;
    }

    .welcome {
      margin-top: 16px;
      font-size: 20px;
      color: var(--text);
      font-weight: 600;
    }

    .status {
      margin-top: 14px;
      font-size: 15px;
      background: #f0f7ff;
      color: #2563eb;
      padding: 10px 16px;
      border-radius: 10px;
      display: inline-flex;
      align-items: center;
      gap: 6px;
      box-shadow: 0 3px 8px rgba(37,99,235,0.1);
    }

    a.logout {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      margin-top: 28px;
      text-decoration: none;
      background: linear-gradient(90deg, var(--accent1), var(--accent2));
      color: white;
      font-weight: 600;
      padding: 12px 26px;
      border-radius: 30px;
      box-shadow: 0 6px 20px rgba(96,165,250,0.25);
      transition: transform .2s ease, box-shadow .2s ease;
      font-size: 15px;
    }

    a.logout:hover {
      transform: translateY(-2px);
      box-shadow: 0 10px 30px rgba(96,165,250,0.35);
    }

    footer {
      margin-top: 50px;
      font-size: 13px;
      color: var(--muted);
    }

    .icon {
      font-size: 20px;
    }
  </style>
</head>
<body>
  <h1>Dashboard</h1>
  <p>Selamat datang kembali,</p>
  <div class="welcome">
    <?= htmlspecialchars($_SESSION['full_name'] ?? $_SESSION['username']) ?>
  </div>

  <div class="status">
    <i class="uil uil-shield-check icon"></i>
    Mode demo: <strong><?= htmlspecialchars($_SESSION['demo_mode'] ?? 'safe') ?></strong>
  </div>

  <a href="logout.php" class="logout">
    <i class="uil uil-signout"></i> Logout
  </a>

  <footer>Portal Keamanan Data © 2025</footer>
</body>
</html>
