<?php
$pageTitle = 'Kelola Booking';
require_once 'includes/header.php';

$pdo = getDB();

$filterStatus = sanitize($_GET['status'] ?? '');
$search       = sanitize($_GET['q'] ?? '');
$page         = max(1, (int)($_GET['page'] ?? 1));
$perPage      = 15;
$offset       = ($page - 1) * $perPage;

$statusLabels = [
  'pending'     => ['Menunggu','#F59E0B'],
  'confirmed'   => ['Dikonfirmasi','#60A5FA'],
  'in_progress' => ['Dikerjakan','#C084FC'],
  'completed'   => ['Selesai','#4ADE80'],
  'cancelled'   => ['Dibatalkan','#F87171'],
];

$where = []; $params = [];
if ($filterStatus && array_key_exists($filterStatus, $statusLabels)) { $where[] = "b.status = ?"; $params[] = $filterStatus; }
if ($search) {
    $where[] = "(b.booking_code LIKE ? OR b.customer_name LIKE ? OR b.customer_phone LIKE ? OR b.device_brand LIKE ?)";
    $like = "%{$search}%"; array_push($params,$like,$like,$like,$like);
}
$whereSQL = $where ? "WHERE ".implode(" AND ",$where) : "";

$cntStmt = $pdo->prepare("SELECT COUNT(*) FROM bookings b $whereSQL"); $cntStmt->execute($params);
$total = $cntStmt->fetchColumn(); $totalPages = ceil($total / $perPage);

$stmt = $pdo->prepare("SELECT b.*, s.name AS service_name FROM bookings b LEFT JOIN services s ON b.service_id=s.id $whereSQL ORDER BY b.created_at DESC LIMIT $perPage OFFSET $offset");
$stmt->execute($params); $bookings = $stmt->fetchAll();

$statusCounts = $pdo->query("SELECT status, COUNT(*) as cnt FROM bookings GROUP BY status")->fetchAll(PDO::FETCH_KEY_PAIR);

$viewBooking = null;
if (isset($_GET['view'])) {
    $vStmt = $pdo->prepare("SELECT b.*, s.name AS service_name FROM bookings b LEFT JOIN services s ON b.service_id=s.id WHERE b.id=?");
    $vStmt->execute([(int)$_GET['view']]); $viewBooking = $vStmt->fetch();
}
?>

<div class="d-flex align-items-center justify-content-between mb-4">
  <div>
    <h2 style="font-size:24px;margin-bottom:4px;">Kelola <span style="color:var(--gold)">Booking</span></h2>
    <p style="font-size:13px;color:var(--text-muted);margin:0;">Pantau dan kelola semua permintaan servis dari pelanggan.</p>
  </div>
</div>

<!-- Status Tabs -->
<div class="d-flex gap-2 flex-wrap mb-3">
  <a href="bookings.php" class="btn-action" style="height:auto;padding:8px 14px;font-size:12px;<?= !$filterStatus?'background:rgba(201,162,39,0.15);color:var(--gold);border-color:rgba(201,162,39,0.3);':'' ?>">
    Semua <span style="background:var(--bg-surface);padding:1px 6px;border-radius:10px;font-size:10px;margin-left:4px;"><?= array_sum($statusCounts) ?></span>
  </a>
  <?php foreach ($statusLabels as $key => [$label,$color]): ?>
  <a href="?status=<?= $key ?>" class="btn-action" style="height:auto;padding:8px 14px;font-size:12px;<?= $filterStatus===$key?"background:rgba(0,0,0,0.2);color:{$color};border-color:{$color}40;":'' ?>">
    <?= $label ?> <?php $cnt=$statusCounts[$key]??0; if($cnt): ?><span style="background:var(--bg-surface);padding:1px 6px;border-radius:10px;font-size:10px;margin-left:4px;"><?= $cnt ?></span><?php endif; ?>
  </a>
  <?php endforeach; ?>
</div>

<!-- Search -->
<form method="GET" class="mb-4">
  <?php if ($filterStatus): ?><input type="hidden" name="status" value="<?= htmlspecialchars($filterStatus) ?>"><?php endif; ?>
  <div style="display:flex;gap:8px;max-width:480px;">
    <div class="admin-table-search" style="flex:1;">
      <i class="fas fa-search"></i>
      <input type="text" name="q" placeholder="Cari kode, nama, HP, merk..." value="<?= htmlspecialchars($search) ?>">
    </div>
    <button type="submit" class="btn-new-record" style="padding:8px 14px;"><i class="fas fa-filter"></i></button>
    <?php if ($search): ?><a href="bookings.php<?= $filterStatus?"?status=$filterStatus":'' ?>" class="btn-action" style="height:auto;padding:8px 14px;font-size:13px;">✕</a><?php endif; ?>
  </div>
</form>

