<?php
// index.php — versi clean aesthetic terang ✨ (tone biru-ungu modern)
$allowed_pages = [
  'home'     => 'pages/home.php',
  'sql'      => 'sqlinjection/index.php',
  'sql_vul'  => 'sqlinjection/login_vul.php',
  'sql_safe' => 'sqlinjection/login_safe.php',
  'upload'   => 'upload-vul/index.php',
  'xss'      => 'xss/index.php',
  'access'   => 'broken-access-control/index.php'
];

$default = 'home';
$request = $_GET['page'] ?? $default;
$initial = array_key_exists($request, $allowed_pages) ? $allowed_pages[$request] : $allowed_pages[$default];

function is_active($key) {
    global $request;
    return $request === $key ? 'active' : '';
}
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8"/>
<meta name="viewport" content="width=device-width,initial-scale=1"/>
<title>Portal Keamanan Data — Viewer</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>
  :root{
    --left-bg:#f8fafc;
    --accent:#3b82f6;         /* biru utama */
    --accent-hover:#2563eb;   /* biru lebih tua saat hover */
    --muted:#6b7280;
    --border:#e5e7eb;
    --text:#1f2937;
    --bg-main:#f7f8fb;
    --grad:#6366f1;           /* ungu-biru gradasi */
  }
  *{box-sizing:border-box;margin:0;padding:0}
  body{
    font-family:'Inter',system-ui,sans-serif;
    display:flex;
    height:100vh;
    background:var(--bg-main);
    color:var(--text);
  }

  /* Sidebar */
  nav.sidebar{
    width:260px;
    background:var(--left-bg);
    color:#222;
    padding:20px;
    overflow:auto;
    box-shadow:2px 0 12px rgba(0,0,0,0.06);
  }

  nav.sidebar .brand{
    display:flex;
    align-items:center;
    gap:12px;
    margin-bottom:18px;
  }

  nav.sidebar .logo{
    width:48px;height:48px;
    border-radius:10px;
    background:linear-gradient(135deg,var(--accent),var(--grad));
    display:flex;align-items:center;justify-content:center;
    font-weight:700;color:#fff;font-size:18px;
  }

  nav.sidebar h2{
    margin:0;
    font-size:20px;
    font-weight:700;
  }

  nav.sidebar p{
    margin:6px 0 0;
    color:var(--muted);
    font-size:13px;
  }

  .menu{
    margin-top:15px;
  }

  .menu .section-title{
    margin:14px 0 6px;
    color:#9ca3af;
    font-size:12px;
    text-transform:uppercase;
    letter-spacing:0.5px;
  }

  .menu a{
    display:block;
    padding:10px 12px;
    border-radius:8px;
    color:var(--text);
    text-decoration:none;
    font-weight:500;
    margin-bottom:6px;
    transition:all .2s;
  }

  .menu a:hover{
    background:#e8f0fe;
    color:var(--accent-hover);
  }

  .menu a.active{
    background:linear-gradient(90deg,var(--accent),var(--grad));
    color:#fff;
  }

  /* quick small buttons for vuln/safe */
  .quick {
    display:flex;
    gap:8px;
    margin:8px 0 12px;
  }
  .quick a {
    display:inline-block;
    padding:6px 8px;
    border-radius:6px;
    font-size:13px;
    text-decoration:none;
    border:1px solid rgba(0,0,0,0.04);
    transition:0.2s;
  }
  .quick a.vuln { background:#fdf2f8; color:#be185d; }
  .quick a.safe { background:#eef2ff; color:#4338ca; }

  .quick a:hover { opacity:0.85; }

  .small{
    font-size:12px;
    color:#9ca3af;
    margin-top:16px;
    line-height:1.4;
  }

  /* Main area */
  .main{
    flex:1;
    display:flex;
    flex-direction:column;
  }

  .toolbar{
    padding:18px 22px;
    border-bottom:1px solid var(--border);
    background:#fff;
    font-weight:600;
    box-shadow:0 2px 8px rgba(0,0,0,0.04);
  }

  .viewer{
    flex:1;
    overflow:hidden;
    padding:16px;
    background:var(--bg-main);
  }

  iframe#viewerFrame{
    width:100%;
    height:100%;
    border:0;
    border-radius:14px;
    background:#fff;
    box-shadow:0 8px 24px rgba(0,0,0,0.1);
  }

  @media(max-width:860px){
    nav.sidebar{display:none}
    body{flex-direction:column;height:auto}
  }
</style>
</head>

<body>
  <nav class="sidebar" aria-label="Main menu">
    <div class="brand">
      <div class="logo">PD</div>
      <div>
        <h2>Portal Keamanan Data</h2>
        <p>Lab lokal — latihan web security</p>
      </div>
    </div>

    <div class="menu">
      <a class="<?= is_active('home') ?>" href="?page=home" data-page="home">Home</a>

      <div class="section-title">Labs</div>

      <a class="<?= is_active('sql') ?>" href="?page=sql" data-page="sql">SQL Injection</a>
      <div class="quick">
        <a class="vuln" href="?page=sql_vul" data-page="sql_vul">Vuln</a>
        <a class="safe" href="?page=sql_safe" data-page="sql_safe">Safe</a>
      </div>

      <a class="<?= is_active('upload') ?>" href="?page=upload" data-page="upload">File Upload</a>
      <a class="<?= is_active('xss') ?>" href="?page=xss" data-page="xss">XSS</a>
      <a class="<?= is_active('access') ?>" href="?page=access" data-page="access">Broken Access Control</a>

      <div class="small">
        ⚠️ Hanya jalankan di lingkungan lokal.  
        Kode ini dibuat untuk latihan keamanan web.
      </div>
    </div>
  </nav>

  <div class="main">
    <div class="toolbar">
      <strong id="pageTitle">Portal — Home</strong>
    </div>

    <div class="viewer">
      <iframe id="viewerFrame" src="<?= htmlspecialchars($initial) ?>" title="Module viewer"></iframe>
    </div>
  </div>

<script>
(function(){
  const allowed = {
    'home'    : '<?= addslashes($allowed_pages['home'] ?? '') ?>',
    'sql'     : '<?= addslashes($allowed_pages['sql'] ?? '') ?>',
    'sql_vul' : '<?= addslashes($allowed_pages['sql_vul'] ?? '') ?>',
    'sql_safe': '<?= addslashes($allowed_pages['sql_safe'] ?? '') ?>',
    'upload'  : '<?= addslashes($allowed_pages['upload'] ?? '') ?>',
    'xss'     : '<?= addslashes($allowed_pages['xss'] ?? '') ?>',
    'access'  : '<?= addslashes($allowed_pages['access'] ?? '') ?>'
  };

  const frame = document.getElementById('viewerFrame');
  const title = document.getElementById('pageTitle');

  function loadPage(key, push=true) {
    if (!allowed[key]) return;
    frame.src = allowed[key];
    title.textContent = 'Portal — ' + key.replace(/_/g,' ');
    document.querySelectorAll('.menu a').forEach(a => a.classList.remove('active'));
    const sidebarLink = document.querySelector('.menu a[data-page="'+key+'"]');
    if (sidebarLink) sidebarLink.classList.add('active');
    if (push) history.pushState({page:key}, '', '?page='+encodeURIComponent(key));
  }

  document.querySelectorAll('[data-page]').forEach(el=>{
    el.addEventListener('click', function(ev){
      ev.preventDefault();
      const key = this.getAttribute('data-page');
      loadPage(key, true);
    });
  });

  window.addEventListener('popstate', function(ev){
    const state = ev.state && ev.state.page ? ev.state.page : 'home';
    loadPage(state, false);
  });

  const initialKey = '<?= addslashes($request) ?>' || 'home';
  history.replaceState({page: initialKey}, '', '?page=' + encodeURIComponent(initialKey));
})();
</script>
</body>
</html>
