<?php
// pages/home.php
// Light / aesthetic theme untuk halaman Home (partial untuk iframe)
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8"/>
<meta name="viewport" content="width=device-width,initial-scale=1"/>
<title>Home — Portal Keamanan Data</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<style>
  :root{
    --bg: #f7fafc;         /* very light background */
    --panel: #ffffff;      /* card background */
    --muted: #6b7280;      /* muted text */
    --text: #0f1724;       /* primary text */
    --accent-1: #56ccf2;   /* cyan */
    --accent-2: #845ef7;   /* violet */
    --cta: linear-gradient(90deg, var(--accent-1), var(--accent-2));
    --soft-border: #e6edf3;
    --shadow: 0 12px 30px rgba(16,24,40,0.06);
    --radius: 14px;
  }

  *{box-sizing:border-box}
  html,body{height:100%;margin:0}
  body{
    font-family:'Inter', 'Poppins', system-ui, -apple-system, "Segoe UI", Roboto, Arial;
    background: linear-gradient(180deg, var(--bg), #ffffff);
    color:var(--text);
    padding:28px;
  }

  .wrap{
    max-width:1100px;
    margin:0 auto;
  }

  .hero{
    background:linear-gradient(180deg, rgba(255,255,255,0.95), rgba(255,255,255,0.97));
    border:1px solid var(--soft-border);
    border-radius:var(--radius);
    padding:36px;
    box-shadow:var(--shadow);
    text-align:center;
  }

  .title{
    font-size:34px;
    margin:0 0 10px;
    font-weight:700;
    background: var(--cta);
    -webkit-background-clip:text;
    background-clip:text;
    color:transparent;
    line-height:1.05;
  }

  .lead{
    margin:8px 0 22px;
    color:var(--muted);
    font-size:16px;
    max-width:900px;
    margin-left:auto;
    margin-right:auto;
  }

  .cta-row{margin-top:18px;display:flex;flex-wrap:wrap;gap:12px;justify-content:center}
  .btn{
    display:inline-block;
    padding:12px 18px;
    border-radius:12px;
    color:#fff;
    text-decoration:none;
    font-weight:600;
    background:var(--cta);
    box-shadow:0 8px 22px rgba(132,94,247,0.12);
    transition:transform .12s ease, box-shadow .12s;
  }
  .btn:hover{transform:translateY(-4px);box-shadow:0 18px 30px rgba(85,92,223,0.12)}

  .grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(300px,1fr));
    gap:20px;
    margin-top:28px;
  }

  .card{
    background:var(--panel);
    border-radius:12px;
    padding:22px;
    border:1px solid var(--soft-border);
    box-shadow:var(--shadow);
  }

  .card h3{margin:0 0 10px;font-size:18px}
  .card p{margin:0;color:var(--muted);line-height:1.6}

  .btn.ghost{
    background:#fff;
    color:var(--text);
    border:1px solid var(--soft-border);
    box-shadow:0 8px 18px rgba(16,24,40,0.03);
  }

  .footer-note{
    margin-top:28px;
    color:var(--muted);
    font-size:13px;
    text-align:center;
  }

  /* small screens */
  @media (max-width:720px){
    .hero{padding:20px}
    .title{font-size:26px}
    .wrap{padding:0 8px}
  }
</style>
</head>
<body>
  <div class="wrap">
    <section class="hero" aria-labelledby="home-title">
      <h1 id="home-title" class="title">Selamat datang — Portal Keamanan Data</h1>
      <p class="lead">Lab lokal untuk belajar celah web (SQLi, Upload, XSS, Broken Access Control). Gunakan tombol di bawah untuk langsung membuka modul di sebelah kanan tanpa membuka tab baru.</p>

      <div class="cta-row" role="group" aria-label="Quick modules">
        <a href="#" class="btn" onclick="goto('sql');return false">Buka SQL Injection</a>
        <a href="#" class="btn" onclick="goto('upload');return false">Buka File Upload</a>
        <a href="#" class="btn" onclick="goto('xss');return false">Buka XSS</a>
        <a href="#" class="btn" onclick="goto('access');return false">Buka Broken Access Control</a>
      </div>
    </section>

    <div class="grid" role="list" aria-label="Info cards">
      <article class="card" role="listitem" aria-labelledby="t-1">
        <h3 id="t-1">Tujuan</h3>
        <p>Portal ini dibuat untuk latihan pengenalan celah keamanan web di lingkungan terkendali. Setiap modul memiliki versi vulnerable (untuk eksplorasi) dan safe (untuk belajar mitigasi).</p>
        <div style="margin-top:14px">
          <a href="#" class="btn ghost" onclick="goto('sql');return false">Mulai latihan</a>
        </div>
      </article>

      <article class="card" role="listitem" aria-labelledby="t-2">
        <h3 id="t-2">Etika & Catatan</h3>
        <p>Gunakan hanya di lokal / lab. Jangan menjalankan atau mengunggah ke server publik. Latihan ini untuk tujuan edukasi dan etika profesional.</p>
        <div style="margin-top:14px">
          <a class="btn ghost" href="#" onclick="alert('Pastikan database sudah disiapkan dan file konfigurasi benar.');return false">Cek environment</a>
        </div>
      </article>
    </div>

    <div class="footer-note">Versi lab lokal • © 2025 • Jangan dipublikasikan</div>
  </div>

<script>
  // Fungsi untuk mengubah halaman utama (parent) tanpa membuka tab baru.
  // Akan mengarahkan parent (index.php) untuk memuat page yang diizinkan.
  function goto(page) {
    try {
      if (window.parent && window.parent.location) {
        const base = window.parent.location.pathname;
        window.parent.location.href = base + '?page=' + encodeURIComponent(page);
      } else {
        window.location.href = '?page=' + encodeURIComponent(page);
      }
    } catch (e) {
      window.location.href = '?page=' + encodeURIComponent(page);
    }
  }
</script>
</body>
</html>
