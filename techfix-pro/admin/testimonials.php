<?php
$pageTitle = 'Kelola Testimoni';
require_once 'includes/header.php';

$pdo = getDB();
$testimonials = $pdo->query("
  SELECT t.*, s.name AS service_name
  FROM testimonials t
  LEFT JOIN services s ON t.service_id = s.id
  ORDER BY t.is_featured DESC, t.created_at DESC
")->fetchAll();

$services = $pdo->query("SELECT id, name FROM services WHERE is_active=1 ORDER BY sort_order")->fetchAll();
?>

<div class="d-flex align-items-center justify-content-between mb-4">
  <div>
    <h2 style="font-size:24px;margin-bottom:4px;">Kelola <span style="color:var(--gold)">Testimoni</span></h2>
    <p style="font-size:13px;color:var(--text-muted);margin:0;">Kelola ulasan dan testimoni pelanggan yang tampil di website.</p>
  </div>
  <button class="btn-new-record" onclick="openTestimonialModal()">
    <i class="fas fa-plus"></i> Tambah Testimoni
  </button>
</div>

<!-- Stats Row -->
<div class="row g-3 mb-4">
  <?php
  $totalT   = $pdo->query("SELECT COUNT(*) FROM testimonials")->fetchColumn();
  $activeT  = $pdo->query("SELECT COUNT(*) FROM testimonials WHERE is_active=1")->fetchColumn();
  $featuredT= $pdo->query("SELECT COUNT(*) FROM testimonials WHERE is_featured=1")->fetchColumn();
  $avgRating= round($pdo->query("SELECT AVG(rating) FROM testimonials WHERE is_active=1")->fetchColumn(), 1);
  $tstats = [
    ['fa-comment-alt','Total','var(--gold)',$totalT],
    ['fa-check-circle','Aktif','var(--success)',$activeT],
    ['fa-award','Featured','var(--amber)',$featuredT],
    ['fa-star','Rata-rata Rating','#C084FC',$avgRating.' / 5'],
  ];
  foreach ($tstats as [$icon,$label,$color,$val]):
  ?>
  <div class="col-6 col-md-3">
    <div class="stat-card" style="--card-color:<?= $color ?>;--card-icon-bg:rgba(0,0,0,0.2);--card-icon-border:rgba(255,255,255,0.05);">
      <div class="stat-card-icon"><i class="fas <?= $icon ?>"></i></div>
      <div class="stat-card-body">
        <div class="stat-card-label"><?= $label ?></div>
        <div class="stat-card-value"><?= $val ?></div>
      </div>
    </div>
  </div>
  <?php endforeach; ?>
</div>

<!-- Table -->
<div class="admin-table-wrap">
  <div class="admin-table-header">
    <span class="admin-table-title">Daftar Testimoni (<?= count($testimonials) ?>)</span>
    <div class="admin-table-search">
      <i class="fas fa-search"></i>
      <input type="text" id="tableSearch" placeholder="Cari testimoni...">
    </div>
  </div>
  <div style="overflow-x:auto;">
    <table class="tfp-table">
      <thead>
        <tr>
          <th>#</th>
          <th>Pelanggan</th>
          <th>Layanan</th>
          <th>Rating</th>
          <th>Pesan</th>
          <th>Status</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($testimonials as $i => $t): ?>
        <tr>
          <td style="font-family:var(--font-mono);color:var(--text-muted);font-size:12px;"><?= $i+1 ?></td>
          <td>
            <div style="display:flex;align-items:center;gap:10px;">
              <div style="width:34px;height:34px;background:linear-gradient(135deg,var(--gold),var(--amber));border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:13px;color:#000;flex-shrink:0;">
                <?= strtoupper(substr($t['customer_name'],0,1)) ?>
              </div>
              <div>
                <div class="fw-600" style="font-size:14px;"><?= htmlspecialchars($t['customer_name']) ?></div>
                <div style="font-size:11px;color:var(--text-muted);">
                  <?= htmlspecialchars($t['device_type']??'') ?>
                  <?php if ($t['customer_city']): ?> · <?= htmlspecialchars($t['customer_city']) ?><?php endif; ?>
                </div>
              </div>
            </div>
          </td>
          <td style="font-size:13px;color:var(--text-muted);"><?= htmlspecialchars($t['service_name']??'—') ?></td>
          <td>
            <div style="color:var(--gold);font-size:13px;">
              <?php for ($s=0;$s<$t['rating'];$s++): ?><i class="fas fa-star"></i><?php endfor; ?>
              <span style="font-family:var(--font-mono);margin-left:4px;font-size:12px;"><?= $t['rating'] ?>/5</span>
            </div>
          </td>
          <td style="max-width:240px;">
            <div style="font-size:13px;color:var(--text-secondary);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:220px;" title="<?= htmlspecialchars($t['message']) ?>">
              "<?= htmlspecialchars(substr($t['message'],0,80)) ?><?= strlen($t['message'])>80?'...':'' ?>"
            </div>
          </td>
          <td>
            <div style="display:flex;flex-direction:column;gap:4px;">
              <span class="status-badge <?= $t['is_active'] ? 'status-active' : 'status-inactive' ?>"><?= $t['is_active'] ? 'Aktif' : 'Nonaktif' ?></span>
              <?php if ($t['is_featured']): ?>
              <span class="status-badge" style="background:rgba(201,162,39,0.1);color:var(--gold);border:1px solid rgba(201,162,39,0.2);">Featured</span>
              <?php endif; ?>
            </div>
          </td>
          <td>
            <div class="action-btns">
              <button class="btn-action btn-edit" onclick="editTestimonial(<?= htmlspecialchars(json_encode($t)) ?>)">
                <i class="fas fa-pen"></i> Edit
              </button>
              <form id="delT<?= $t['id'] ?>" method="POST" action="process/testimonials.php" style="display:inline;">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?= $t['id'] ?>">
              </form>
              <button class="btn-action btn-delete" onclick="confirmDelete('delT<?= $t['id'] ?>')">
                <i class="fas fa-trash"></i>
              </button>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($testimonials)): ?>
        <tr><td colspan="7" style="text-align:center;padding:40px;color:var(--text-muted);">Belum ada testimoni.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Testimonial Modal -->
