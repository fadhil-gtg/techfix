<?php
require_once 'config/database.php';
if (session_status() === PHP_SESSION_NONE) session_start();

$slug = sanitize($_GET['slug'] ?? '');
if (!$slug) { header('Location: services.php'); exit; }

$pdo  = getDB();
$stmt = $pdo->prepare("SELECT * FROM services WHERE slug=? AND is_active=1");
$stmt->execute([$slug]);
$service = $stmt->fetch();
if (!$service) { header('Location: services.php'); exit; }

$features = json_decode($service['features'] ?? '[]', true) ?: [];

// Related testimonials
$tStmt = $pdo->prepare("SELECT * FROM testimonials WHERE service_id=? AND is_active=1 LIMIT 3");
$tStmt->execute([$service['id']]);
$testimonials = $tStmt->fetchAll();

$pageTitle = htmlspecialchars($service['name']);
require_once 'includes/header.php';
?>

<section class="page-hero">
  <div class="container">
    <div class="page-hero-content" data-aos="fade-up">
      <div class="breadcrumb-custom mb-3">
        <a href="index.php">Beranda</a><span class="mx-2">/</span>
        <a href="services.php">Layanan</a><span class="mx-2">/</span>
        <span><?= htmlspecialchars($service['name']) ?></span>
      </div>
      <div class="d-flex align-items-center gap-3 mb-3">
        <div class="service-card-icon" style="margin:0;width:52px;height:52px;">
          <i class="fas <?= htmlspecialchars($service['icon']) ?>"></i>
        </div>
        <h1><?= htmlspecialchars($service['name']) ?></h1>
      </div>
      <?php if ($service['price_min']): ?>
      <div class="price-range mt-2">
        <i class="fas fa-tag me-1"></i>
        Mulai <?= formatRupiah($service['price_min']) ?> — <?= formatRupiah($service['price_max']) ?>
      </div>
      <?php endif; ?>
    </div>
  </div>
</section>

<section class="section section-darker">
  <div class="container">
    <div class="row g-5">

      <!-- Content -->
      <div class="col-lg-8" data-aos="fade-right">
        <div class="section-label mb-3"><span>Tentang Layanan</span></div>
        <div style="color:var(--text-secondary);font-size:16px;line-height:1.9;">
          <?= $service['description'] ?>
        </div>

        <?php if (!empty($features)): ?>
        <div class="mt-5">
          <h3 class="section-title" style="font-size:26px;">Yang <span class="accent">Termasuk</span></h3>
          <div class="gold-divider"></div>
          <div class="row g-3 mt-3">
            <?php foreach ($features as $feat): ?>
            <div class="col-md-6">
              <div class="why-item">
                <div class="why-icon"><i class="fas fa-check-circle"></i></div>
                <div class="why-content">
                  <h4 style="font-size:15px;margin-bottom:0;"><?= htmlspecialchars($feat) ?></h4>
                </div>
              </div>
            </div>
            <?php endforeach; ?>
          </div>
        </div>
        <?php endif; ?>

        <?php if (!empty($testimonials)): ?>
        <div class="mt-5">
          <h3 class="section-title" style="font-size:26px;">Ulasan <span class="accent">Pelanggan</span></h3>
          <div class="gold-divider"></div>
          <div class="row g-3 mt-3">
            <?php foreach ($testimonials as $t): ?>
            <div class="col-md-6">
              <div class="testimonial-card">
                <div class="stars"><?php for ($s=0;$s<$t['rating'];$s++): ?><i class="fas fa-star"></i><?php endfor; ?></div>
                <p class="testimonial-text" style="font-size:14px;">"<?= htmlspecialchars($t['message']) ?>"</p>
                <div class="testimonial-author">
                  <div class="author-avatar"><?= strtoupper(substr($t['customer_name'],0,1)) ?></div>
                  <div>
                    <div class="author-name"><?= htmlspecialchars($t['customer_name']) ?></div>
                    <div class="author-info"><?= htmlspecialchars($t['device_type']??'') ?></div>
                  </div>
                </div>
              </div>
            </div>
            <?php endforeach; ?>
          </div>
        </div>
        <?php endif; ?>
      </div>

      <!-- Sidebar -->
      <div class="col-lg-4" data-aos="fade-left">
        <div style="position:sticky;top:80px;">
          <!-- Booking Card -->
          <div class="service-card mb-4">
            <div class="section-label"><span>Booking Layanan Ini</span></div>
            <p style="font-size:14px;color:var(--text-muted);">Jadwalkan servis perangkat Anda sekarang. Proses mudah, transparan, dan bergaransi.</p>
            <?php if ($service['duration']): ?>
            <div class="duration-badge mb-3"><i class="fas fa-clock"></i>Estimasi: <?= htmlspecialchars($service['duration']) ?></div>
            <?php endif; ?>
            <a href="booking.php?service_id=<?= $service['id'] ?>" class="btn-gold w-100 justify-content-center mb-3">
              <i class="fas fa-calendar-check me-2"></i>Booking Sekarang
            </a>
            <a href="https://wa.me/<?= getSetting('site_whatsapp') ?>?text=Halo%20TechFix%20Pro,%20saya%20tertarik%20dengan%20layanan%20<?= urlencode($service['name']) ?>." target="_blank" class="btn-outline-gold w-100 justify-content-center">
              <i class="fab fa-whatsapp me-2"></i>Tanya via WhatsApp
            </a>
          </div>

          <!-- Info Card -->
          <div class="service-card">
            <h5 style="font-size:15px;margin-bottom:16px;">Informasi Tambahan</h5>
            <ul style="list-style:none;padding:0;margin:0;">
              <li style="display:flex;gap:10px;padding:8px 0;border-bottom:1px solid var(--border);font-size:14px;">
                <i class="fas fa-shield-alt text-gold mt-1"></i>
                <span style="color:var(--text-muted);">Garansi servis 30 hari</span>
              </li>
              <li style="display:flex;gap:10px;padding:8px 0;border-bottom:1px solid var(--border);font-size:14px;">
                <i class="fas fa-search text-gold mt-1"></i>
                <span style="color:var(--text-muted);">Diagnostik gratis sebelum servis</span>
              </li>
              <li style="display:flex;gap:10px;padding:8px 0;border-bottom:1px solid var(--border);font-size:14px;">
                <i class="fas fa-file-alt text-gold mt-1"></i>
                <span style="color:var(--text-muted);">Estimasi biaya transparan tertulis</span>
              </li>
              <li style="display:flex;gap:10px;padding:8px 0;font-size:14px;">
                <i class="fas fa-truck text-gold mt-1"></i>
                <span style="color:var(--text-muted);">Tersedia layanan antar-jemput</span>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<?php require_once 'includes/footer.php'; ?>
