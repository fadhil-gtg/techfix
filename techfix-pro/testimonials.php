<?php
$pageTitle = 'Testimoni Pelanggan';
require_once 'includes/header.php';

$pdo = getDB();

// Rating filter
$filterRating = (int)($_GET['rating'] ?? 0);
$sql = "SELECT t.*, s.name AS service_name FROM testimonials t LEFT JOIN services s ON t.service_id = s.id WHERE t.is_active = 1";
$params = [];
if ($filterRating >= 1 && $filterRating <= 5) {
    $sql .= " AND t.rating = ?";
    $params[] = $filterRating;
}
$sql .= " ORDER BY t.is_featured DESC, t.created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$testimonials = $stmt->fetchAll();

// Average rating
$avgStmt = $pdo->query("SELECT AVG(rating) as avg, COUNT(*) as total FROM testimonials WHERE is_active=1");
$ratingData = $avgStmt->fetch();
$avgRating  = round($ratingData['avg'] ?? 0, 1);
$totalReviews = $ratingData['total'] ?? 0;

// Distribution
$distStmt = $pdo->query("SELECT rating, COUNT(*) as cnt FROM testimonials WHERE is_active=1 GROUP BY rating ORDER BY rating DESC");
$distribution = $distStmt->fetchAll(PDO::FETCH_KEY_PAIR);
?>

<section class="page-hero">
  <div class="container">
    <div class="page-hero-content" data-aos="fade-up">
      <div class="breadcrumb-custom mb-3">
        <a href="index.php">Beranda</a><span class="mx-2">/</span><span>Testimoni</span>
      </div>
      <h1>Ulasan <span class="text-gold">Pelanggan</span></h1>
      <p class="section-subtitle mt-2">Apa kata mereka yang sudah mempercayakan perangkat elektroniknya kepada TechFix Pro.</p>
    </div>
  </div>
</section>

<section class="section section-darker">
  <div class="container">

    <!-- Rating Summary -->
    <div class="row g-4 mb-5" data-aos="fade-up">
      <div class="col-lg-4">
        <div class="service-card text-center" style="padding:36px;">
          <div style="font-family:var(--font-display);font-size:72px;font-weight:900;color:var(--gold);line-height:1;"><?= $avgRating ?></div>
          <div class="stars justify-content-center d-flex gap-1 my-2" style="font-size:20px;">
            <?php for ($i=1;$i<=5;$i++): ?>
            <i class="fa<?= $i<=$avgRating?'s':'r' ?> fa-star" style="color:<?= $i<=$avgRating?'var(--gold)':'var(--text-muted)' ?>;"></i>
            <?php endfor; ?>
          </div>
          <div style="font-size:14px;color:var(--text-muted);">dari <?= $totalReviews ?> ulasan</div>
        </div>
      </div>
      <div class="col-lg-8">
        <div class="service-card" style="padding:28px;">
          <h5 style="margin-bottom:20px;font-size:14px;text-transform:uppercase;letter-spacing:1px;color:var(--text-muted);font-family:var(--font-mono);">Distribusi Rating</h5>
          <?php for ($r=5;$r>=1;$r--): 
            $cnt = $distribution[$r] ?? 0;
            $pct = $totalReviews ? round(($cnt/$totalReviews)*100) : 0;
          ?>
          <div class="d-flex align-items-center gap-3 mb-3">
            <div style="width:20px;text-align:right;font-family:var(--font-mono);font-size:13px;color:var(--text-muted);"><?= $r ?></div>
            <i class="fas fa-star" style="color:var(--gold);font-size:12px;"></i>
            <div style="flex:1;height:8px;background:var(--bg-surface);border-radius:4px;overflow:hidden;">
              <div style="height:100%;width:<?= $pct ?>%;background:linear-gradient(90deg,var(--gold),var(--amber));border-radius:4px;transition:width 1s ease;"></div>
            </div>
            <div style="width:36px;font-family:var(--font-mono);font-size:12px;color:var(--text-muted);"><?= $cnt ?></div>
          </div>
          <?php endfor; ?>
        </div>
      </div>
    </div>

    <!-- Filter -->
    <div class="d-flex gap-2 flex-wrap mb-4" data-aos="fade-up">
      <a href="testimonials.php" class="btn-<?= !$filterRating ? 'gold' : 'dark-outline' ?>" style="padding:8px 20px;font-size:12px;">Semua</a>
      <?php for ($r=5;$r>=1;$r--): ?>
      <a href="?rating=<?= $r ?>" class="btn-<?= $filterRating===$r ? 'gold' : 'dark-outline' ?>" style="padding:8px 16px;font-size:12px;">
        <?= $r ?> <i class="fas fa-star ms-1"></i>
      </a>
      <?php endfor; ?>
    </div>

    <!-- Testimonial Cards -->
    <div class="row g-4">
      <?php if (empty($testimonials)): ?>
      <div class="col-12 text-center py-5">
        <i class="fas fa-comment-slash" style="font-size:48px;color:var(--text-muted);"></i>
        <p style="color:var(--text-muted);margin-top:16px;">Belum ada ulasan untuk filter ini.</p>
      </div>
      <?php else: ?>
      <?php foreach ($testimonials as $i => $t): ?>
      <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="<?= ($i%3)*80 ?>">
        <div class="testimonial-card" style="<?= $t['is_featured'] ? 'border-color:var(--border-gold);' : '' ?>">
          <?php if ($t['is_featured']): ?>
          <div style="position:absolute;top:16px;right:16px;background:var(--gold);color:#000;font-size:10px;font-weight:700;padding:3px 10px;border-radius:20px;letter-spacing:1px;font-family:var(--font-mono);">PILIHAN</div>
          <?php endif; ?>
          <div class="stars">
            <?php for ($s=0;$s<$t['rating'];$s++): ?><i class="fas fa-star"></i><?php endfor; ?>
            <?php for ($s=$t['rating'];$s<5;$s++): ?><i class="far fa-star" style="color:var(--text-muted);"></i><?php endfor; ?>
          </div>
          <p class="testimonial-text">"<?= htmlspecialchars($t['message']) ?>"</p>
          <div class="testimonial-author">
            <div class="author-avatar"><?= strtoupper(substr($t['customer_name'],0,1)) ?></div>
            <div>
              <div class="author-name"><?= htmlspecialchars($t['customer_name']) ?></div>
              <div class="author-info">
                <?= htmlspecialchars($t['device_type'] ?? '') ?>
                <?php if ($t['service_name']): ?> · <?= htmlspecialchars($t['service_name']) ?><?php endif; ?>
                <?php if ($t['customer_city']): ?> · <?= htmlspecialchars($t['customer_city']) ?><?php endif; ?>
              </div>
            </div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
      <?php endif; ?>
    </div>

    <!-- CTA -->
    <div class="text-center mt-5" data-aos="fade-up">
      <div class="info-box d-inline-block mb-4" style="max-width:560px;">
        <i class="fas fa-star text-gold me-2"></i>
        Sudah pernah servis di TechFix Pro? Bagikan pengalaman Anda dan bantu pelanggan lain membuat keputusan terbaik!
      </div>
      <div>
        <a href="https://wa.me/<?= getSetting('site_whatsapp') ?>?text=Halo%20TechFix%20Pro,%20saya%20ingin%20memberikan%20ulasan%20servis." target="_blank" class="btn-gold">
          <i class="fab fa-whatsapp me-2"></i>Bagikan Pengalaman via WA
        </a>
      </div>
    </div>

  </div>
</section>

<?php require_once 'includes/footer.php'; ?>
