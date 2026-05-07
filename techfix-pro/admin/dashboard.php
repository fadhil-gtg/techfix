<?php
$pageTitle = 'Dashboard';
require_once 'includes/header.php';

$pdo = getDB();

// Stats
$totalBookings    = $pdo->query("SELECT COUNT(*) FROM bookings")->fetchColumn();
$pendingBookings  = $pdo->query("SELECT COUNT(*) FROM bookings WHERE status='pending'")->fetchColumn();
$completedBookings= $pdo->query("SELECT COUNT(*) FROM bookings WHERE status='completed'")->fetchColumn();
$totalServices    = $pdo->query("SELECT COUNT(*) FROM services WHERE is_active=1")->fetchColumn();
$totalTestimonials= $pdo->query("SELECT COUNT(*) FROM testimonials WHERE is_active=1")->fetchColumn();
$monthlyRevenue   = $pdo->query("SELECT COALESCE(SUM(actual_cost),0) FROM bookings WHERE status='completed' AND MONTH(updated_at)=MONTH(NOW()) AND YEAR(updated_at)=YEAR(NOW())")->fetchColumn();

// Status counts
$statusCounts = $pdo->query("SELECT status, COUNT(*) as cnt FROM bookings GROUP BY status")->fetchAll(PDO::FETCH_KEY_PAIR);

// Recent bookings
$recentBookings = $pdo->query("SELECT b.*, s.name as service_name FROM bookings b LEFT JOIN services s ON b.service_id=s.id ORDER BY b.created_at DESC LIMIT 8")->fetchAll();

// Booking trend last 7 days
$trendData = $pdo->query("
  SELECT DATE(created_at) as d, COUNT(*) as cnt
  FROM bookings
  WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
  GROUP BY DATE(created_at)
  ORDER BY d
")->fetchAll();
?>

<!-- Stats Row -->
<div class="row g-4 mb-5">
  <?php
  $statCards = [
    ['--gold','rgba(201,162,39,0.1)','rgba(201,162,39,0.2)','fa-calendar-check','Total Booking',$totalBookings,'Sepanjang waktu'],
    ['#F59E0B','rgba(245,158,11,0.1)','rgba(245,158,11,0.2)','fa-clock','Booking Pending',$pendingBookings,'Menunggu konfirmasi'],
    ['#22C55E','rgba(34,197,94,0.1)','rgba(34,197,94,0.2)','fa-check-double','Selesai',$completedBookings,'Bulan ini'],
    ['#3B82F6','rgba(59,130,246,0.1)','rgba(59,130,246,0.2)','fa-tools','Layanan Aktif',$totalServices,'Jenis layanan'],
    ['#C084FC','rgba(192,132,252,0.1)','rgba(192,132,252,0.2)','fa-star','Testimoni',$totalTestimonials,'Ulasan aktif'],
    ['--amber','rgba(224,123,0,0.1)','rgba(224,123,0,0.2)','fa-coins','Pendapatan Bulan Ini',formatRupiah((float)$monthlyRevenue),'Dari servis selesai'],
  ];
  foreach ($statCards as $i => [$color,$iconBg,$iconBorder,$icon,$label,$val,$sub]):
  ?>
  <div class="col-xl-2 col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="<?= $i*60 ?>">
    <div class="stat-card" style="--card-color:<?= $color ?>;--card-icon-bg:<?= $iconBg ?>;--card-icon-border:<?= $iconBorder ?>;">
      <div class="stat-card-icon"><i class="fas <?= $icon ?>"></i></div>
      <div class="stat-card-body">
        <div class="stat-card-label"><?= $label ?></div>
        <div class="stat-card-value"><?= $val ?></div>
        <div class="stat-card-sub"><?= $sub ?></div>
      </div>
    </div>
  </div>
  <?php endforeach; ?>
</div>

<div class="row g-4 mb-5">

  <!-- Booking Status Chart (CSS-based) -->
  <div class="col-lg-4">
    <div class="chart-wrap">
      <div class="chart-title">Status Booking</div>
      <div class="chart-sub">Distribusi status saat ini</div>
      <?php
      $statusConf = [
        'pending'    => ['Menunggu','#F59E0B'],
        'confirmed'  => ['Dikonfirmasi','#60A5FA'],
        'in_progress'=> ['Dikerjakan','#C084FC'],
        'completed'  => ['Selesai','#4ADE80'],
        'cancelled'  => ['Dibatalkan','#F87171'],
      ];
      $total = array_sum($statusCounts) ?: 1;
      ?>
      <div style="display:flex;flex-direction:column;gap:10px;">
        <?php foreach ($statusConf as $key => [$label,$color]): 
          $cnt = $statusCounts[$key] ?? 0;
          $pct = round(($cnt/$total)*100);
        ?>
        <div>
          <div style="display:flex;justify-content:space-between;margin-bottom:4px;">
            <span style="font-size:13px;color:var(--text-secondary);"><?= $label ?></span>
            <span style="font-family:var(--font-mono);font-size:12px;color:var(--text-muted);"><?= $cnt ?> (<?= $pct ?>%)</span>
          </div>
          <div style="height:6px;background:var(--bg-surface);border-radius:3px;overflow:hidden;">
            <div style="height:100%;width:<?= $pct ?>%;background:<?= $color ?>;border-radius:3px;transition:width 1.5s ease;"></div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

  <!-- 7-Day Trend -->
  <div class="col-lg-8">
    <div class="chart-wrap">
      <div class="chart-title">Booking 7 Hari Terakhir</div>
      <div class="chart-sub">Jumlah booking masuk per hari</div>
      <?php
      // Build last 7 days array
      $days = [];
      for ($d=6; $d>=0; $d--) {
        $date = date('Y-m-d', strtotime("-$d days"));
        $days[$date] = 0;
      }
      foreach ($trendData as $row) $days[$row['d']] = (int)$row['cnt'];
      $maxVal = max(array_values($days)) ?: 1;
      ?>
      <div style="display:flex;align-items:flex-end;gap:8px;height:120px;padding-top:12px;">
        <?php foreach ($days as $date => $cnt): ?>
        <div style="flex:1;display:flex;flex-direction:column;align-items:center;gap:6px;">
          <div style="font-family:var(--font-mono);font-size:11px;color:var(--text-muted);"><?= $cnt ?: '' ?></div>
          <div style="width:100%;background:<?= $cnt>0?'var(--gold)':'var(--bg-surface)' ?>;border-radius:4px 4px 0 0;height:<?= $maxVal>0?round(($cnt/$maxVal)*80):4 ?>px;min-height:4px;transition:height 1s ease;"></div>
          <div style="font-size:10px;color:var(--text-muted);font-family:var(--font-mono);"><?= date('d/m',strtotime($date)) ?></div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

</div>

<!-- Recent Bookings -->
<div class="admin-table-wrap mb-5">
  <div class="admin-table-header">
    <div class="admin-table-title"><i class="fas fa-calendar-check text-gold me-2"></i>Booking Terbaru</div>
    <div class="admin-table-search">
      <i class="fas fa-search"></i>
      <input type="text" id="tableSearch" placeholder="Cari booking...">
    </div>
    <a href="bookings.php" class="btn-new-record"><i class="fas fa-list me-1"></i>Lihat Semua</a>
  </div>
  <div style="overflow-x:auto;">
    <table class="tfp-table">
      <thead>
        <tr>
          <th>Kode</th>
          <th>Pelanggan</th>
          <th>Layanan</th>
          <th>Perangkat</th>
          <th>Tanggal</th>
          <th>Status</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($recentBookings as $b): ?>
        <tr>
          <td><span style="font-family:var(--font-mono);font-size:12px;color:var(--gold);"><?= htmlspecialchars($b['booking_code']) ?></span></td>
          <td>
            <div class="fw-600"><?= htmlspecialchars($b['customer_name']) ?></div>
            <div style="font-size:12px;color:var(--text-muted);"><?= htmlspecialchars($b['customer_phone']) ?></div>
          </td>
          <td><?= htmlspecialchars($b['service_name'] ?? '-') ?></td>
          <td>
            <div><?= htmlspecialchars($b['device_brand']) ?> <?= htmlspecialchars($b['device_model']) ?></div>
            <div style="font-size:12px;color:var(--text-muted);"><?= htmlspecialchars($b['device_type']) ?></div>
          </td>
          <td>
            <div style="font-size:13px;"><?= date('d M Y', strtotime($b['preferred_date'])) ?></div>
            <div style="font-size:12px;color:var(--text-muted);font-family:var(--font-mono);"><?= $b['preferred_time'] ?></div>
          </td>
          <td><span class="status-badge status-<?= $b['status'] ?>"><?= ucfirst(str_replace('_',' ',$b['status'])) ?></span></td>
          <td>
            <div class="action-btns">
              <a href="bookings.php?view=<?= $b['id'] ?>" class="btn-action btn-view"><i class="fas fa-eye"></i></a>
              <a href="bookings.php?edit=<?= $b['id'] ?>" class="btn-action btn-edit"><i class="fas fa-edit"></i></a>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($recentBookings)): ?>
        <tr><td colspan="7" style="text-align:center;color:var(--text-muted);padding:32px;">Belum ada data booking.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Quick Actions -->
