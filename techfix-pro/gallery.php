<?php
$pageTitle = 'Galeri Workshop';
require_once 'includes/header.php';

$pdo = getDB();
$cat = sanitize($_GET['cat'] ?? '');

$cats = ['before_after'=>'Before & After','workshop'=>'Workshop','tools'=>'Peralatan','completed_work'=>'Hasil Servis','team'=>'Tim Kami'];

$sql = "SELECT * FROM gallery WHERE is_active=1";
$params = [];
if ($cat && array_key_exists($cat, $cats)) {
    $sql .= " AND category = ?";
    $params[] = $cat;
}
$sql .= " ORDER BY sort_order, created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$items = $stmt->fetchAll();
?>

<section class="page-hero">
  <div class="container">
    <div class="page-hero-content" data-aos="fade-up">
      <div class="breadcrumb-custom mb-3">
        <a href="index.php">Beranda</a><span class="mx-2">/</span><span>Galeri</span>
      </div>
      <h1>Galeri <span class="text-gold">Workshop</span></h1>
      <p class="section-subtitle mt-2">Sekilas pandang ke dalam workshop, peralatan, dan hasil kerja profesional tim TechFix Pro.</p>
    </div>
  </div>
</section>

<section class="section section-darker">
  <div class="container">

    <!-- Filter Tabs -->
    <div class="d-flex gap-2 flex-wrap mb-5" data-aos="fade-up">
      <a href="gallery.php" class="btn-<?= !$cat ? 'gold' : 'dark-outline' ?>" style="padding:8px 20px;font-size:12px;">
        <i class="fas fa-th me-1"></i>Semua
      </a>
      <?php foreach ($cats as $key => $label): ?>
      <a href="?cat=<?= $key ?>" class="btn-<?= $cat===$key ? 'gold' : 'dark-outline' ?>" style="padding:8px 20px;font-size:12px;">
        <?= $label ?>
      </a>
      <?php endforeach; ?>
    </div>

    <!-- Gallery Grid -->
    <div class="row g-3">
      <?php if (empty($items)): ?>
      <div class="col-12 text-center py-5">
        <i class="fas fa-images" style="font-size:48px;color:var(--text-muted);"></i>
        <p style="color:var(--text-muted);margin-top:16px;">Belum ada foto di kategori ini.</p>
      </div>
      <?php else: ?>
      <?php foreach ($items as $i => $item):
        // Assign grid span based on position for masonry-like feel
        $isWide = ($i % 5 === 0 || $i % 5 === 3);
        $colClass = $isWide ? 'col-lg-8 col-md-8 col-12' : 'col-lg-4 col-md-4 col-6';
      ?>
      <div class="<?= $colClass ?>" data-aos="fade-up" data-aos-delay="<?= ($i%4)*60 ?>">
        <div class="gallery-item" data-title="<?= htmlspecialchars($item['title']) ?>" data-desc="<?= htmlspecialchars($item['description'] ?? '') ?>">
          <img
            src="uploads/gallery/<?= htmlspecialchars($item['image']) ?>"
            alt="<?= htmlspecialchars($item['title']) ?>"
            onerror="this.src='assets/images/gallery-placeholder.jpg'"
            style="width:100%;<?= $isWide ? 'aspect-ratio:16/7' : 'aspect-ratio:4/3' ?>;object-fit:cover;"
          />
          <div class="gallery-overlay">
            <div>
              <div class="gallery-title"><?= htmlspecialchars($item['title']) ?></div>
              <?php if ($item['description']): ?>
              <div style="font-size:12px;color:var(--text-muted);margin-top:4px;"><?= htmlspecialchars($item['description']) ?></div>
              <?php endif; ?>
              <div style="margin-top:8px;">
                <span style="font-size:11px;background:var(--gold);color:#000;padding:3px 10px;border-radius:12px;font-family:var(--font-mono);"><?= $cats[$item['category']] ?? $item['category'] ?></span>
              </div>
            </div>
            <div style="margin-left:auto;"><i class="fas fa-expand" style="color:var(--gold);font-size:18px;"></i></div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
      <?php endif; ?>
    </div>

    <!-- CTA -->
    <div class="text-center mt-5" data-aos="fade-up">
      <div class="info-box d-inline-block mb-4" style="max-width:560px;">
        <i class="fas fa-camera text-gold me-2"></i>
        Ingin melihat lebih banyak hasil kerja kami? Follow Instagram kami <strong>@<?= getSetting('site_instagram') ?></strong> untuk update terbaru.
      </div>
      <div class="d-flex gap-3 justify-content-center flex-wrap">
        <a href="https://instagram.com/<?= getSetting('site_instagram') ?>" target="_blank" class="btn-outline-gold">
          <i class="fab fa-instagram me-2"></i>Lihat di Instagram
        </a>
        <a href="booking.php" class="btn-gold">
          <i class="fas fa-calendar-check me-2"></i>Booking Servis
        </a>
      </div>
    </div>

  </div>
</section>

<?php require_once 'includes/footer.php'; ?>
