<?php
// Start session if needed
if (session_status() === PHP_SESSION_NONE) { session_start(); }

// Try to use your project's BASE_URL from config.php
$cfg = __DIR__ . '/config.php';
if (file_exists($cfg)) { require_once $cfg; }

// Build a safe base URL (fallback if BASE_URL not defined)
if (!defined('BASE_URL')) {
  $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
  $host   = $_SERVER['HTTP_HOST'] ?? 'localhost';
  $path   = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
  define('BASE_URL', $scheme . '://' . $host . ($path ? $path : ''));
}
$BASE = rtrim(BASE_URL, '/');

// ROUTES
$PATIENT_URL = $BASE . '/Nafisul1/Controller/user-login.php';
$DOCTOR_URL  = $BASE . '/Tihim/view/doctorLogin.php';
$ADMIN_URL   = $BASE . '/Rudro/view/auth/login.php';
$DISCORD_URL = 'https://discord.gg/mtB9w9nWZM';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Hospital Management System</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <style>
    :root{
      --bg:#f6f7f9; --ink:#0f172a; --muted:#64748b;
      --brand:#0d47a1; --brand-2:#1976d2; --discord:#5865F2;
      --card:#ffffff; --panel:linear-gradient(120deg,#dceeff,#ffffff);
      --hero:linear-gradient(120deg,#93bbd8,#ffd9d9);
      --radius:18px; --shadow:0 8px 24px rgba(0,0,0,.08);
      --shadow-lg:0 14px 36px rgba(0,0,0,.12); --maxw:1200px;
    }
    *{box-sizing:border-box}
    html,body{margin:0;padding:0}
    body{
      font:15px/1.6 system-ui,-apple-system,Segoe UI,Roboto,Ubuntu,Arial;
      color:var(--ink); background:var(--bg);
      min-height:100vh; display:flex; flex-direction:column;
    }

    /* Header / Navbar */
    .nav{position:sticky; top:0; z-index:20; background:#fff; border-bottom:1px solid #e5e7eb}
    .nav-inner{
      max-width:var(--maxw); margin:0 auto;
      display:flex; align-items:center; justify-content:space-between;
      gap:14px; padding:12px 20px;
    }
    .brand{display:flex; align-items:center; gap:10px; text-decoration:none; color:var(--ink); font-weight:700}
    .badge{width:34px; height:34px; border-radius:10px; display:grid; place-items:center; background:var(--brand); color:#fff; font-weight:800; box-shadow:0 6px 18px rgba(13,71,161,.35)}
    .nav-right{display:flex; align-items:center; gap:12px; flex-wrap:wrap}
    .menu{display:flex; gap:12px; align-items:center}
    .menu a{ text-decoration:none; color:var(--ink); padding:8px 10px; border-radius:10px; font-weight:600; cursor:pointer }
    .menu a.active, .menu a:hover{ background:#eef5ff; color:var(--brand-2) }

    .discord-btn{
      display:inline-flex; align-items:center; justify-content:center;
      width:40px; height:40px; border-radius:10px;
      background:var(--discord); color:#fff;
      transition:background .2s ease, transform .2s ease;
    }
    .discord-btn:hover{ background:#4752c4; transform:translateY(-2px) }

    .nav-actions a.admin{
      text-decoration:none; color:#fff; background:var(--brand-2);
      padding:10px 14px; border-radius:10px; font-weight:600;
    }

    /* Sections */
    section{ display:none; animation: fade .3s ease; }
    section.active{ display:block; }

    @keyframes fade { from{opacity:0; transform:translateY(10px)} to{opacity:1; transform:translateY(0)} }

    /* Hero */
    .hero{ background:var(--hero); padding:56px 20px; box-shadow: inset 0 -1px 0 rgba(0,0,0,.05) }
    .hero-inner{max-width:var(--maxw); margin:0 auto; text-align:center}
    .hero h1{margin:0 0 10px; font-size:clamp(28px,4vw,40px); line-height:1.2; color:#0d47a1}
    .hero p{margin:0 auto; max-width:800px; color:#243b53}

    /* Login Panel */
    .panel{max-width:var(--maxw); margin:28px auto; padding:0 20px; width:100%}
    .login-card{ background:var(--panel); border-radius:var(--radius); box-shadow:var(--shadow); padding:28px }
    .section-head{ display:flex; align-items:center; gap:12px; margin-bottom:8px }
    .section-head h2{ margin:0; font-size:18px; color:var(--brand-2) }
    .section-line{ flex:1; height:1px; background:#e5e7eb }
    .hint{ color:var(--muted); margin:6px 0 20px }

    .card-grid{ display:grid; gap:18px; grid-template-columns:repeat(3,minmax(0,1fr)) }
    @media (max-width:900px){ .card-grid{ grid-template-columns:repeat(2,minmax(0,1fr)) } }
    @media (max-width:600px){ .card-grid{ grid-template-columns:1fr } }

    .role-card{
      background:var(--card); border:1px solid #e5e7eb; border-radius:16px; padding:22px;
      display:flex; gap:14px; align-items:center; justify-content:space-between;
      box-shadow:0 6px 18px rgba(0,0,0,.05); transition:transform .15s ease, box-shadow .15s ease;
    }
    .role-card:hover{ transform: translateY(-4px); box-shadow:var(--shadow-lg) }
    .role-info{ display:flex; gap:14px; align-items:center }
    .icon{ width:44px; height:44px; border-radius:12px; display:grid; place-items:center; background:#eef5ff; color:var(--brand-2); font-weight:800 }
    .role-title{ margin:0; font-size:16px }
    .role-desc{ margin:2px 0 0; color:var(--muted); font-size:13px }
    .role-card a{ text-decoration:none; background:var(--brand-2); color:#fff; padding:10px 14px; border-radius:10px; font-weight:600 }
    .role-card a:hover{ filter:brightness(.95) }

    /* About & Help */
    .about, .help{ max-width:var(--maxw); margin:28px auto; background:#fcffbe; border-radius:var(--radius); box-shadow:var(--shadow); padding:26px }
    .about h3, .help h3{ margin:0 0 8px; font-size:18px }
    .about p, .help p{ margin:0; color:#222 }

    /* Footer */
    footer{ margin-top:auto; background:#000; color:#fff; text-align:center; padding:18px 10px; font-size:14px }
    footer a{ color:#fff; text-decoration:underline }

    /* Floating Discord */
    .discord-float {
      position:fixed; bottom:20px; right:20px;
      background:var(--discord); color:#fff;
      width:55px; height:55px; border-radius:50%;
      display:flex; align-items:center; justify-content:center;
      box-shadow:0 4px 15px rgba(0,0,0,.3);
      transition:background .2s ease, transform .2s ease;
      z-index:999;
    }
    .discord-float:hover { background:#4752c4; transform:scale(1.05) }
  </style>
</head>
<body>

  <!-- NAV -->
  <header class="nav">
    <div class="nav-inner">
      <a class="brand" href="#">
        <span class="badge">H</span> Hospital Management System
      </a>

      <div class="nav-right">
        <nav class="menu" aria-label="Primary">
          <a data-target="home-section" class="active">Home</a>
          <a data-target="about-section">About Us</a>
          <a data-target="help-section">Help</a>
        </nav>

        <a href="<?php echo $DISCORD_URL; ?>" target="_blank" class="discord-btn" title="Join our Discord">
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 245 240" width="22" height="22" fill="currentColor">
            <path d="M104.4 104.8c-5.7 0-10.2 5-10.2 11.1s4.6 11.1 10.2 11.1c5.7 0 10.2-5 10.2-11.1.1-6.1-4.5-11.1-10.2-11.1zm36.2 0c-5.7 0-10.2 5-10.2 11.1s4.6 11.1 10.2 11.1c5.7 0 10.2-5 10.2-11.1s-4.5-11.1-10.2-11.1z"/>
            <path d="M189.5 20h-134C24.8 20 10 34.7 10 52.3v135.4C10 205.3 24.8 220 42.5 220h114.2l-5.3-18.5 12.8 11.9 12.1 11.2 21.5 19V52.3C197.8 34.7 183 20 165.3 20z"/>
          </svg>
        </a>

        <div class="nav-actions">
          <a href="<?php echo htmlspecialchars($ADMIN_URL, ENT_QUOTES); ?>" class="admin">Admin Login</a>
        </div>
      </div>
    </div>
  </header>

  <!-- HOME -->
  <section id="home-section" class="active">
    <div class="hero">
      <div class="hero-inner">
        <h1>Smarter, Faster, Connected Healthcare</h1>
        <p>Streamline patient registration, doctor scheduling, billing, and administration in a secure, unified platform.</p>
      </div>
    </div>

    <main class="panel">
      <div class="login-card">
        <div class="section-head">
          <h2>Sign in to your workspace</h2>
          <div class="section-line"></div>
        </div>
        <p class="hint">Choose your role to continue.</p>

        <div class="card-grid">
          <div class="role-card">
            <div class="role-info">
              <div class="icon">P</div>
              <div>
                <h4 class="role-title">Patient Portal</h4>
                <p class="role-desc">Book appointments, view prescriptions, and track history.</p>
              </div>
            </div>
            <a href="<?php echo htmlspecialchars($PATIENT_URL, ENT_QUOTES); ?>">Patient Login</a>
          </div>

          <div class="role-card">
            <div class="role-info">
              <div class="icon">D</div>
              <div>
                <h4 class="role-title">Doctor Console</h4>
                <p class="role-desc">Manage schedules, records, and patient interactions.</p>
              </div>
            </div>
            <a href="<?php echo htmlspecialchars($DOCTOR_URL, ENT_QUOTES); ?>">Doctor Login</a>
          </div>

          <div class="role-card">
            <div class="role-info">
              <div class="icon">A</div>
              <div>
                <h4 class="role-title">Admin Dashboard</h4>
                <p class="role-desc">Oversee operations, billing, users, and reports.</p>
              </div>
            </div>
            <a href="<?php echo htmlspecialchars($ADMIN_URL, ENT_QUOTES); ?>">Admin Login</a>
          </div>
        </div>
      </div>
    </main>
  </section>

  <!-- ABOUT -->
  <section id="about-section" class="about">
    <h3>About HMS</h3>
    <p>The <strong>Hospital Management System (HMS)</strong> simplifies healthcare operations by unifying patient intake, appointments, clinical workflows, and billing.</p>
  </section>

  <!-- HELP -->
  <section id="help-section" class="help">
    <h3>Help</h3>
    <p>Need assistance? For login issues, contact <a href="Click on the Message ICON Above">support@hospitalms.com</a> | Quick reminder After Download make sure to keep the folder name "Hospital_Management_System" or else maybe the admin part won't work. Admin part has been completed by my teammate Rudro. As this was a group project tasks were divided. I will eventually solve any other logical errors time by time..</p>
  </section>

  <footer>
    <div>Contact: <a href="mailto:support@hospitalms.com">faiaz.nafisulhasan@gmail.com</a> | Phone: +880 1234-567890</div>
    <div>&copy; <?php echo date('Y'); ?> Hospital Management System. All rights reserved.</div>
  </footer>

  <!-- Floating Discord -->
  <a href="<?php echo $DISCORD_URL; ?>" target="_blank" class="discord-float" title="Join our Discord">
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 245 240" width="28" height="28" fill="currentColor">
      <path d="M104.4 104.8c-5.7 0-10.2 5-10.2 11.1s4.6 11.1 10.2 11.1c5.7 0 10.2-5 10.2-11.1.1-6.1-4.5-11.1-10.2-11.1zm36.2 0c-5.7 0-10.2 5-10.2 11.1s4.6 11.1 10.2 11.1c5.7 0 10.2-5 10.2-11.1s-4.5-11.1-10.2-11.1z"/>
      <path d="M189.5 20h-134C24.8 20 10 34.7 10 52.3v135.4C10 205.3 24.8 220 42.5 220h114.2l-5.3-18.5 12.8 11.9 12.1 11.2 21.5 19V52.3C197.8 34.7 183 20 165.3 20z"/>
    </svg>
  </a>

  <script>
    // Tab Navigation
    const menuLinks = document.querySelectorAll('.menu a');
    const sections = document.querySelectorAll('section');

    menuLinks.forEach(link => {
      link.addEventListener('click', () => {
        menuLinks.forEach(l => l.classList.remove('active'));
        link.classList.add('active');

        sections.forEach(sec => sec.classList.remove('active'));
        const target = document.getElementById(link.getAttribute('data-target'));
        if (target) target.classList.add('active');
      });
    });
  </script>

</body>
</html>
