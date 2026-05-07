<?php
$pageTitle = 'Service Center Elektronik Premium di Surabaya';
require_once 'includes/header.php';

$pdo = getDB();

// Fetch active services
$services = $pdo->query("SELECT * FROM services WHERE is_active=1 ORDER BY sort_order LIMIT 6")->fetchAll();

// Fetch featured testimonials
$testimonials = $pdo->query("SELECT t.*, s.name as service_name FROM testimonials t LEFT JOIN services s ON t.service_id=s.id WHERE t.is_featured=1 AND t.is_active=1 ORDER BY RAND() LIMIT 3")->fetchAll();

// Stats
$totalCustomers  = getSetting('total_customers', '2500');
$yearsExp        = getSetting('years_experience', '8');
$successRate     = getSetting('success_rate', '98');
$totalTechnicians = getSetting('total_technicians', '12');
?>

<!-- ── Hero Section ───────────────────────────────────── -->
<section class="hero" id="hero">
  <div class="hero-bg"></div>
  <div class="hero-grid"></div>
  <div class="container">
    <div class="row align-items-center g-5">

      <!-- Left Content -->
      <div class="col-lg-6">
        <div class="hero-content" data-aos="fade-right">
          <div class="hero-badge">
            <span class="dot"></span>
            Workshop Aktif — Surabaya
          </div>
          <h1 class="hero-title">
            Servis Elektronik
            <span class="line-gold">Profesional.</span>
            <span class="line-outline">Terpercaya.</span>
          </h1>
          <p class="hero-desc">
            TechFix Pro hadir sebagai solusi servis elektronik premium untuk laptop, smartphone, printer, PC, TV, dan peralatan rumah Anda. Teknisi bersertifikasi, komponen original, dan garansi nyata.
          </p>
          <div class="hero-actions">
            <a href="booking.php" class="btn-gold">
              <i class="fas fa-calendar-check"></i> Booking Sekarang
            </a>
            <a href="services.php" class="btn-outline-gold">
              <i class="fas fa-th-large"></i> Lihat Layanan
            </a>
          </div>
          <div class="hero-stats">
            <div class="stat-item" data-aos="fade-up" data-aos-delay="100">
              <div class="stat-number"><span class="count-anim" data-target="<?= $totalCustomers ?>"><?= $totalCustomers ?></span>+</div>
              <div class="stat-label">Pelanggan</div>
            </div>
            <div class="stat-item" data-aos="fade-up" data-aos-delay="200">
              <div class="stat-number"><span class="count-anim" data-target="<?= $yearsExp ?>"><?= $yearsExp ?></span></div>
              <div class="stat-label">Tahun Pengalaman</div>
            </div>
            <div class="stat-item" data-aos="fade-up" data-aos-delay="300">
              <div class="stat-number"><span class="count-anim" data-target="<?= $successRate ?>"><?= $successRate ?></span>%</div>
              <div class="stat-label">Tingkat Berhasil</div>
            </div>
          </div>
        </div>
      </div>

      <!-- Right Visual -->
      <div class="col-lg-6" data-aos="fade-left" data-aos-delay="200">
        <div class="hero-visual">
          <div class="hero-card-wrap">
            <div class="device-showcase">
              <div class="device-icon-grid">
                <div class="device-icon-item"><i class="fas fa-laptop"></i><span>Laptop</span></div>
                <div class="device-icon-item"><i class="fas fa-mobile-alt"></i><span>Smartphone</span></div>
                <div class="device-icon-item"><i class="fas fa-print"></i><span>Printer</span></div>
                <div class="device-icon-item"><i class="fas fa-desktop"></i><span>Komputer</span></div>
                <div class="device-icon-item"><i class="fas fa-tv"></i><span>TV / Monitor</span></div>
                <div class="device-icon-item"><i class="fas fa-snowflake"></i><span>AC & Kulkas</span></div>
              </div>
              <div style="display:flex;justify-content:space-between;align-items:center;padding-top:16px;border-top:1px solid rgba(255,255,255,0.06);">
                <div class="status-indicator">
                  <span class="status-dot"></span>
                  Workshop aktif — buka hari ini
                </div>
                <a href="https://wa.me/<?= getSetting('site_whatsapp') ?>" target="_blank" style="font-size:12px;color:var(--gold);">
                  <i class="fab fa-whatsapp me-1"></i>Konsultasi gratis
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ── Stats Counter ──────────────────────────────────── -->
<section class="stats-section">
  <div class="container-fluid px-0">
    <div class="row g-0">
      <div class="col-6 col-md-3">
        <div class="stat-counter-wrap">
          <div class="stat-counter-icon"><i class="fas fa-users"></i></div>
          <div class="stat-counter-number"><span class="count-anim" data-target="<?= $totalCustomers ?>"><?= $totalCustomers ?></span><span class="stat-counter-suffix">+</span></div>
          <div class="stat-counter-label">Pelanggan Puas</div>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="stat-counter-wrap">
          <div class="stat-counter-icon"><i class="fas fa-award"></i></div>
          <div class="stat-counter-number"><span class="count-anim" data-target="<?= $yearsExp ?>"><?= $yearsExp ?></span></div>
          <div class="stat-counter-label">Tahun Pengalaman</div>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="stat-counter-wrap">
          <div class="stat-counter-icon"><i class="fas fa-check-double"></i></div>
          <div class="stat-counter-number"><span class="count-anim" data-target="<?= $successRate ?>"><?= $successRate ?></span><span class="stat-counter-suffix">%</span></div>
          <div class="stat-counter-label">Tingkat Keberhasilan</div>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="stat-counter-wrap">
          <div class="stat-counter-icon"><i class="fas fa-user-cog"></i></div>
          <div class="stat-counter-number"><span class="count-anim" data-target="<?= $totalTechnicians ?>"><?= $totalTechnicians ?></span></div>
          <div class="stat-counter-label">Teknisi Bersertifikasi</div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ── Services Section ───────────────────────────────── -->