<div class="row g-3">
  <div class="col-12">
    <div style="font-size:12px;color:var(--text-muted);text-transform:uppercase;letter-spacing:2px;font-family:var(--font-mono);margin-bottom:12px;">Aksi Cepat</div>
  </div>
  <?php
  $quickActions = [
    ['bookings.php','fa-calendar-plus','Tambah Booking Manual','var(--gold)'],
    ['services.php?add=1','fa-plus-circle','Tambah Layanan Baru','#60A5FA'],
    ['testimonials.php?add=1','fa-comment-plus','Tambah Testimoni','#4ADE80'],
    ['gallery.php?add=1','fa-image','Upload Foto Galeri','#C084FC'],
  ];
  foreach ($quickActions as [$url,$icon,$label,$color]):
  ?>
  <div class="col-lg-3 col-md-6">
    <a href="<?= $url ?>" style="display:flex;align-items:center;gap:12px;padding:16px 20px;background:var(--bg-card);border:1px solid var(--border);border-radius:var(--radius-md);color:var(--text-secondary);transition:var(--transition);"
       onmouseover="this.style.borderColor='<?= $color ?>';this.style.color='<?= $color ?>'"
       onmouseout="this.style.borderColor='var(--border)';this.style.color='var(--text-secondary)'">
      <i class="fas <?= $icon ?>" style="font-size:18px;color:<?= $color ?>;"></i>
      <span style="font-size:14px;font-weight:600;"><?= $label ?></span>
      <i class="fas fa-arrow-right ms-auto" style="font-size:11px;"></i>
    </a>
  </div>
  <?php endforeach; ?>
</div>

<?php require_once 'includes/footer.php'; ?>
