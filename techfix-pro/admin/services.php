<?php
$pageTitle = 'Kelola Layanan';
require_once 'includes/header.php';

$pdo = getDB();
$services = $pdo->query("SELECT * FROM services ORDER BY sort_order, created_at DESC")->fetchAll();

// Edit mode
$editService = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM services WHERE id = ?");
    $stmt->execute([(int)$_GET['edit']]);
    $editService = $stmt->fetch();
}
?>

<div class="d-flex align-items-center justify-content-between mb-4">
  <div>
    <h2 style="font-size:24px;margin-bottom:4px;">Kelola <span style="color:var(--gold)">Layanan</span></h2>
    <p style="font-size:13px;color:var(--text-muted);margin:0;">Tambah, edit, dan kelola layanan servis yang ditampilkan di website.</p>
  </div>
  <button class="btn-new-record" onclick="openServiceModal()">
    <i class="fas fa-plus"></i> Tambah Layanan
  </button>
</div>

<!-- Services Table -->
<div class="admin-table-wrap">
  <div class="admin-table-header">
    <span class="admin-table-title">Daftar Layanan (<?= count($services) ?>)</span>
    <div class="admin-table-search">
      <i class="fas fa-search"></i>
      <input type="text" id="tableSearch" placeholder="Cari layanan...">
    </div>
  </div>
  <div style="overflow-x:auto;">
    <table class="tfp-table">
      <thead>
        <tr>
          <th>#</th>
          <th>Layanan</th>
          <th>Harga</th>
          <th>Durasi</th>
          <th>Urutan</th>
          <th>Status</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($services as $i => $svc): ?>
        <tr>
          <td style="font-family:var(--font-mono);color:var(--text-muted);font-size:12px;"><?= $i+1 ?></td>
          <td>
            <div style="display:flex;align-items:center;gap:12px;">
              <div style="width:38px;height:38px;background:rgba(201,162,39,0.1);border:1px solid rgba(201,162,39,0.2);border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:16px;color:var(--gold);">
                <i class="fas <?= htmlspecialchars($svc['icon']) ?>"></i>
              </div>
              <div>
                <div class="fw-600"><?= htmlspecialchars($svc['name']) ?></div>
                <div style="font-size:11px;color:var(--text-muted);font-family:var(--font-mono);">/<?= htmlspecialchars($svc['slug']) ?></div>
              </div>
            </div>
          </td>
          <td>
            <?php if ($svc['price_min']): ?>
            <div style="font-family:var(--font-mono);font-size:12px;color:var(--gold);">
              <?= formatRupiah($svc['price_min']) ?><br>
              <span style="color:var(--text-muted);">s/d <?= formatRupiah($svc['price_max']) ?></span>
            </div>
            <?php else: ?>
            <span style="color:var(--text-muted);font-size:12px;">—</span>
            <?php endif; ?>
          </td>
          <td style="font-size:13px;color:var(--text-secondary);"><?= htmlspecialchars($svc['duration'] ?? '—') ?></td>
          <td>
            <span style="font-family:var(--font-mono);font-size:13px;background:var(--bg-surface);border:1px solid var(--border);border-radius:4px;padding:3px 8px;">
              <?= (int)$svc['sort_order'] ?>
            </span>
          </td>
          <td>
            <span class="status-badge <?= $svc['is_active'] ? 'status-active' : 'status-inactive' ?>">
              <?= $svc['is_active'] ? 'Aktif' : 'Nonaktif' ?>
            </span>
          </td>
          <td>
            <div class="action-btns">
              <button class="btn-action btn-edit" onclick="editService(<?= htmlspecialchars(json_encode($svc)) ?>)">
                <i class="fas fa-pen"></i> Edit
              </button>
              <form id="delSvc<?= $svc['id'] ?>" method="POST" action="process/services.php" style="display:inline;">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?= $svc['id'] ?>">
              </form>
              <button class="btn-action btn-delete" onclick="confirmDelete('delSvc<?= $svc['id'] ?>')">
                <i class="fas fa-trash"></i>
              </button>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($services)): ?>
        <tr><td colspan="7" style="text-align:center;padding:40px;color:var(--text-muted);">Belum ada layanan. Tambah layanan pertama Anda.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Service Modal -->
