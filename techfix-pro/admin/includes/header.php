<?php
// admin/includes/header.php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../../config/database.php';
requireAdminLogin();

$adminName = $_SESSION['admin_name'] ?? 'Admin';
$adminUser = $_SESSION['admin_username'] ?? 'admin';
$currentAdminPage = basename($_SERVER['PHP_SELF'], '.php');
$baseUrl  = SITE_URL;
$adminUrl = SITE_URL . '/admin';
$flash    = getFlash();

// Pending bookings count for badge
$pdo = getDB();
$pendingCount = $pdo->query("SELECT COUNT(*) FROM bookings WHERE status='pending'")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title><?= isset($pageTitle) ? $pageTitle . ' — ' : '' ?>Admin TechFix Pro</title>
  <link rel="preconnect" href="https://fonts.googleapis.com"/>
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
  <link href="https://fonts.googleapis.com/css2?family=Barlow:wght@300;400;500;600;700;800;900&family=Barlow+Condensed:wght@600;700;800;900&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>
  <link rel="stylesheet" href="<?= $baseUrl ?>/assets/css/admin.css"/>
  <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><rect width='100' height='100' rx='12' fill='%23C9A227'/><text y='.9em' font-size='72' x='12' fill='%23111'>⚡</text></svg>"/>
</head>
<body>

<?php if ($flash): ?>
<div class="admin-toast <?= $flash['type'] ?>" id="adminFlash">
  <i class="fas <?= $flash['type']==='success'?'fa-check-circle':'fa-exclamation-circle' ?>"
     style="color:<?= $flash['type']==='success'?'var(--success)':'var(--danger)' ?>;"></i>
  <span><?= htmlspecialchars($flash['message']) ?></span>
  <button onclick="this.parentNode.remove()" style="background:none;border:none;color:var(--text-muted);cursor:pointer;margin-left:auto;"><i class="fas fa-times"></i></button>
</div>
<script>setTimeout(()=>{ const f=document.getElementById('adminFlash'); if(f) f.remove(); }, 4000);</script>
<?php endif; ?>

<div class="admin-wrapper">

  <!-- Sidebar -->
  <aside class="admin-sidebar" id="adminSidebar">
    <div class="sidebar-brand">
      <div class="sidebar-brand-icon"><i class="fas fa-bolt"></i></div>
      <div>
        <div class="sidebar-brand-name">TechFix Pro</div>
        <div class="sidebar-brand-role">Admin Panel</div>
      </div>
    </div>

    <nav class="sidebar-nav">
      <div class="nav-group">
        <span class="nav-group-label">Utama</span>
        <a href="<?= $adminUrl ?>/dashboard.php" class="sidebar-link <?= $currentAdminPage==='dashboard'?'active':'' ?>">
          <i class="fas fa-chart-pie"></i> Dashboard
        </a>
      </div>

      <div class="nav-group">
        <span class="nav-group-label">Kelola Data</span>
        <a href="<?= $adminUrl ?>/bookings.php" class="sidebar-link <?= $currentAdminPage==='bookings'?'active':'' ?>">
          <i class="fas fa-calendar-check"></i> Booking
          <?php if ($pendingCount > 0): ?>
          <span class="nav-badge red"><?= $pendingCount ?></span>
          <?php endif; ?>
        </a>
        <a href="<?= $adminUrl ?>/services.php" class="sidebar-link <?= $currentAdminPage==='services'?'active':'' ?>">
          <i class="fas fa-tools"></i> Layanan
        </a>
        <a href="<?= $adminUrl ?>/testimonials.php" class="sidebar-link <?= $currentAdminPage==='testimonials'?'active':'' ?>">
          <i class="fas fa-star"></i> Testimoni
        </a>
        <a href="<?= $adminUrl ?>/gallery.php" class="sidebar-link <?= $currentAdminPage==='gallery'?'active':'' ?>">
          <i class="fas fa-images"></i> Galeri
        </a>
      </div>

      <div class="nav-group">
        <span class="nav-group-label">Sistem</span>
        <a href="<?= $baseUrl ?>/index.php" target="_blank" class="sidebar-link">
          <i class="fas fa-external-link-alt"></i> Lihat Website
        </a>
        <a href="<?= $adminUrl ?>/logout.php" class="sidebar-link" style="color:#F87171;" onclick="return confirm('Yakin ingin logout?')">
          <i class="fas fa-sign-out-alt" style="color:#F87171;"></i> Logout
        </a>
      </div>
    </nav>

    <div class="sidebar-footer">
      <div class="sidebar-admin-info">
        <div class="admin-avatar-sm"><?= strtoupper(substr($adminName,0,1)) ?></div>
        <div>
          <div class="admin-name-sm"><?= htmlspecialchars($adminName) ?></div>
          <div class="admin-role-sm">Administrator</div>
        </div>
        <a href="<?= $adminUrl ?>/logout.php" class="btn-logout-sm" onclick="return confirm('Logout?')" title="Logout">
          <i class="fas fa-sign-out-alt"></i>
        </a>
      </div>
    </div>
  </aside>

  <!-- Main -->
  <div class="admin-main" id="adminMain">

    <!-- Header -->
    <header class="admin-header">
      <button class="header-toggle" id="sidebarToggle" title="Toggle Sidebar">
        <i class="fas fa-bars"></i>
      </button>
      <div class="header-title">
        <?= $pageTitle ?? 'Dashboard' ?>
        <small><?= date('l, d F Y') ?></small>
      </div>
      <div class="header-actions">
        <div class="header-datetime d-none d-md-block" id="headerClock"></div>
        <a href="<?= $adminUrl ?>/bookings.php?status=pending" class="header-btn" title="Booking Baru">
          <i class="fas fa-bell"></i>
          <?php if ($pendingCount > 0): ?><span class="notif-dot"></span><?php endif; ?>
        </a>
        <a href="<?= $baseUrl ?>/index.php" target="_blank" class="header-btn" title="Lihat Website">
          <i class="fas fa-globe"></i>
        </a>
      </div>
    </header>

    <!-- Content Area -->
    <div class="admin-content">
