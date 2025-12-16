<?php
session_start();

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'] ?? 'user';
$fullname = $_SESSION['fullname'] ?? $username;
$profile_photo = $_SESSION['profile_photo'] ?? 'upload/default.png'; // default photo
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Dashboard - Kenya Power E-Billing</title>

  <!-- Bootstrap (only for utilities) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- FontAwesome icons -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

  <!-- Google Font -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">

  <!-- Chart.js -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

  <style>
    :root{
      --kp-blue: #002B7F;
      --kp-blue-2: #0057B7;
      --kp-yellow: #FCD000;
      --bg: #F5F7FA;
      --card: #fff;
      --muted: #6b7280;
      --shadow: 0 8px 22px rgba(2,6,23,0.08);
      --border-radius: 14px;
    }

    /* DARK MODE OVERRIDES (applied with .dark class on body) */
    body.dark {
      --bg: #0b1220;
      --card: #0f1724;
      --muted: #94a3b8;
      --shadow: 0 8px 30px rgba(2,6,23,0.6);
    }

    html,body {
      height:100%;
      margin:0;
      font-family: 'Inter', system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
      background:var(--bg);
      color: #081225;
      -webkit-font-smoothing:antialiased;
      -moz-osx-font-smoothing:grayscale;
    }
    body.dark { color: #e6eef8; }

    /* Topbar */
    .topbar {
      height:64px;
      background: linear-gradient(90deg,var(--kp-blue),var(--kp-blue-2));
      color:white;
      display:flex;
      align-items:center;
      justify-content:space-between;
      padding:0 20px;
      gap:20px;
      position:fixed;
      top:0;left:0;right:0;
      z-index:60;
      box-shadow:0 2px 8px rgba(0,0,0,0.12);
    }
    .topbar .left { display:flex; align-items:center; gap:14px; }
    .brand {
      display:flex; align-items:center; gap:10px; color:white; text-decoration:none;
    }
    .brand img { height:40px; width:40px; object-fit:contain; border-radius:6px; background:white; padding:6px; }
    .brand h4 { margin:0; font-size:18px; font-weight:700; letter-spacing:0.2px; }
    .topbar .actions { display:flex; align-items:center; gap:10px; }

    /* Sidebar */
    .sidebar {
      width:260px;
      position:fixed;
      top:64px; left:0; bottom:0;
      background:linear-gradient(180deg,var(--kp-blue),var(--kp-blue-2));
      padding:18px 14px;
      color:white;
      transition: transform .35s cubic-bezier(.2,.9,.2,1), width .2s;
      overflow:auto;
      z-index:50;
    }
    .sidebar.collapsed { transform:translateX(-280px); }
    .nav-item {
      display:flex; align-items:center; gap:12px; padding:12px 12px; border-radius:8px;
      color:rgba(255,255,255,0.95); text-decoration:none; margin-bottom:6px;
      transition: background .18s, transform .18s;
      font-weight:600;
    }
    .nav-item:hover { background:rgba(255,255,255,0.08); transform:translateX(4px); }
    .nav-item.active { background: rgba(252,208,0,0.18); color: #07244a; }

    /* Main */
    .main {
      margin-left:260px;
      padding:92px 28px 40px;
      transition: margin-left .35s;
    }
    .main.full { margin-left:0; }

    /* Profile card */
    .profile-card {
      display:flex; gap:18px; align-items:center;
      background:var(--card); border-radius:var(--border-radius);
      padding:16px; box-shadow:var(--shadow);
    }
    .profile-card img { width:76px; height:76px; border-radius:50%; object-fit:cover; border:3px solid rgba(255,255,255,0.08); }

    /* Hero */
    .hero {
      margin-top:18px; overflow:hidden;
      background-image: linear-gradient(90deg, rgba(0,27,80,0.9), rgba(0,87,183,0.85)), url('assets/bg-hero.jpg');
      background-size:cover; background-position:center;
      padding:34px; border-radius:18px; color:white; box-shadow:var(--shadow);
      position:relative;
    }
    .hero h1 { margin:0 0 10px; font-size:28px; font-weight:700; }
    .hero p { margin:0; opacity:0.95; font-size:15px; }

    /* Dashboard cards grid */
    .cards {
      display:grid;
      grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
      gap:20px; margin-top:22px;
    }
    .card {
      background:var(--card); border-radius:14px; padding:20px;
      box-shadow:var(--shadow); transition: transform .28s, box-shadow .28s;
      min-height:140px; display:flex; flex-direction:column; justify-content:space-between;
    }
    .card:hover { transform: translateY(-8px); box-shadow: 0 18px 40px rgba(2,6,23,0.12); }
    .card .meta { display:flex; align-items:center; gap:14px; }
    .card .meta .icon {
      width:64px; height:64px; border-radius:12px; display:flex; align-items:center; justify-content:center;
      font-size:26px; color:white;
    }
    .card .meta .title { font-size:16px; font-weight:700; }
    .card .meta .desc { color:var(--muted); font-size:13px; margin-top:6px; font-weight:500; }

    /* colored icons */
    .bg-blue { background: linear-gradient(135deg,#0057B7,#002B7F); }
    .bg-green { background: linear-gradient(135deg,#27AE60,#1E8B4F); }
    .bg-orange { background: linear-gradient(135deg,#F2994A,#F4B84D); }

    .card .cta { margin-top:12px; }
    .btn-kp { background:var(--kp-blue-2); color:white; border:0; padding:10px 14px; border-radius:10px; font-weight:700; }
    .btn-kp:hover { background:#003f7d; }

    /* mini stats row */
    .stats {
      display:flex; gap:12px; margin-top:18px;
      flex-wrap:wrap;
    }
    .stat {
      flex:1; min-width:180px; background:var(--card); padding:14px; border-radius:12px; box-shadow:var(--shadow);
      display:flex; align-items:center; gap:12px;
    }

    /* footer */
    footer.site-footer { margin-top:36px; color:var(--muted); text-align:center; padding:18px 6px; }

    /* loading overlay */
    #loadingOverlay {
      position:fixed; inset:0; background:linear-gradient(180deg, rgba(2,27,80,0.95), rgba(0,87,183,0.95));
      z-index:9999; display:flex; align-items:center; justify-content:center; flex-direction:column; color:white;
    }
    .loader {
      width:86px; height:86px; border-radius:50%; display:grid; place-items:center; background:rgba(255,255,255,0.06);
      box-shadow:0 8px 30px rgba(0,0,0,0.3);
      animation:spin 2.6s linear infinite;
      border:6px solid rgba(255,255,255,0.06);
      border-top-color:var(--kp-yellow);
    }
    @keyframes spin { to { transform: rotate(360deg); } }

    /* responsive tweaks */
    @media (max-width: 992px) {
      .sidebar { transform: translateX(-260px); } /* collapsed by default on small screens */
      .main { margin-left:0; padding:86px 16px; }
      .topbar .brand h4 { display:none; }
      .topbar .brand img { height:36px; }
      .menu-btn { display:inline-block; }
    }

    /* small screen show/hide toggles */
    .menu-btn { display:none; font-size:22px; color:white; cursor:pointer; background:none; border:none; }
    .user-menu { position:relative; }
    .dropdown-menu.custom { min-width:200px; right:0; left:auto; }

  </style>
</head>
<body>

<!-- LOADING OVERLAY -->
<div id="loadingOverlay" role="status" aria-hidden="false">
  <div class="loader" aria-hidden="true"></div>
  <div style="margin-top:14px; font-weight:600;">Kenya Power — Initializing dashboard...</div>
</div>

<!-- TOPBAR -->
<header class="topbar" role="banner">
  <div class="left">
    <button class="menu-btn" id="menuBtn" aria-label="Toggle menu"><i class="fa fa-bars"></i></button>
    <a class="brand" href="dashboard.php" aria-label="Home">
      <img src="assets/kenya power logo_bg.png" alt="Logo">
      <h4>Kenya Power</h4>
    </a>
  </div>

  <div class="actions">
    <!-- search (optional) -->
    <div style="display:flex; align-items:center; gap:12px;">
      <div class="me-2" style="color: white; font-weight:700; background:var(--kp-yellow); padding:6px 10px; border-radius:18px; color:#07244a;">
        USSD *881#
      </div>

      <!-- dark mode toggle -->
      <button id="themeToggle" title="Toggle dark mode" class="btn btn-sm" style="background:transparent; color:white; border:1px solid rgba(255,255,255,0.08);">
        <i id="themeIcon" class="fa fa-moon"></i>
      </button>

      <!-- user -->
      <div class="user-menu dropdown ms-2">
        <a href="profile.php" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
          <img src="assets/Businessman profile_bg.jpg?= htmlspecialchars($profile_photo) ?>" alt="avatar" style="width:40px; height:40px; border-radius:50%; object-fit:cover; border:2px solid rgba(255,255,255,0.12);">        
        </a>
        <ul class="dropdown-menu dropdown-menu-end custom">
          <li><a class="dropdown-item" href="profile.php"><i class="fa fa-user me-2"></i> Profile</a></li>
          <li><hr class="dropdown-divider"></li>
          <li><a class="dropdown-item text-danger" href="logout.php"><i class="fa fa-sign-out-alt me-2"></i> Logout</a></li>
        </ul>
      </div>
    </div>
  </div>
</header>

<!-- SIDEBAR -->
<nav class="sidebar" id="sidebar" aria-label="Primary">
  <a class="nav-item active" href="dashboard.php"><i class="fa fa-house fa-fw"></i> Dashboard</a>
  <a class="nav-item" href="profile.php"><i class="fa fa-user-circle fa-fw"></i> My Profile</a>
  <a class="nav-item" href="profile_settings.php"><i class="fa fa-user-gear fa-fw"></i> Profile Settings</a>
  <a class="nav-item" href="customers.php"><i class="fa fa-users fa-fw"></i> Customers</a>
  <a class="nav-item" href="bills.php"><i class="fa fa-file-invoice-dollar fa-fw"></i> Bills</a>
  <a class="nav-item" href="reports.php"><i class="fa fa-chart-line fa-fw"></i> Reports</a>
  <a class="nav-item" href="settings.php"><i class="fa fa-gear fa-fw"></i> System Settings</a>
  <div style="height:12px;"></div>
  <a class="nav-item" href="logout.php"><i class="fa fa-sign-out-alt fa-fw"></i> Logout</a>
</nav>

<!-- MAIN -->
<main class="main" id="main" role="main">

  <!-- profile row -->
  <div class="d-flex align-items-center justify-content-between mb-3">
    <div style="flex:1;">
      <div class="profile-card">
        <img src="assets/Businessman profile_bg.jpg?= htmlspecialchars($profile_photo) ?>" alt="Profile photo">
        <div>
          <div style="font-weight:700; font-size:18px;"><?= htmlspecialchars($fullname) ?></div>
          <div style="color:var(--muted); font-size:13px;">@<?= htmlspecialchars($username) ?></div>
        </div>
      </div>
    </div>
    <div style="margin-left:18px; display:flex; gap:10px; align-items:center;">
      <div class="text-muted" style="font-size:13px;">Today: <strong><?= date('M d, Y') ?></strong></div>
    </div>
  </div>

  <!-- hero -->
  <section class="hero" aria-labelledby="hero-title">
    <div>
      <h1 id="hero-title">Welcome back, <?= htmlspecialchars($fullname) ?> 👋</h1>
      <p>Manage electricity billing, customers, meter data and payment reports from one place.</p>
    </div>
  </section>

  <!-- cards -->
  <section class="cards" aria-label="Quick actions and stats">
    <!-- Customers -->
    <div class="card">
      <div class="meta">
        <div class="icon bg-blue"><i class="fa fa-users fa-2x"></i></div>
        <div>
          <div class="title">Total Customers</div>
          <div class="desc">View and manage registered customers</div>
        </div>
      </div>
      <div class="cta" style="display:flex; justify-content:space-between; align-items:center;">
        <div style="font-weight:700; font-size:20px;">1,248</div>
        <div><a href="customers.php" class="btn-kp">Open</a></div>
      </div>
    </div>

    <!-- Billing -->
    <div class="card">
      <div class="meta">
        <div class="icon bg-green"><i class="fa fa-file-invoice-dollar fa-2x"></i></div>
        <div>
          <div class="title">Billing</div>
          <div class="desc">Create, preview and send bills</div>
        </div>
      </div>
      <div class="cta" style="display:flex; justify-content:space-between; align-items:center;">
        <div style="font-weight:700; font-size:20px;">432</div>
        <div><a href="bills.php" class="btn-kp" style="background:#27AE60;">Open</a></div>
      </div>
    </div>

    <!-- Reports -->
    <div class="card">
      <div class="meta">
        <div class="icon bg-orange"><i class="fa fa-chart-line fa-2x"></i></div>
        <div>
          <div class="title">Reports</div>
          <div class="desc">Payment & usage analytics</div>
        </div>
      </div>
      <div class="cta" style="display:flex; justify-content:space-between; align-items:center;">
        <div style="font-weight:700; font-size:20px;">7</div>
        <div><a href="reports.php" class="btn-kp" style="background:#F2994A;">Open</a></div>
      </div>
    </div>

    <!-- Quick create -->
    <div class="card">
      <div class="meta">
        <div class="icon bg-blue"><i class="fa fa-plus fa-2x"></i></div>
        <div>
          <div class="title">Quick Create</div>
          <div class="desc">New customer, new bill or invoice</div>
        </div>
      </div>
      <div class="cta" style="display:flex; gap:8px;">
        <a href="add_customer.php" class="btn-kp">New Customer</a>
        <a href="add_bill.php" class="btn-kp" style="background:#27AE60;">New Bill</a>
      </div>
    </div>
  </section>

  <!-- chart + stats row -->
  <div style="display:grid; grid-template-columns: 1fr 340px; gap:20px; margin-top:22px;">
    <div style="background:var(--card); border-radius:12px; padding:18px; box-shadow:var(--shadow);">
      <div style="display:flex; justify-content:space-between; align-items:center;">
        <div style="font-weight:700;">Electricity Usage (last 12 months)</div>
        <div style="color:var(--muted); font-size:13px;">kWh</div>
      </div>
      <canvas id="usageChart" style="margin-top:12px; height:260px;"></canvas>
    </div>

    <div style="display:flex; flex-direction:column; gap:14px;">
      <div style="background:var(--card); border-radius:12px; padding:16px; box-shadow:var(--shadow);">
        <div style="font-weight:700;">Outstanding Balance</div>
        <div style="font-size:24px; margin-top:8px;">KES 128,450</div>
        <div style="color:var(--muted); margin-top:6px;">Overdue invoices and unpaid bills</div>
      </div>

      <div style="background:var(--card); border-radius:12px; padding:16px; box-shadow:var(--shadow);">
        <div style="font-weight:700;">Active Meters</div>
        <div style="font-size:24px; margin-top:8px;">6,520</div>
        <div style="color:var(--muted); margin-top:6px;">Smart & legacy meters</div>
      </div>
    </div>
  </div>

  <!-- footer -->
  <footer class="site-footer">
    <div style="max-width:960px; margin:20px auto 6px; color:var(--muted); font-size:13px;">
      © <?= date('Y') ?> Kenya Power E-Billing • All rights reserved • <a href="#" style="color:var(--kp-blue-2);">Privacy</a> • <a href="#" style="color:var(--kp-blue-2);">Help</a>
    </div>
  </footer>
</main>

<!-- SCRIPTS -->
<script>
  // ---------------- LOADING OVERLAY ----------------
  window.addEventListener('load', () => {
    const overlay = document.getElementById('loadingOverlay');
    setTimeout(() => {
      overlay.style.transition = 'opacity .45s';
      overlay.style.opacity = '0';
      overlay.setAttribute('aria-hidden','true');
      setTimeout(()=> overlay.remove(), 600);
    }, 700); // keep slightly visible for UX
  });

  // ---------------- SIDEBAR TOGGLE ----------------
  const menuBtn = document.getElementById('menuBtn');
  const sidebar = document.getElementById('sidebar');
  const main = document.getElementById('main');

  menuBtn?.addEventListener('click', () => {
    sidebar.classList.toggle('collapsed');
    main.classList.toggle('full');
  });

  // make sidebar hidden by default on small screens
  function handleResize(){
    if(window.innerWidth <= 992){
      sidebar.classList.add('collapsed');
      main.classList.add('full');
    } else {
      sidebar.classList.remove('collapsed');
      main.classList.remove('full');
    }
  }
  window.addEventListener('resize', handleResize);
  handleResize();

  // ---------------- THEME (dark/light) ----------------
  const themeToggle = document.getElementById('themeToggle');
  const themeIcon = document.getElementById('themeIcon');
  const preferred = localStorage.getItem('kp_theme') || 'light';
  document.documentElement.setAttribute('data-theme', preferred);
  if(preferred === 'dark'){ document.body.classList.add('dark'); themeIcon.className='fa fa-sun'; }
  else { themeIcon.className='fa fa-moon'; }

  themeToggle?.addEventListener('click', () => {
    if(document.body.classList.contains('dark')){
      document.body.classList.remove('dark');
      themeIcon.className='fa fa-moon';
      localStorage.setItem('kp_theme','light');
    } else {
      document.body.classList.add('dark');
      themeIcon.className='fa fa-sun';
      localStorage.setItem('kp_theme','dark');
    }
  });

  // ---------------- CHART ----------------
  const ctx = document.getElementById('usageChart').getContext('2d');
  // sample data - replace with server values via AJAX or embedded PHP JSON
  const labels = ["Jan","Feb","Mar","Apr","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec"];
  const data = {
    labels,
    datasets: [
      {
        label: 'Usage (kWh)',
        data: [480,520,610,590,720,680,700,750,790,820,840,900],
        fill:true,
        backgroundColor: function(context){
          const gradient = context.chart.ctx.createLinearGradient(0,0,0,300);
          gradient.addColorStop(0,'rgba(0,87,183,0.24)');
          gradient.addColorStop(1,'rgba(0,87,183,0.02)');
          return gradient;
        },
        borderColor: '#0057B7',
        tension:0.25,
        pointBackgroundColor:'#fff',
        pointBorderColor:'#0057B7',
        pointRadius:4,
      }
    ]
  };
  const usageChart = new Chart(ctx, {
    type:'line',
    data,
    options:{
      responsive:true,
      plugins:{
        legend:{ display:false },
        tooltip:{ mode:'index', intersect:false }
      },
      scales:{
        x:{ grid:{ display:false } },
        y:{ grid:{ color:'rgba(15,23,42,0.06)' } }
      }
    }
  });
</script>

<!-- Bootstrap JS for dropdowns (optional) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>