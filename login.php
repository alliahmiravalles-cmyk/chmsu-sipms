<?php
/**
 * Institutional Authentication Page (login.php)
 * Real Database Authentication with Role Credential Presets
 */
require_once __DIR__ . '/includes/auth.php';
get_db(); // Ensure DB initialized & seeded

if (current_auth_user()) {
    header('Location: dashboard.php');
    exit;
}

$pageTitle = "Portal Sign In";
$csrfToken = csrf_token();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="<?php echo htmlspecialchars($csrfToken); ?>">
  <title>Portal Sign In | Carlos Hilado Memorial State University</title>
  <link rel="icon" type="image/png" href="assets/images/chmsu-logo.png">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="assets/css/responsive.css">
  <style>
    .login-body {
      min-height: 100vh;
      background: radial-gradient(circle at 10% 20%, #041c10 0%, #0b4d2c 60%, #145a35 100%);
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      padding: 30px 20px;
      position: relative;
    }
    .login-card {
      background: #ffffff;
      border-radius: var(--radius-xl);
      box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.45);
      width: 100%;
      max-width: 480px;
      overflow: hidden;
      border: 1px solid rgba(255, 255, 255, 0.15);
      position: relative;
      z-index: 2;
    }
    .login-header {
      background: linear-gradient(135deg, var(--primary-navy-dark) 0%, var(--primary-navy) 100%);
      color: #fff;
      padding: 36px 30px 28px;
      text-align: center;
      border-bottom: 3px solid var(--accent-gold);
    }
    .login-header .crest {
      width: 72px;
      height: 72px;
      border-radius: 50%;
      background: #ffffff;
      padding: 3px;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 14px;
      box-shadow: 0 4px 16px rgba(0, 0, 0, 0.25);
      border: 2px solid var(--accent-gold);
    }
    .login-header .crest img {
      width: 100%;
      height: 100%;
      object-fit: contain;
      border-radius: 50%;
      display: block;
    }
    .login-header h2 { color: #ffffff; font-size: 1.4rem; margin-bottom: 4px; }
    .login-header p { color: #cbd5e1; font-size: 0.82rem; }
    .login-content { padding: 32px 30px; }
    .role-quick-presets {
      background: var(--bg-surface);
      border: 1px solid var(--border-light);
      border-radius: var(--radius-md);
      padding: 12px;
      margin-bottom: 22px;
    }
    .role-preset-btn {
      padding: 5px 10px;
      font-size: 0.74rem;
      border-radius: 4px;
      border: 1px solid var(--border-light);
      background: #fff;
      cursor: pointer;
      color: var(--text-main);
      transition: var(--transition);
      margin: 2px;
    }
    .role-preset-btn:hover, .role-preset-btn.active {
      background: var(--primary-navy);
      color: #fff;
      border-color: var(--primary-navy);
    }
    .password-toggle-wrap { position: relative; }
    .password-toggle-wrap input { padding-right: 40px; }
    .password-toggle-btn {
      position: absolute; right: 12px; top: 50%; transform: translateY(-50%);
      background: transparent; border: none; color: var(--text-light); cursor: pointer; font-size: 0.95rem;
    }
  </style>
</head>
<body class="login-body">

  <div style="margin-bottom: 20px; z-index:2; text-align:center;">
    <div class="badge badge-info" style="font-size:0.8rem; padding:6px 14px; background:rgba(255,255,255,0.12); color:#e2e8f0; border:1px solid rgba(255,255,255,0.2);">
      <i class="fa-solid fa-database"></i> Live Database Authentication &bull; Default Seed Password: <code style="color:#fde68a;">password123</code>
    </div>
  </div>

  <div class="login-card">
    <div class="login-header">
      <div class="crest">
        <img src="assets/images/chmsu-logo.png" alt="CHMSU Seal">
      </div>
      <h2>CHMSU Portal Sign In</h2>
      <p>Carlos Hilado Memorial State University &bull; Institutional Access</p>
    </div>

    <div class="login-content">
      <div class="role-quick-presets">
        <div style="font-size:0.72rem; font-weight:700; color:var(--primary-navy); text-transform:uppercase; margin-bottom:6px; letter-spacing:0.5px;">
          <i class="fa-solid fa-wand-magic-sparkles" style="color:var(--accent-gold);"></i> Quick Fill Seeded Role Accounts:
        </div>
        <div style="display:flex; flex-wrap:wrap; gap:4px;">
          <button type="button" class="role-preset-btn active" onclick="applyDemoPreset('admin', this)">Administrator</button>
          <button type="button" class="role-preset-btn" onclick="applyDemoPreset('personnel', this)">Publication Personnel</button>
          <button type="button" class="role-preset-btn" onclick="applyDemoPreset('contributor', this)">Faculty Contributor</button>
          <button type="button" class="role-preset-btn" onclick="applyDemoPreset('student', this)">Student User</button>
        </div>
      </div>

      <div id="loginFeedback" style="display:none; margin-bottom:16px;"></div>

      <form id="loginForm" onsubmit="handleLogin(event)">
        <div class="form-group">
          <label class="form-label required" for="loginUsername">Institutional Email</label>
          <div style="position:relative;">
            <i class="fa-regular fa-envelope" style="position:absolute; left:14px; top:50%; transform:translateY(-50%); color:var(--text-light);"></i>
            <input type="email" class="form-control" id="loginUsername" style="padding-left:38px;" value="a.sterling@university.edu" required>
          </div>
          <div class="form-hint" id="loginUsernameHint">Access Level: System Administrator</div>
        </div>

        <div class="form-group">
          <label class="form-label required" for="loginPassword">Password</label>
          <div class="password-toggle-wrap">
            <input type="password" class="form-control" id="loginPassword" value="password123" required>
            <button type="button" class="password-toggle-btn" id="togglePasswordBtn" onclick="togglePasswordVisibility()" aria-label="Toggle password visibility">
              <i class="fa-regular fa-eye" id="passwordEyeIcon"></i>
            </button>
          </div>
        </div>

        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px; font-size:0.82rem;">
          <label style="display:flex; align-items:center; gap:8px; cursor:pointer; color:var(--text-main);">
            <input type="checkbox" id="rememberMe" checked>
            <span>Remember this device</span>
          </label>
          <a href="#" onclick="openModal('forgotModal'); return false;" style="font-weight:600; color:var(--primary-navy);">
            Forgot password?
          </a>
        </div>

        <button type="submit" class="btn btn-primary btn-lg" id="signInSubmitBtn" style="width:100%; font-size:1rem; box-shadow:0 6px 18px var(--navy-glow);">
          <i class="fa-solid fa-right-to-bracket"></i>
          <span id="signInBtnText">Sign In to Dashboard</span>
        </button>
      </form>

      <div style="text-align:center; margin-top:24px; padding-top:20px; border-top:1px solid var(--border-light); font-size:0.82rem; color:var(--text-muted);">
        Looking for public announcements?
        <a href="index.php" style="font-weight:700; color:var(--accent-gold-dark);">
          Visit Public Portal &rarr;
        </a>
      </div>
    </div>
  </div>

  <!-- Modal: Forgot Password -->
  <div class="modal-backdrop" id="forgotModal">
    <div class="modal-window modal-sm">
      <div class="modal-header">
        <h3>Reset Institutional Password</h3>
        <button type="button" class="modal-close-btn" onclick="closeModal('forgotModal')">
          <i class="fa-solid fa-xmark"></i>
        </button>
      </div>
      <div class="modal-body">
        <p style="font-size:0.85rem; color:var(--text-muted); margin-bottom:16px;">
          Contact the University IT Directorate or Administrator to reset your account credentials. Default seeded accounts use <code>password123</code>.
        </p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" onclick="closeModal('forgotModal')">Understood</button>
      </div>
    </div>
  </div>

  <div id="toastContainer" class="toast-container" aria-live="polite"></div>

  <script src="assets/js/main.js"></script>
  <script>
    const demoRoles = {
      admin: { email: "a.sterling@university.edu", hint: "Role: Administrator (Full Operational & Decision Access)", name: "Dr. Alexander Sterling" },
      personnel: { email: "m.drake@university.edu", hint: "Role: Publication Personnel (Editorial & Content Review)", name: "Marcus Drake" },
      contributor: { email: "e.rostova@university.edu", hint: "Role: Faculty/Staff Contributor (Drafting & Submissions)", name: "Prof. Elena Rostova" },
      student: { email: "a.miravalles@student.university.edu", hint: "Role: Student User (Handbooks, Advisories & Feedback)", name: "Alliah Miravalles" }
    };

    function applyDemoPreset(roleKey, btn) {
      document.querySelectorAll('.role-preset-btn').forEach(b => b.classList.remove('active'));
      if (btn) btn.classList.add('active');
      const preset = demoRoles[roleKey];
      if (preset) {
        document.getElementById('loginUsername').value = preset.email;
        document.getElementById('loginPassword').value = 'password123';
        document.getElementById('loginUsernameHint').innerText = preset.hint;
      }
    }

    function togglePasswordVisibility() {
      const passInput = document.getElementById('loginPassword');
      const icon = document.getElementById('passwordEyeIcon');
      if (passInput.type === 'password') {
        passInput.type = 'text';
        icon.className = 'fa-regular fa-eye-slash';
      } else {
        passInput.type = 'password';
        icon.className = 'fa-regular fa-eye';
      }
    }

    async function handleLogin(e) {
      e.preventDefault();
      const email = document.getElementById('loginUsername').value.trim();
      const password = document.getElementById('loginPassword').value;
      const feedback = document.getElementById('loginFeedback');
      const btnText = document.getElementById('signInBtnText');
      const submitBtn = document.getElementById('signInSubmitBtn');

      submitBtn.disabled = true;
      btnText.innerHTML = `<i class="fa-solid fa-spinner fa-spin"></i> Authenticating...`;
      feedback.style.display = 'none';

      try {
        const res = await apiRequest('api/auth.php', {
          method: 'POST',
          body: JSON.stringify({ action: 'login', email, password })
        });
        feedback.style.display = 'block';
        feedback.innerHTML = `<div class="badge badge-published" style="width:100%; padding:10px; border-radius:6px; font-size:0.8rem;"><i class="fa-solid fa-circle-check"></i> Welcome, ${escapeHtml(res.user.name)}! Redirecting...</div>`;
        setTimeout(() => { window.location.href = res.redirect || 'dashboard.php'; }, 350);
      } catch (err) {
        feedback.style.display = 'block';
        feedback.innerHTML = `<div class="badge badge-rejected" style="width:100%; padding:10px; border-radius:6px; font-size:0.8rem;"><i class="fa-solid fa-circle-exclamation"></i> ${escapeHtml(err.message)}</div>`;
        submitBtn.disabled = false;
        btnText.innerText = 'Sign In to Dashboard';
      }
    }
  </script>
</body>
</html>
