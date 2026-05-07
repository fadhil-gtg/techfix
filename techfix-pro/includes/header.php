<?php
// includes/header.php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../config/database.php';

$siteName    = getSetting('site_name', 'TechFix Pro');
$siteTagline = getSetting('site_tagline', 'Service Center Elektronik Premium');
$sitePhone   = getSetting('site_phone', '+62 812-3456-7890');
$siteWA      = getSetting('site_whatsapp', '6281234567890');

$currentPage = basename($_SERVER['PHP_SELF'], '.php');
$baseUrl     = SITE_URL;

$flash = getFlash();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="description" content="<?= $siteName ?> — <?= $siteTagline ?>. Servis elektronik profesional, cepat, dan terpercaya di Surabaya." />
  <title><?= isset($pageTitle) ? $pageTitle . ' | ' : '' ?><?= $siteName ?></title>

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Barlow:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,400&family=Barlow+Condensed:wght@500;600;700;800;900&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet" />

  <!-- Bootstrap 5 -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" />

  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

  <!-- AOS Animation -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" />

  <!-- Custom CSS -->
  <link rel="stylesheet" href="<?= $baseUrl ?>/assets/css/style.css" />

  <!-- Favicon -->
  <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><rect width='100' height='100' rx='12' fill='%23C9A227'/><text y='.9em' font-size='72' x='12' fill='%23111'>⚡</text></svg>" />
</head>
<body class="tfp-body">

<!-- Loading Screen -->
<div id="loadingScreen">
  <div class="loader-inner">
    <div class="loader-logo">
      <i class="fas fa-bolt"></i>
    </div>
    <div class="loader-bar"><div class="loader-progress"></div></div>
  </div>
</div>

<!-- Flash Message -->
<?php if ($flash): ?>
<div class="tfp-flash tfp-flash-<?= $flash['type'] ?>" id="flashMsg">
  <i class="fas <?= $flash['type'] === 'success' ? 'fa-check-circle' : 'fa-exclamation-triangle' ?>"></i>
  <?= htmlspecialchars($flash['message']) ?>
  <button onclick="document.getElementById('flashMsg').remove()"><i class="fas fa-times"></i></button>
</div>
<?php endif; ?>

<!-- Top Bar -->
<div class="topbar">
  <div class="container">
    <div class="topbar-inner">
      <div class="topbar-left">
        <span><i class="fas fa-clock"></i> Senin–Sabtu 08.00–17.00</span>
        <span class="d-none d-md-inline"><i class="fas fa-map-marker-alt"></i> Jl. Raya Darmo No. 88, Surabaya</span>
      </div>
      <div class="topbar-right">
        <a href="tel:<?= $sitePhone ?>"><i class="fas fa-phone-alt"></i> <?= $sitePhone ?></a>
        <a href="https://wa.me/<?= $siteWA ?>" target="_blank" class="wa-link"><i class="fab fa-whatsapp"></i> WhatsApp</a>
      </div>
    </div>
  </div>
</div>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg tfp-navbar" id="mainNav">
  <div class="container">
    <a class="navbar-brand tfp-brand" href="<?= $baseUrl ?>/index.php">
      <div class="brand-icon"><i class="fas fa-bolt"></i></div>
      <div class="brand-text">
        <span class="brand-name"><?= $siteName ?></span>
        <span class="brand-sub"><?= $siteTagline ?></span>
      </div>
    </a>

    <button class="navbar-toggler tfp-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span></span><span></span><span></span>
    </button>

    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto">
        <?php
        $navItems = [
          'index'        => ['Beranda',   'fas fa-home'],
          'about'        => ['Tentang',   'fas fa-info-circle'],
          'services'     => ['Layanan',   'fas fa-tools'],
          'gallery'      => ['Galeri',    'fas fa-images'],
          'testimonials' => ['Testimoni', 'fas fa-star'],
          'contact'      => ['Kontak',    'fas fa-envelope'],
        ];
        foreach ($navItems as $page => [$label, $icon]):
          $active = ($currentPage === $page) ? 'active' : '';
        ?>
        <li class="nav-item">
          <a class="nav-link <?= $active ?>" href="<?= $baseUrl ?>/<?= $page === 'index' ? 'index.php' : $page . '.php' ?>">
            <i class="<?= $icon ?> me-1 d-lg-none"></i><?= $label ?>
          </a>
        </li>
        <?php endforeach; ?>
      </ul>
      <a href="<?= $baseUrl ?>/booking.php" class="btn-book-nav ms-lg-3">
        <i class="fas fa-calendar-check me-2"></i>Booking Sekarang
      </a>
    </div>
  </div>
</nav>

<!-- Main Content Start -->
<main id="mainContent">