<div class="admin-table-wrap">
  <div style="overflow-x:auto;">
    <table class="tfp-table">
      <thead><tr><th>Kode</th><th>Pelanggan</th><th>Perangkat</th><th>Layanan</th><th>Jadwal</th><th>Status</th><th>Aksi</th></tr></thead>
      <tbody>
        <?php foreach ($bookings as $b): ?>
        <tr>
          <td>
            <div style="font-family:var(--font-mono);font-size:12px;font-weight:600;color:var(--gold);"><?= htmlspecialchars($b['booking_code']) ?></div>
            <div style="font-size:10px;color:var(--text-muted);margin-top:2px;"><?= timeAgo($b['created_at']) ?></div>
          </td>
          <td>
            <div class="fw-600"><?= htmlspecialchars($b['customer_name']) ?></div>
            <div style="font-size:12px;color:var(--text-muted);"><?= htmlspecialchars($b['customer_phone']) ?></div>
          </td>
          <td>
            <div style="font-size:13px;color:var(--text-secondary);"><?= htmlspecialchars($b['device_brand']) ?> <?= htmlspecialchars($b['device_model']) ?></div>
            <div style="font-size:11px;color:var(--text-muted);"><?= htmlspecialchars($b['device_type']) ?></div>
          </td>
          <td style="font-size:13px;color:var(--text-muted);"><?= htmlspecialchars($b['service_name']??'—') ?></td>
          <td>
            <div style="font-size:12px;font-family:var(--font-mono);color:var(--text-secondary);"><?= date('d M Y',strtotime($b['preferred_date'])) ?></div>
            <div style="font-size:11px;color:var(--text-muted);"><?= htmlspecialchars($b['preferred_time']) ?></div>
          </td>
          <td><span class="status-badge status-<?= $b['status'] ?>"><?= $statusLabels[$b['status']][0]??$b['status'] ?></span></td>
          <td>
            <div class="action-btns">
              <a href="?view=<?= $b['id'] ?>&status=<?= urlencode($filterStatus) ?>&q=<?= urlencode($search) ?>&page=<?= $page ?>" class="btn-action btn-view"><i class="fas fa-eye"></i></a>
              <form id="delB<?= $b['id'] ?>" method="POST" action="process/bookings.php" style="display:inline;"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= $b['id'] ?>"></form>
              <button class="btn-action btn-delete" onclick="confirmDelete('delB<?= $b['id'] ?>')"><i class="fas fa-trash"></i></button>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($bookings)): ?>
        <tr><td colspan="7" style="text-align:center;padding:48px;color:var(--text-muted);"><i class="fas fa-calendar-times" style="font-size:32px;margin-bottom:12px;display:block;"></i>Tidak ada data booking.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
  <?php if ($totalPages > 1): ?>
  <div class="table-pagination">
    <div class="page-info">Menampilkan <?= $offset+1 ?>–<?= min($offset+$perPage,$total) ?> dari <?= $total ?></div>
    <div class="page-btns">
      <?php
      $base = "bookings.php?page=%d".($filterStatus?"&status=$filterStatus":"").($search?"&q=".urlencode($search):"");
      ?>
      <a href="<?= sprintf($base,max(1,$page-1)) ?>" class="page-btn <?= $page<=1?'disabled':'' ?>"><i class="fas fa-chevron-left"></i></a>
      <?php for ($p=max(1,$page-2);$p<=min($totalPages,$page+2);$p++): ?><a href="<?= sprintf($base,$p) ?>" class="page-btn <?= $p==$page?'active':'' ?>"><?= $p ?></a><?php endfor; ?>
      <a href="<?= sprintf($base,min($totalPages,$page+1)) ?>" class="page-btn <?= $page>=$totalPages?'disabled':'' ?>"><i class="fas fa-chevron-right"></i></a>
    </div>
  </div>
  <?php endif; ?>
</div>