<section class="section section-darker" id="services">
  <div class="container">
    <div class="text-center mb-5" data-aos="fade-up">
      <div class="section-label justify-content-center">
        <span>Keahlian Kami</span>
      </div>
      <h2 class="section-title">Layanan <span class="accent">Servis Kami</span></h2>
      <div class="gold-divider centered"></div>
      <p class="section-subtitle mx-auto mt-3">Kami menangani semua jenis kerusakan elektronik dengan standar workshop premium — cepat, tepat, dan bergaransi.</p>
    </div>
    <div class="row g-4">
      <?php foreach ($services as $i => $svc): ?>
      <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="<?= $i * 80 ?>">
        <div class="service-card">
          <div class="service-card-icon"><i class="fas <?= htmlspecialchars($svc['icon']) ?>"></i></div>
          <h3><?= htmlspecialchars($svc['name']) ?></h3>
          <p><?= htmlspecialchars($svc['short_desc']) ?></p>
          <?php if ($svc['price_min']): ?>
          <div class="price-range">
            <i class="fas fa-tag me-1"></i>
            <?= formatRupiah($svc['price_min']) ?> — <?= formatRupiah($svc['price_max']) ?>
          </div>
          <?php endif; ?>
          <div class="duration-badge"><i class="fas fa-clock"></i><?= htmlspecialchars($svc['duration'] ?? '') ?></div>
          <a href="service-detail.php?slug=<?= urlencode($svc['slug']) ?>" class="service-link">
            Detail Layanan <i class="fas fa-arrow-right"></i>
          </a>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <div class="text-center mt-5" data-aos="fade-up">
      <a href="services.php" class="btn-outline-gold me-3"><i class="fas fa-th-list me-2"></i>Semua Layanan</a>
      <a href="booking.php" class="btn-gold"><i class="fas fa-calendar-plus me-2"></i>Booking Sekarang</a>
    </div>
  </div>