<div class="tfp-modal" id="serviceModal">
  <div class="modal-box" style="max-width:720px;">
    <div class="modal-header">
      <div class="modal-header-icon"><i class="fas fa-tools"></i></div>
      <h5 class="modal-title" id="serviceModalTitle">Tambah Layanan</h5>
      <button class="modal-close" onclick="closeServiceModal()"><i class="fas fa-times"></i></button>
    </div>
    <form method="POST" action="process/services.php" class="admin-form" id="serviceForm">
      <input type="hidden" name="action" id="serviceAction" value="create">
      <input type="hidden" name="id" id="serviceId" value="">
      <div class="modal-body">
        <div class="row g-3">
          <div class="col-md-8">
            <label>Nama Layanan <span style="color:var(--danger)">*</span></label>
            <input type="text" name="name" id="svcName" class="form-control" placeholder="Contoh: Servis Laptop & Notebook" required>
          </div>
          <div class="col-md-4">
            <label>Icon (Font Awesome class)</label>
            <div style="position:relative;">
              <input type="text" name="icon" id="svcIcon" class="form-control" placeholder="fa-laptop" value="fa-tools">
              <div id="iconPreview" style="position:absolute;right:12px;top:50%;transform:translateY(-50%);font-size:16px;color:var(--gold);"></div>
            </div>
          </div>
          <div class="col-12">
            <label>Slug URL <span style="color:var(--danger)">*</span></label>
            <input type="text" name="slug" id="svcSlug" class="form-control" placeholder="servis-laptop" required style="font-family:var(--font-mono);">
          </div>
          <div class="col-12">
            <label>Deskripsi Singkat <span style="color:var(--danger)">*</span></label>
            <textarea name="short_desc" id="svcShortDesc" class="form-control" rows="2" placeholder="Deskripsi singkat untuk card layanan" required></textarea>
          </div>
          <div class="col-12">
            <label>Deskripsi Lengkap (HTML diizinkan)</label>
            <textarea name="description" id="svcDesc" class="form-control" rows="5" placeholder="Deskripsi lengkap layanan..."></textarea>
          </div>
          <div class="col-md-4">
            <label>Harga Minimum (Rp)</label>
            <input type="number" name="price_min" id="svcPriceMin" class="form-control" placeholder="150000" min="0">
          </div>
          <div class="col-md-4">
            <label>Harga Maksimum (Rp)</label>
            <input type="number" name="price_max" id="svcPriceMax" class="form-control" placeholder="1500000" min="0">
          </div>
          <div class="col-md-4">
            <label>Estimasi Durasi</label>
            <input type="text" name="duration" id="svcDuration" class="form-control" placeholder="1–3 Hari Kerja">
          </div>
          <div class="col-md-4">
            <label>Urutan Tampil</label>
            <input type="number" name="sort_order" id="svcSort" class="form-control" value="0" min="0">
          </div>
          <div class="col-md-4">
            <label>Status</label>
            <select name="is_active" id="svcActive" class="form-select">
              <option value="1">Aktif</option>
              <option value="0">Nonaktif</option>
            </select>
          </div>
          <div class="col-12">
            <label>Fitur Layanan (satu per baris)</label>
            <textarea name="features_text" id="svcFeatures" class="form-control" rows="4" placeholder="Diagnostik gratis&#10;Komponen OEM/Original&#10;Garansi servis 30 hari"></textarea>
            <div style="font-size:11px;color:var(--text-muted);margin-top:4px;">Tulis setiap fitur pada baris baru. Maksimal 8 fitur.</div>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" onclick="closeServiceModal()" style="background:var(--bg-surface);border:1px solid var(--border);border-radius:var(--radius-sm);padding:10px 20px;color:var(--text-muted);cursor:pointer;font-size:13px;">
          Batal
        </button>
        <button type="submit" class="btn-new-record" style="padding:10px 24px;">
          <i class="fas fa-save me-1"></i> Simpan
        </button>
      </div>
    </form>
  </div>
</div>

<script>
function openServiceModal(data) {
  document.getElementById('serviceModalTitle').textContent = 'Tambah Layanan';
  document.getElementById('serviceAction').value = 'create';
  document.getElementById('serviceId').value = '';
  document.getElementById('serviceForm').reset();
  document.getElementById('svcSort').value = '0';
  document.getElementById('svcActive').value = '1';
  document.getElementById('serviceModal').classList.add('show');
}

function editService(data) {
  document.getElementById('serviceModalTitle').textContent = 'Edit Layanan';
  document.getElementById('serviceAction').value = 'update';
  document.getElementById('serviceId').value = data.id;
  document.getElementById('svcName').value = data.name || '';
  document.getElementById('svcSlug').value = data.slug || '';
  document.getElementById('svcIcon').value = data.icon || 'fa-tools';
  document.getElementById('svcShortDesc').value = data.short_desc || '';
  document.getElementById('svcDesc').value = data.description || '';
  document.getElementById('svcPriceMin').value = data.price_min || '';
  document.getElementById('svcPriceMax').value = data.price_max || '';
  document.getElementById('svcDuration').value = data.duration || '';
  document.getElementById('svcSort').value = data.sort_order || 0;
  document.getElementById('svcActive').value = data.is_active;
  // Parse features JSON to textarea
  try {
    const feats = JSON.parse(data.features || '[]');
    document.getElementById('svcFeatures').value = feats.join('\n');
  } catch(e) {
    document.getElementById('svcFeatures').value = '';
  }
  updateIconPreview();
  document.getElementById('serviceModal').classList.add('show');
}

function closeServiceModal() {
  document.getElementById('serviceModal').classList.remove('show');
}

// Auto-slug from name
document.getElementById('svcName')?.addEventListener('input', function() {
  const slug = this.value.toLowerCase()
    .replace(/[^a-z0-9\s-]/g, '')
    .replace(/\s+/g, '-')
    .replace(/-+/g, '-')
    .trim('-');
  if (document.getElementById('serviceAction').value === 'create') {
    document.getElementById('svcSlug').value = slug;
  }
});

// Icon preview
function updateIconPreview() {
  const icon = document.getElementById('svcIcon')?.value || '';
  const preview = document.getElementById('iconPreview');
  if (preview) preview.innerHTML = icon ? `<i class="fas ${icon}"></i>` : '';
}
document.getElementById('svcIcon')?.addEventListener('input', updateIconPreview);

// Close modal on backdrop click
document.getElementById('serviceModal')?.addEventListener('click', function(e) {
  if (e.target === this) closeServiceModal();
});
</script>

<?php require_once 'includes/footer.php'; ?>