<!-- Detail Modal -->
<?php if ($viewBooking): ?>
<div class="tfp-modal show" id="bookingDetailModal">
  <div class="modal-box" style="max-width:680px;">
    <div class="modal-header">
      <div class="modal-header-icon"><i class="fas fa-calendar-check"></i></div>
      <div><h5 class="modal-title" style="margin-bottom:2px;">Detail Booking</h5>
        <div style="font-family:var(--font-mono);font-size:11px;color:var(--gold);"><?= htmlspecialchars($viewBooking['booking_code']) ?></div></div>
      <a href="bookings.php?status=<?= urlencode($filterStatus) ?>&q=<?= urlencode($search) ?>&page=<?= $page ?>" class="modal-close"><i class="fas fa-times"></i></a>
    </div>
    <div class="modal-body">
      <div class="row g-3 mb-4">
        <?php
        $fields=[
          ['fa-user','Nama',$viewBooking['customer_name']],
          ['fa-phone','HP / WA',$viewBooking['customer_phone']],
          ['fa-envelope','Email',$viewBooking['customer_email']],
          ['fa-laptop','Perangkat',$viewBooking['device_brand'].' '.$viewBooking['device_model']],
          ['fa-tag','Jenis',$viewBooking['device_type']],
          ['fa-tools','Layanan',$viewBooking['service_name']??'—'],
          ['fa-calendar','Tanggal',date('d M Y',strtotime($viewBooking['preferred_date']))],
          ['fa-clock','Waktu',$viewBooking['preferred_time']],
          ['fa-truck','Metode',$viewBooking['pickup_method']==='jemput_antar'?'Jemput & Antar':'Datang Langsung'],
        ];
        foreach ($fields as [$icon,$label,$val]):
        ?>
        <div class="col-md-6">
          <div style="display:flex;gap:8px;">
            <i class="fas <?= $icon ?>" style="color:var(--gold);width:16px;margin-top:3px;font-size:12px;"></i>
            <div><div style="font-size:10px;text-transform:uppercase;letter-spacing:1px;color:var(--text-muted);font-family:var(--font-mono);"><?= $label ?></div>
              <div style="font-size:14px;color:var(--text-primary);"><?= htmlspecialchars($val) ?></div></div>
          </div>
        </div>
        <?php endforeach; ?>
        <?php if ($viewBooking['address']): ?>
        <div class="col-12">
          <div style="display:flex;gap:8px;"><i class="fas fa-map-marker-alt" style="color:var(--gold);width:16px;margin-top:3px;font-size:12px;"></i>
            <div><div style="font-size:10px;text-transform:uppercase;letter-spacing:1px;color:var(--text-muted);font-family:var(--font-mono);">Alamat</div>
              <div style="font-size:14px;color:var(--text-primary);"><?= htmlspecialchars($viewBooking['address']) ?></div></div>
          </div>
        </div>
        <?php endif; ?>
        <div class="col-12">
          <div style="background:var(--bg-surface);border:1px solid var(--border);border-radius:6px;padding:14px;">
            <div style="font-size:10px;text-transform:uppercase;letter-spacing:1px;color:var(--text-muted);font-family:var(--font-mono);margin-bottom:6px;">Deskripsi Kerusakan</div>
            <div style="font-size:14px;color:var(--text-secondary);line-height:1.7;"><?= htmlspecialchars($viewBooking['problem_desc']) ?></div>
          </div>
        </div>
      </div>

      <!-- Update Status -->
      <div style="background:var(--bg-surface);border:1px solid var(--border-gold);border-radius:var(--radius-md);padding:20px;">
        <div style="font-size:11px;text-transform:uppercase;letter-spacing:1px;color:var(--text-muted);font-family:var(--font-mono);margin-bottom:14px;">
          <i class="fas fa-sliders-h text-gold me-2"></i>Update Status & Biaya
        </div>
        <form method="POST" action="process/bookings.php" class="admin-form">
          <input type="hidden" name="action" value="update_status">
          <input type="hidden" name="id" value="<?= $viewBooking['id'] ?>">
          <input type="hidden" name="redirect_to" value="bookings.php?status=<?= urlencode($filterStatus) ?>&q=<?= urlencode($search) ?>&page=<?= $page ?>">
          <div class="row g-3">
            <div class="col-md-4">
              <label>Status</label>
              <select name="status" class="form-select">
                <?php foreach ($statusLabels as $key => [$label,$color]): ?>
                <option value="<?= $key ?>" <?= $viewBooking['status']===$key?'selected':'' ?>><?= $label ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-4">
              <label>Estimasi Biaya (Rp)</label>
              <input type="number" name="estimated_cost" class="form-control" value="<?= $viewBooking['estimated_cost'] ?>" min="0">
            </div>
            <div class="col-md-4">
              <label>Biaya Aktual (Rp)</label>
              <input type="number" name="actual_cost" class="form-control" value="<?= $viewBooking['actual_cost'] ?>" min="0">
            </div>
            <div class="col-12">
              <label>Catatan Admin</label>
              <textarea name="admin_notes" class="form-control" rows="2"><?= htmlspecialchars($viewBooking['admin_notes']??'') ?></textarea>
            </div>
            <div class="col-12" style="display:flex;gap:8px;align-items:center;">
              <button type="submit" class="btn-new-record" style="padding:10px 22px;"><i class="fas fa-save me-1"></i>Simpan</button>
              <a href="https://wa.me/<?= preg_replace('/\D/','', $viewBooking['customer_phone']) ?>?text=Halo%20<?= urlencode($viewBooking['customer_name']) ?>,%20ini%20update%20status%20booking%20<?= urlencode($viewBooking['booking_code']) ?>" target="_blank"
                 class="btn-action btn-view" style="height:auto;padding:10px 14px;"><i class="fab fa-whatsapp me-1"></i> WA</a>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
