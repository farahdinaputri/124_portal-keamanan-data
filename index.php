<?php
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
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>
  :root{
    --primary:#6366f1;
    --secondary:#3b82f6;
    --accent:#a855f7;
    --bg:#eef2ff;
    --glass:rgba(255,255,255,0.35);
    --text:#1f2937;
    --border:rgba(255,255,255,0.2);
  }
  *{box-sizing:border-box;margin:0;padding:0}
  body{
    font-family:'Poppins',sans-serif;
    display:flex;
    height:100vh;
    background:linear-gradient(135deg,#a5b4fc,#c084fc);
    color:var(--text);
    overflow:hidden;
  }

  /* Sidebar */
  nav.sidebar{
    width:270px;
    backdrop-filter:blur(18px);
    background:var(--glass);
    border-right:1px solid var(--border);
    color:#222;
    padding:24px 20px;
    box-shadow:4px 0 24px rgba(0,0,0,0.08);
    border-radius:0 24px 24px 0;
  }

  nav.sidebar .brand{
    display:flex;
    align-items:center;
    gap:12px;
    margin-bottom:20px;
  }

  .logo{
    width:50px;height:50px;
    border-radius:14px;
    background:linear-gradient(135deg,var(--primary),var(--accent));
    display:flex;
    align-items:center;
    justify-content:center;
    font-weight:700;
    color:#fff;
    font-size:20px;
    box-shadow:0 0 12px rgba(99,102,241,0.5);
  }

  h2{font-size:19px;margin:0;font-weight:700}
  p{margin:2px 0 0;font-size:12px;color:#6b7280}

  .menu{
    margin-top:24px;
  }

  .menu a{
    display:block;
    padding:10px 14px;
    border-radius:12px;
    color:var(--text);
    text-decoration:none;
    font-weight:500;
    margin-bottom:8px;
    transition:0.25s;
  }

  .menu a:hover{
    background:rgba(99,102,241,0.1);
    transform:translateX(4px);
  }

  .menu a.active{
    background:linear-gradient(90deg,var(--primary),var(--accent));
    color:#fff;
    box-shadow:0 4px 12px rgba(99,102,241,0.4);
  }

  .section-title{
    margin:18px 0 6px;
    color:#94a3b8;
    font-size:12px;
    text-transform:uppercase;
    letter-spacing:0.5px;
  }

  .quick {
    display:flex;
    gap:8px;
    margin:6px 0 12px;
  }

  .quick a {
    padding:6px 8px;
    border-radius:8px;
    font-size:12px;
    text-decoration:none;
    transition:0.2s;
  }
  .quick a.vuln { background:#fee2e2; color:#b91c1c; }
  .quick a.safe { background:#dbeafe; color:#1d4ed8; }
  .quick a:hover { opacity:0.8; }

  .small{
    font-size:11px;
    color:#9ca3af;
    margin-top:20px;
    line-height:1.4;
  }

  /* Main area */
  .main{
    flex:1;
    display:flex;
    flex-direction:column;
    backdrop-filter:blur(20px);
  }

  .toolbar{
    padding:20px 26px;
    background:rgba(255,255,255,0.5);
    font-weight:600;
    border-bottom:1px solid var(--border);
    display:flex;
    align-items:center;
    justify-content:space-between;
    box-shadow:0 2px 10px rgba(0,0,0,0.05);
  }

  .viewer{
    flex:1;
    padding:18px;
  }

  iframe#viewerFrame{
    width:100%;
    height:100%;
    border:0;
    border-radius:18px;
    background:rgba(255,255,255,0.8);
    box-shadow:0 8px 30px rgba(0,0,0,0.1);
  }

  @media(max-width:860px){
    nav.sidebar{display:none}
    body{flex-direction:column;height:auto}
  }

  .toolbar span{
    font-size:13px;
    color:#6b7280;
    font-weight:400;
  }
</style>
</head>

<body>
  <nav class="sidebar">
    <div class="brand">
      <div class="logo">PD</div>
      <div>
        <h2>Portal Keamanan</h2>
        <p>Lab latihan web security</p>
      </div>
    </div>

    <div class="menu">
      <a class="<?= is_active('home') ?>" href="?page=home" data-page="home">🏠 Home</a>

      <div class="section-title">Labs</div>

      <a class="<?= is_active('sql') ?>" href="?page=sql" data-page="sql">💾 SQL Injection</a>
      <div class="quick">
        <a class="vuln" href="?page=sql_vul" data-page="sql_vul">Vulnerable</a>
        <a class="safe" href="?page=sql_safe" data-page="sql_safe">Safe</a>
      </div>

      <a class="<?= is_active('upload') ?>" href="?page=upload" data-page="upload">📁 File Upload</a>
      <a class="<?= is_active('xss') ?>" href="?page=xss" data-page="xss">🧠 XSS</a>
      <a class="<?= is_active('access') ?>" href="?page=access" data-page="access">🔐 Access Control</a>

      <div class="small">
        ⚠️ Jalankan di lokal. Untuk pembelajaran keamanan web — bukan produksi.
      </div>
    </div>
  </nav>

  <div class="main">
    <div class="toolbar">
      <strong id="pageTitle">Portal — Home</strong>
      <span>UI versi Glass Neon 🌙</span>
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