<div class="tfp-modal" id="testimonialModal">
  <div class="modal-box">
    <div class="modal-header">
      <div class="modal-header-icon"><i class="fas fa-star"></i></div>
      <h5 class="modal-title" id="testimonialModalTitle">Tambah Testimoni</h5>
      <button class="modal-close" onclick="closeTestimonialModal()"><i class="fas fa-times"></i></button>
    </div>
    <form method="POST" action="process/testimonials.php" class="admin-form">
      <input type="hidden" name="action" id="tAction" value="create">
      <input type="hidden" name="id" id="tId" value="">
      <div class="modal-body">
        <div class="row g-3">
          <div class="col-md-6">
            <label>Nama Pelanggan <span style="color:var(--danger)">*</span></label>
            <input type="text" name="customer_name" id="tName" class="form-control" required>
          </div>
          <div class="col-md-6">
            <label>Kota</label>
            <input type="text" name="customer_city" id="tCity" class="form-control" placeholder="Surabaya">
          </div>
          <div class="col-md-6">
            <label>Jenis Perangkat</label>
            <input type="text" name="device_type" id="tDevice" class="form-control" placeholder="iPhone 13 Pro">
          </div>
          <div class="col-md-6">
            <label>Layanan Terkait</label>
            <select name="service_id" id="tService" class="form-select">
              <option value="">— Pilih Layanan (opsional) —</option>
              <?php foreach ($services as $svc): ?>
              <option value="<?= $svc['id'] ?>"><?= htmlspecialchars($svc['name']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-md-4">
            <label>Rating <span style="color:var(--danger)">*</span></label>
            <select name="rating" id="tRating" class="form-select" required>
              <option value="5">⭐⭐⭐⭐⭐ (5)</option>
              <option value="4">⭐⭐⭐⭐ (4)</option>
              <option value="3">⭐⭐⭐ (3)</option>
              <option value="2">⭐⭐ (2)</option>
              <option value="1">⭐ (1)</option>
            </select>
          </div>
          <div class="col-md-4">
            <label>Status</label>
            <select name="is_active" id="tActive" class="form-select">
              <option value="1">Aktif (tampil)</option>
              <option value="0">Nonaktif (tersembunyi)</option>
            </select>
          </div>
          <div class="col-md-4">
            <label>Featured (Unggulan)</label>
            <select name="is_featured" id="tFeatured" class="form-select">
              <option value="0">Tidak</option>
              <option value="1">Ya (tampil di beranda)</option>
            </select>
          </div>
          <div class="col-12">
            <label>Isi Testimoni <span style="color:var(--danger)">*</span></label>
            <textarea name="message" id="tMessage" class="form-control" rows="4" required placeholder="Tulis isi testimoni pelanggan..."></textarea>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" onclick="closeTestimonialModal()" style="background:var(--bg-surface);border:1px solid var(--border);border-radius:var(--radius-sm);padding:10px 20px;color:var(--text-muted);cursor:pointer;font-size:13px;">Batal</button>
        <button type="submit" class="btn-new-record" style="padding:10px 24px;"><i class="fas fa-save me-1"></i> Simpan</button>
      </div>
    </form>
  </div>
</div>

<script>
function openTestimonialModal() {
  document.getElementById('testimonialModalTitle').textContent = 'Tambah Testimoni';
  document.getElementById('tAction').value = 'create';
  document.getElementById('tId').value = '';
  document.querySelector('#testimonialModal form').reset();
  document.getElementById('testimonialModal').classList.add('show');
}
function editTestimonial(data) {
  document.getElementById('testimonialModalTitle').textContent = 'Edit Testimoni';
  document.getElementById('tAction').value = 'update';
  document.getElementById('tId').value = data.id;
  document.getElementById('tName').value = data.customer_name || '';
  document.getElementById('tCity').value = data.customer_city || '';
  document.getElementById('tDevice').value = data.device_type || '';
  document.getElementById('tService').value = data.service_id || '';
  document.getElementById('tRating').value = data.rating || 5;
  document.getElementById('tActive').value = data.is_active;
  document.getElementById('tFeatured').value = data.is_featured;
  document.getElementById('tMessage').value = data.message || '';
  document.getElementById('testimonialModal').classList.add('show');
}
function closeTestimonialModal() { document.getElementById('testimonialModal').classList.remove('show'); }
document.getElementById('testimonialModal')?.addEventListener('click', function(e) { if (e.target===this) closeTestimonialModal(); });
</script>

<?php require_once 'includes/footer.php'; ?>
