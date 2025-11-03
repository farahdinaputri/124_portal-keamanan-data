<?php
// index.php (root) - Menu utama: klik salah satu tile akan membuka modul yang sesuai
?><!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width,initial-scale=1"/>
  <title>Portal Keamanan Data — Menu Utama</title>

  <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.8/css/line.css">
  <link href="https://fonts.googleapis.com/css2?family=Roboto+Mono:wght@400;700&display=swap" rel="stylesheet">

  <style>
    :root{
      --bg:#030507;
      --neon:#00ff7f;
      --muted:#7fbfa0;
    }
    *{box-sizing:border-box}
    body{
      margin:0;
      min-height:100vh;
      font-family:'Roboto Mono', monospace;
      background:linear-gradient(180deg,#000814 0%, #020404 40%);
      color:#cfeee0;
      display:flex;
      align-items:center;
      justify-content:center;
      padding:30px;
    }

    .wrap{
      width:100%;
      max-width:1100px;
    }

    header{
      display:flex;
      justify-content:space-between;
      align-items:center;
      margin-bottom:22px;
    }
    .brand h1{margin:0;font-size:18px}
    .brand p{margin:0;color:var(--muted);font-size:13px}

    .grid{
      display:grid;
      grid-template-columns:repeat(2,1fr);
      gap:20px;
    }

    .tile{
      background:linear-gradient(180deg, rgba(255,255,255,0.02), rgba(255,255,255,0.01));
      border-radius:14px;
      padding:28px;
      border:1px solid rgba(0,255,127,0.06);
      box-shadow:0 10px 30px rgba(0,0,0,0.6);
      cursor:pointer;
      transition:transform .28s ease, box-shadow .28s ease;
      min-height:160px;
      display:flex;
      flex-direction:column;
      justify-content:space-between;
      text-decoration:none;
      color:inherit;
    }
    .tile:hover{transform:translateY(-12px); box-shadow:0 26px 50px rgba(0,255,127,0.08)}

    .icon{
      width:64px;height:64px;border-radius:10px;display:flex;align-items:center;justify-content:center;
      color:var(--neon);font-size:30px;border:1px solid rgba(0,255,127,0.08);background:rgba(0,255,127,0.02);
    }
    h3{margin:12px 0 6px}
    p{margin:0;color:#9ccfb6;font-size:13px}

    .meta{display:flex;align-items:center;gap:8px;margin-top:14px}
    .cta{margin-left:auto;padding:8px 12px;border-radius:8px;border:1px solid rgba(0,255,127,0.06);color:var(--neon);font-weight:700}

    footer{margin-top:18px;color:var(--muted);font-size:13px;text-align:center}
    @media (max-width:760px){
      .grid{grid-template-columns:1fr}
      body{padding:18px}
    }
  </style>
</head>
<body>
  <div class="wrap">
    <header>
      <div class="brand">
        <div>
          <h1>Portal Keamanan Data</h1>
          <p>Mode: Hacker • Praktikum — Kelompok 7</p>
        </div>
      </div>
      <div style="color:#9fffcf">© 2025 • Kelompok 7</div>
    </header>

    <main class="grid">
      <!-- Important: hrefs are relative to the project root -->
      <a class="tile" href="sqlinjection/" title="SQL Injection">
        <div>
          <div class="icon"><i class="uil uil-database"></i></div>
          <h3>SQL Injection</h3>
          <p>Masuk ke praktikum SQL Injection — simulasi dan mitigasi.</p>
        </div>
        <div class="meta">
          <div style="color:var(--muted)">Database</div>
          <div class="cta">Masuk</div>
        </div>
      </a>

      <a class="tile" href="upload-vul/" title="Upload Vulnerability">
        <div>
          <div class="icon"><i class="uil uil-file-upload"></i></div>
          <h3>Upload Vulnerability</h3>
          <p>Eksperimen celah upload file dan penerapan filter keamanan.</p>
        </div>
        <div class="meta">
          <div style="color:var(--muted)">File</div>
          <div class="cta">Masuk</div>
        </div>
      </a>

      <a class="tile" href="xss/" title="XSS">
        <div>
          <div class="icon"><i class="uil uil-shield-check"></i></div>
          <h3>XSS (Cross Site Scripting)</h3>
          <p>Simulasi XSS & metode pencegahannya (escaping, CSP, sanitasi).</p>
        </div>
        <div class="meta">
          <div style="color:var(--muted)">Web</div>
          <div class="cta">Masuk</div>
        </div>
      </a>

      <a class="tile" href="broken-access-control/" title="Broken Access Control">
        <div>
          <div class="icon"><i class="uil uil-lock-slash"></i></div>
          <h3>Broken Access Control</h3>
          <p>Pelajari kontrol akses yang salah konfigurasi & solusinya.</p>
        </div>
        <div class="meta">
          <div style="color:var(--muted)">Akses</div>
          <div class="cta">Masuk</div>
        </div>
      </a>
    </main>

    <footer>
      Anggota Kelompok 7: Iqbal Maulana Dhiti C2C023117 - M azrial aqli s.p C2C023130 - Farahdina Nayla Putri C2C023124


    </footer>
  </div>
</body>
</html>