</section>

<!-- ── Process Section ────────────────────────────────── -->
<section class="section process-section">
  <div class="container">
    <div class="text-center mb-5" data-aos="fade-up">
      <div class="section-label justify-content-center"><span>Cara Kerja</span></div>
      <h2 class="section-title">Proses <span class="accent">Servis Kami</span></h2>
      <div class="gold-divider centered"></div>
    </div>
    <div class="row g-4 position-relative">
      <?php
      $steps = [
        ['01','fa-comments','Konsultasi','Ceritakan masalah perangkat Anda kepada kami via WhatsApp, telepon, atau langsung datang ke workshop.'],
        ['02','fa-truck','Pickup / Datang','Bawa perangkat ke workshop kami atau gunakan layanan antar-jemput untuk kemudahan Anda.'],
        ['03','fa-search-plus','Diagnosa Gratis','Teknisi kami melakukan diagnosa menyeluruh dan memberikan estimasi biaya transparan sebelum perbaikan dimulai.'],
        ['04','fa-wrench','Perbaikan','Perbaikan dilakukan oleh teknisi bersertifikasi menggunakan komponen berkualitas dengan standar premium.'],
        ['05','fa-check-circle','Selesai & Garansi','Perangkat kembali berfungsi optimal disertai garansi servis yang tertulis dan bisa diklaim.'],
      ];
      foreach ($steps as $i => [$num, $icon, $title, $desc]):
      ?>
      <div class="col-6 col-md-4 col-lg" data-aos="fade-up" data-aos-delay="<?= $i * 100 ?>">
        <div class="process-step">
          <?php if ($i < count($steps)-1): ?>
          <div class="step-arrow d-none d-lg-block"><i class="fas fa-chevron-right"></i></div>
          <?php endif; ?>
          <div class="step-num"><?= $num ?></div>
          <div class="step-icon"><i class="fas <?= $icon ?>"></i></div>
          <div class="step-title"><?= $title ?></div>
          <div class="step-desc"><?= $desc ?></div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <div class="text-center mt-5" data-aos="fade-up">
      <a href="https://wa.me/<?= getSetting('site_whatsapp') ?>?text=Halo%20TechFix%20Pro,%20saya%20ingin%20konsultasi." target="_blank" class="btn-gold">
        <i class="fab fa-whatsapp me-2"></i> Mulai Konsultasi Gratis
      </a>
    </div>
  </div>
</section>

<!-- ── Why Us ─────────────────────────────────────────── -->
<section class="section section-darker">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-5" data-aos="fade-right">
        <div class="section-label"><span>Keunggulan</span></div>
        <h2 class="section-title">Kenapa <span class="accent">Pilih Kami?</span></h2>
        <div class="gold-divider"></div>
        <p class="section-subtitle mt-3">
          TechFix Pro bukan sekadar tempat servis biasa. Kami adalah partner terpercaya untuk semua kebutuhan servis elektronik Anda dengan standar profesional yang konsisten.
        </p>
        <a href="about.php" class="btn-outline-gold mt-4"><i class="fas fa-info-circle me-2"></i>Tentang Kami</a>
      </div>
      <div class="col-lg-7" data-aos="fade-left">
        <div class="row g-3">
          <?php
          $reasons = [
            ['fa-certificate','Teknisi Bersertifikasi','Semua teknisi kami telah tersertifikasi dan berpengalaman menangani ribuan kasus servis.'],
            ['fa-box-open','Komponen Original','Kami hanya menggunakan spare part OEM atau original untuk memastikan kualitas dan umur panjang perangkat.'],
            ['fa-shield-alt','Garansi Tertulis','Garansi servis hingga 30 hari diberikan secara tertulis — bukan sekadar janji lisan.'],
            ['fa-search','Diagnostik Gratis','Sebelum perbaikan, kami lakukan diagnosa gratis dan berikan estimasi biaya yang transparan.'],
            ['fa-clock','Pengerjaan Cepat','Mayoritas servis selesai dalam 1–3 hari kerja tanpa mengorbankan kualitas hasil.'],
            ['fa-headset','Konsultasi 24/7','Konsultasi via WhatsApp tersedia kapan saja — kami siap membantu sebelum Anda memutuskan.'],
          ];
          foreach ($reasons as $j => [$icon, $title, $desc]):
          ?>
          <div class="col-md-6" data-aos="fade-up" data-aos-delay="<?= $j * 80 ?>">
            <div class="why-item">
              <div class="why-icon"><i class="fas <?= $icon ?>"></i></div>
              <div class="why-content">
                <h4><?= $title ?></h4>
                <p><?= $desc ?></p>
              </div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ── Testimonials ───────────────────────────────────── -->
