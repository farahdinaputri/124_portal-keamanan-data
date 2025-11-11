<?php
// pages/home.php — versi estetik & interaktif dengan dua mode: Vuln & Safe 💻⚡
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8"/>
<meta name="viewport" content="width=device-width,initial-scale=1"/>
<title>Home — Portal Keamanan Data</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
<style>
  :root{
    --bg:#f3f4ff;
    --card:#ffffffdd;
    --text:#1e1b4b;
    --muted:#6b7280;
    --primary:#6366f1;
    --accent:#a855f7;
    --shadow:0 10px 30px rgba(99,102,241,0.15);
    --radius:16px;
  }
  *{box-sizing:border-box;margin:0;padding:0}
  body{
    font-family:'Poppins',sans-serif;
    background:linear-gradient(135deg,#e0e7ff,#f3e8ff);
    color:var(--text);
    min-height:100vh;
    padding:36px 20px;
  }

  .container{
    max-width:1100px;
    margin:0 auto;
  }

  .hero{
    text-align:center;
    margin-bottom:40px;
  }

  .hero h1{
    font-size:34px;
    font-weight:700;
    background:linear-gradient(90deg,var(--primary),var(--accent));
    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;
    margin-bottom:10px;
  }

  .hero p{
    color:var(--muted);
    max-width:700px;
    margin:0 auto;
    font-size:15px;
    line-height:1.6;
  }

  /* Grid for cards */
  .grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
    gap:26px;
  }

  .card{
    background:var(--card);
    border-radius:var(--radius);
    padding:24px;
    box-shadow:var(--shadow);
    backdrop-filter:blur(10px);
    transition:transform .2s ease, box-shadow .2s;
  }

  .card:hover{
    transform:translateY(-6px);
    box-shadow:0 12px 32px rgba(99,102,241,0.25);
  }

  .card h2{
    font-size:20px;
    margin-bottom:10px;
  }

  .card p{
    font-size:14px;
    color:var(--muted);
    line-height:1.6;
    margin-bottom:14px;
  }

  .btn{
    display:inline-block;
    padding:10px 18px;
    border-radius:10px;
    font-weight:600;
    text-decoration:none;
    color:#fff;
    background:linear-gradient(90deg,var(--primary),var(--accent));
    box-shadow:0 4px 16px rgba(99,102,241,0.3);
    transition:transform .15s ease, box-shadow .15s ease;
  }

  .btn:hover{
    transform:translateY(-3px);
    box-shadow:0 8px 20px rgba(99,102,241,0.4);
  }

  /* Special style for Vuln / Safe */
  .vuln{
    background:linear-gradient(145deg,#fee2e2,#fecaca);
    color:#991b1b;
  }
  .safe{
    background:linear-gradient(145deg,#dbeafe,#e0e7ff);
    color:#1e3a8a;
  }

  .mode-section{
    margin-top:50px;
  }

  .mode-title{
    text-align:center;
    font-size:24px;
    font-weight:600;
    background:linear-gradient(90deg,var(--primary),var(--accent));
    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;
    margin-bottom:20px;
  }

  .mode-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(320px,1fr));
    gap:24px;
  }

  .mode-card{
    border-radius:var(--radius);
    padding:24px;
    color:#fff;
    position:relative;
    overflow:hidden;
    box-shadow:0 8px 24px rgba(0,0,0,0.1);
  }

  .mode-card h3{
    font-size:22px;
    margin-bottom:10px;
  }

  .mode-card p{
    font-size:14px;
    opacity:0.9;
    margin-bottom:16px;
  }

  .mode-card.vuln{
    background:linear-gradient(135deg,#ef4444,#f87171);
  }

  .mode-card.safe{
    background:linear-gradient(135deg,#3b82f6,#6366f1);
  }

  .mode-card .btn{
    background:#fff;
    color:#1e1b4b;
  }

  .footer{
    margin-top:50px;
    text-align:center;
    font-size:13px;
    color:#6b7280;
  }

  @media(max-width:700px){
    .hero h1{font-size:26px}
  }
</style>
</head>
<body>
  <div class="container">
    <section class="hero">
      <h1>Selamat Datang di Portal Keamanan Data 🔐</h1>
      <p>Latihan pengenalan celah keamanan web — pelajari cara kerja serangan umum seperti SQL Injection, XSS, Upload Vulnerability, dan Broken Access Control dalam versi aman & berisiko.</p>
    </section>

    <div class="grid">
      <div class="card">
        <h2>🎯 Tujuan Portal</h2>
        <p>Portal ini dirancang sebagai media latihan dan simulasi celah keamanan web di lingkungan lokal. Kamu bisa memahami perbedaan antara kode yang rentan (vulnerable) dan yang sudah diperbaiki (safe).</p>
        <a href="#" class="btn" onclick="goto('sql');return false">Mulai Latihan</a>
      </div>

      <div class="card">
        <h2>⚖️ Etika & Catatan</h2>
        <p>Gunakan hanya di lingkungan lokal. Dilarang menyebarkan atau menjalankan di server publik. Proyek ini ditujukan untuk edukasi keamanan siber.</p>
        <a href="#" class="btn" onclick="alert('Pastikan database & konfigurasi sudah siap.');return false">Cek Koneksi</a>
      </div>
    </div>

    <section class="mode-section">
      <h2 class="mode-title">Mode Pembelajaran</h2>
      <div class="mode-grid">
        <div class="mode-card vuln">
          <h3>🔥 Vulnerable Mode</h3>
          <p>Mode ini menampilkan versi aplikasi yang belum aman — digunakan untuk eksplorasi dan simulasi serangan nyata seperti SQL Injection, XSS, dan Upload Exploit.</p>
          <a href="#" class="btn" onclick="goto('sql_vul');return false">Lihat Contoh Rentan</a>
        </div>

        <div class="mode-card safe">
          <h3>🛡️ Safe Mode</h3>
          <p>Mode aman berisi versi aplikasi yang sudah diperbaiki. Kamu akan belajar bagaimana cara mencegah dan memitigasi serangan dengan penerapan kode yang benar.</p>
          <a href="#" class="btn" onclick="goto('sql_safe');return false">Lihat Versi Aman</a>
        </div>
      </div>
    </section>

    <div class="footer">© 2025 — Portal Keamanan Data | Mode: Vuln & Safe</div>
  </div>

<script>
function goto(page){
  try{
    if(window.parent && window.parent.location){
      const base = window.parent.location.pathname;
      window.parent.location.href = base + '?page=' + encodeURIComponent(page);
    }else{
      window.location.href='?page='+encodeURIComponent(page);
    }
  }catch(e){
    window.location.href='?page='+encodeURIComponent(page);
  }
}
</script>
</body>
</html>
