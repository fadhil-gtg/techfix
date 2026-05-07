<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once '../config/database.php';

// Redirect if already logged in
if (isAdminLoggedIn()) redirect(SITE_URL . '/admin/dashboard.php');

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        $error = 'Username dan password wajib diisi.';
    } else {
        $pdo  = getDB();
        $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ? LIMIT 1");
        $stmt->execute([$username]);
        $admin = $stmt->fetch();

        if ($admin && password_verify($password, $admin['password'])) {
            $_SESSION['admin_id']       = $admin['id'];
            $_SESSION['admin_username'] = $admin['username'];
            $_SESSION['admin_name']     = $admin['full_name'];

            // Update last login
            $pdo->prepare("UPDATE admins SET last_login = NOW() WHERE id = ?")->execute([$admin['id']]);

            flashMessage('success', 'Selamat datang kembali, ' . $admin['full_name'] . '!');
            redirect(SITE_URL . '/admin/dashboard.php');
        } else {
            $error = 'Username atau password salah.';
            // Delay brute-force
            sleep(1);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Login Admin — TechFix Pro</title>
  <link rel="preconnect" href="https://fonts.googleapis.com"/>
  <link href="https://fonts.googleapis.com/css2?family=Barlow:wght@400;500;600;700;800&family=Barlow+Condensed:wght@700;800;900&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>
  <link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/admin.css"/>
</head>
<body>
<div class="admin-login-page">
  <div class="login-card">
    <div class="login-logo">
      <div class="brand-icon"><i class="fas fa-bolt"></i></div>
      <span class="brand-name">TechFix Pro</span>
      <small>Admin Panel</small>
    </div>
    <p class="login-title">Masuk untuk mengelola sistem</p>

    <?php if ($error): ?>
    <div style="background:rgba(239,68,68,0.1);border:1px solid rgba(239,68,68,0.3);border-radius:6px;padding:12px 16px;color:#F87171;font-size:13px;margin-bottom:20px;display:flex;align-items:center;gap:8px;">
      <i class="fas fa-exclamation-circle"></i><?= htmlspecialchars($error) ?>
    </div>
    <?php endif; ?>

    <form method="POST" class="admin-form">
      <div class="mb-4">
        <label>Username</label>
        <div style="position:relative;">
          <input type="text" name="username" class="form-control" placeholder="Masukkan username"
                 value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required autofocus
                 style="padding-left:40px !important;">
          <i class="fas fa-user" style="position:absolute;left:14px;top:50%;transform:translateY(-50%);color:var(--text-muted);font-size:14px;"></i>
        </div>
      </div>
      <div class="mb-4">
        <label>Password</label>
        <div style="position:relative;">
          <input type="password" name="password" id="passwordInput" class="form-control" placeholder="Masukkan password" required
                 style="padding-left:40px !important;padding-right:44px !important;">
          <i class="fas fa-lock" style="position:absolute;left:14px;top:50%;transform:translateY(-50%);color:var(--text-muted);font-size:14px;"></i>
          <button type="button" id="togglePwd" style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;color:var(--text-muted);cursor:pointer;font-size:14px;">
            <i class="fas fa-eye" id="togglePwdIcon"></i>
          </button>
        </div>
      </div>
      <button type="submit" style="width:100%;background:var(--gold);color:#000;font-size:14px;font-weight:700;letter-spacing:1px;text-transform:uppercase;padding:14px;border:none;border-radius:var(--radius-sm);cursor:pointer;display:flex;align-items:center;justify-content:center;gap:8px;transition:var(--transition);"
              onmouseover="this.style.background='var(--gold-light)'"
              onmouseout="this.style.background='var(--gold)'">
        <i class="fas fa-sign-in-alt"></i> Masuk ke Panel Admin
      </button>
    </form>

    <div style="margin-top:24px;text-align:center;font-size:12px;color:var(--text-muted);font-family:var(--font-mono);">
      <i class="fas fa-shield-alt text-gold me-1"></i>
      Akses terbatas untuk administrator resmi
    </div>
    <div style="margin-top:12px;text-align:center;">
      <a href="<?= SITE_URL ?>/index.php" style="font-size:12px;color:var(--text-muted);">
        <i class="fas fa-arrow-left me-1"></i>Kembali ke Website
      </a>
    </div>
  </div>
</div>
<script>
const togglePwd = document.getElementById('togglePwd');
if (togglePwd) {
  togglePwd.addEventListener('click', () => {
    const input = document.getElementById('passwordInput');
    const icon  = document.getElementById('togglePwdIcon');
    if (input.type === 'password') { input.type = 'text'; icon.className = 'fas fa-eye-slash'; }
    else { input.type = 'password'; icon.className = 'fas fa-eye'; }
  });
}
</script>
</body>
</html>