<?php if (!empty($testimonials)): ?>
<section class="section process-section" id="testimonials">
  <div class="container">
    <div class="text-center mb-5" data-aos="fade-up">
      <div class="section-label justify-content-center"><span>Ulasan Pelanggan</span></div>
      <h2 class="section-title">Kata Mereka <span class="accent">Tentang Kami</span></h2>
      <div class="gold-divider centered"></div>
    </div>
    <div class="row g-4">
      <?php foreach ($testimonials as $k => $t): ?>
      <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="<?= $k * 100 ?>">
        <div class="testimonial-card">
          <div class="stars">
            <?php for ($s = 0; $s < $t['rating']; $s++): ?><i class="fas fa-star"></i><?php endfor; ?>
          </div>
          <p class="testimonial-text">"<?= htmlspecialchars($t['message']) ?>"</p>
          <div class="testimonial-author">
            <div class="author-avatar"><?= strtoupper(substr($t['customer_name'],0,1)) ?></div>
            <div>
              <div class="author-name"><?= htmlspecialchars($t['customer_name']) ?></div>
              <div class="author-info">
                <?= htmlspecialchars($t['device_type'] ?? '') ?>
                <?php if ($t['service_name']): ?> · <?= htmlspecialchars($t['service_name']) ?><?php endif; ?>
              </div>
            </div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <div class="text-center mt-4" data-aos="fade-up">
      <a href="testimonials.php" class="btn-dark-outline"><i class="fas fa-comments me-2"></i>Lihat Semua Ulasan</a>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- ── CTA Section ────────────────────────────────────── -->
<section class="section section-darker" style="background:linear-gradient(135deg, #0D0D0D 0%, #151510 50%, #0D0D0D 100%);">
  <div class="container">
    <div class="text-center" data-aos="zoom-in">
      <div class="section-label justify-content-center"><span>Siap Mulai?</span></div>
      <h2 class="section-title" style="font-size:clamp(36px,5vw,64px);">
        Perangkat Bermasalah?<br><span class="accent">Kami Siap Bantu.</span>
      </h2>
      <p class="section-subtitle mx-auto mt-3 mb-5">
        Jangan biarkan kerusakan menganggu produktivitas Anda. Booking sekarang atau hubungi kami untuk konsultasi gratis — tanpa biaya, tanpa komitmen.
      </p>
      <div class="d-flex gap-3 justify-content-center flex-wrap">
        <a href="booking.php" class="btn-gold" style="font-size:15px;padding:16px 40px;">
          <i class="fas fa-calendar-check me-2"></i> Booking Servis
        </a>
        <a href="https://wa.me/<?= getSetting('site_whatsapp') ?>" target="_blank" class="btn-outline-gold" style="padding:16px 32px;">
          <i class="fab fa-whatsapp me-2"></i> Chat WhatsApp
        </a>
      </div>
    </div>
  </div>
</section>

<?php require_once 'includes/footer.php'; ?>
