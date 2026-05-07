<?php
$pageTitle = 'Layanan Servis Elektronik';
require_once 'includes/header.php';
$pdo = getDB();
$services = $pdo->query("SELECT * FROM services WHERE is_active=1 ORDER BY sort_order")->fetchAll();
?>

<section class="page-hero">
  <div class="container">
    <div class="page-hero-content" data-aos="fade-up">
      <div class="breadcrumb-custom mb-3">
        <a href="index.php">Beranda</a>
        <span class="mx-2">/</span><span>Layanan</span>
      </div>
      <h1>Layanan <span class="text-gold">Servis Kami</span></h1>
      <p class="section-subtitle mt-3">Solusi lengkap untuk semua kerusakan perangkat elektronik Anda — dikerjakan oleh teknisi bersertifikasi dengan standar premium.</p>
    </div>
  </div>
</section>

<section class="section section-darker">
  <div class="container">
    <div class="row g-4">
      <?php foreach ($services as $i => $svc): ?>
      <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="<?= $i*80 ?>">
        <div class="service-card">
          <div class="service-card-icon"><i class="fas <?= htmlspecialchars($svc['icon']) ?>"></i></div>
          <h3><?= htmlspecialchars($svc['name']) ?></h3>
          <p><?= htmlspecialchars($svc['short_desc']) ?></p>
          <?php if ($svc['features']): ?>
          <ul style="list-style:none;padding:0;margin-bottom:16px;">
            <?php foreach (json_decode($svc['features'],true) ?? [] as $f): ?>
            <li style="font-size:13px;color:var(--text-muted);padding:3px 0;">
              <i class="fas fa-check text-gold me-2" style="font-size:10px;"></i><?= htmlspecialchars($f) ?>
            </li>
            <?php endforeach; ?>
          </ul>
          <?php endif; ?>
          <?php if ($svc['price_min']): ?>
          <div class="price-range"><i class="fas fa-tag me-1"></i><?= formatRupiah($svc['price_min']) ?> — <?= formatRupiah($svc['price_max']) ?></div>
          <?php endif; ?>
          <div class="d-flex justify-content-between align-items-center mt-3">
            <div class="duration-badge"><i class="fas fa-clock"></i><?= htmlspecialchars($svc['duration']??'') ?></div>
            <a href="service-detail.php?slug=<?= urlencode($svc['slug']) ?>" class="service-link">Detail <i class="fas fa-arrow-right"></i></a>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

    <div class="text-center mt-5" data-aos="fade-up">
      <div class="info-box d-inline-block text-start" style="max-width:600px;">
        <i class="fas fa-info-circle text-gold me-2"></i>
        <strong>Tidak menemukan layanan yang Anda butuhkan?</strong><br>
        Hubungi kami via WhatsApp untuk konsultasi gratis. Tim kami siap membantu.
      </div>
      <div class="mt-4">
        <a href="booking.php" class="btn-gold me-3"><i class="fas fa-calendar-check me-2"></i>Booking Sekarang</a>
        <a href="https://wa.me/<?= getSetting('site_whatsapp') ?>" target="_blank" class="btn-outline-gold">
          <i class="fab fa-whatsapp me-2"></i>Tanya Dulu via WA
        </a>
      </div>
    </div>
  </div>
</section>

<?php require_once 'includes/footer.php'; ?>
