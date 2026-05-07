<?php
$pageTitle = 'Kelola Galeri';
require_once 'includes/header.php';

$pdo = getDB();
$catFilter = sanitize($_GET['cat'] ?? '');
$cats = ['before_after'=>'Before & After','workshop'=>'Workshop','tools'=>'Peralatan','completed_work'=>'Hasil Servis','team'=>'Tim Kami'];

$sql = "SELECT * FROM gallery";
$params = [];
if ($catFilter && array_key_exists($catFilter, $cats)) {
    $sql .= " WHERE category = ?";
    $params[] = $catFilter;
}
$sql .= " ORDER BY sort_order, created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$items = $stmt->fetchAll();
?>

<div class="d-flex align-items-center justify-content-between mb-4">
  <div>
    <h2 style="font-size:24px;margin-bottom:4px;">Kelola <span style="color:var(--gold)">Galeri</span></h2>
    <p style="font-size:13px;color:var(--text-muted);margin:0;">Kelola foto workshop, hasil servis, dan tim yang ditampilkan di website.</p>
  </div>
  <button class="btn-new-record" onclick="openGalleryModal()">
    <i class="fas fa-plus"></i> Tambah Foto
  </button>
</div>

<!-- Category Filter -->
<div class="d-flex gap-2 flex-wrap mb-4">
  <a href="gallery.php" class="btn-action <?= !$catFilter ? 'btn-view' : '' ?>" style="height:auto;padding:8px 16px;<?= !$catFilter?'background:rgba(201,162,39,0.15);color:var(--gold);border-color:rgba(201,162,39,0.3);':'' ?>">Semua</a>
  <?php foreach ($cats as $key => $label): ?>
  <a href="?cat=<?= $key ?>" class="btn-action" style="height:auto;padding:8px 16px;<?= $catFilter===$key?'background:rgba(201,162,39,0.15);color:var(--gold);border-color:rgba(201,162,39,0.3);':'' ?>"><?= $label ?></a>
  <?php endforeach; ?>
</div>

<!-- Gallery Grid -->
<?php if (empty($items)): ?>
<div class="admin-table-wrap" style="padding:60px;text-align:center;">
  <i class="fas fa-images" style="font-size:48px;color:var(--text-muted);margin-bottom:16px;display:block;"></i>
  <p style="color:var(--text-muted);">Belum ada foto di kategori ini. Tambah foto pertama Anda!</p>
</div>
<?php else: ?>
<div class="row g-3">
  <?php foreach ($items as $item): ?>
  <div class="col-lg-3 col-md-4 col-6">
    <div style="background:var(--bg-card);border:1px solid var(--border);border-radius:var(--radius-md);overflow:hidden;transition:var(--transition);"
         onmouseover="this.style.borderColor='var(--border-gold)'" onmouseout="this.style.borderColor='var(--border)'">
      <!-- Image Preview -->
      <div style="position:relative;aspect-ratio:4/3;overflow:hidden;background:var(--bg-surface);">
        <img src="../uploads/gallery/<?= htmlspecialchars($item['image']) ?>"
             alt="<?= htmlspecialchars($item['title']) ?>"
             onerror="this.src='data:image/svg+xml,<svg xmlns=\'http://www.w3.org/2000/svg\' width=\'200\' height=\'150\'><rect fill=\'%231E1E1E\' width=\'200\' height=\'150\'/><text fill=\'%23666\' font-size=\'12\' x=\'50%\' y=\'50%\' text-anchor=\'middle\' dy=\'.3em\'>No Image</text></svg>'"
             style="width:100%;height:100%;object-fit:cover;transition:transform 0.3s ease;"
             onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
        <div style="position:absolute;top:8px;right:8px;">
          <span style="background:var(--bg-dark);border:1px solid var(--border);border-radius:20px;padding:3px 10px;font-size:10px;font-family:var(--font-mono);color:var(--text-muted);">
            <?= $cats[$item['category']] ?? $item['category'] ?>
          </span>
        </div>
        <?php if (!$item['is_active']): ?>
        <div style="position:absolute;inset:0;background:rgba(0,0,0,0.6);display:flex;align-items:center;justify-content:center;">
          <span style="font-size:11px;background:rgba(239,68,68,0.2);border:1px solid rgba(239,68,68,0.4);color:#F87171;border-radius:4px;padding:4px 10px;">Nonaktif</span>
        </div>
        <?php endif; ?>
      </div>
      <!-- Info & Actions -->
      <div style="padding:14px;">
        <div style="font-size:13px;font-weight:600;color:var(--text-primary);margin-bottom:4px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
          <?= htmlspecialchars($item['title']) ?>
        </div>
        <?php if ($item['description']): ?>
        <div style="font-size:11px;color:var(--text-muted);margin-bottom:10px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
          <?= htmlspecialchars($item['description']) ?>
        </div>
        <?php endif; ?>
        <div style="display:flex;gap:6px;">
          <button class="btn-action btn-edit" style="flex:1;justify-content:center;" onclick="editGallery(<?= htmlspecialchars(json_encode($item)) ?>)">
            <i class="fas fa-pen"></i> Edit
          </button>
          <form id="delG<?= $item['id'] ?>" method="POST" action="process/gallery.php" style="display:inline;flex:1;">
            <input type="hidden" name="action" value="delete">
            <input type="hidden" name="id" value="<?= $item['id'] ?>">
            <button type="button" class="btn-action btn-delete" style="width:100%;justify-content:center;" onclick="confirmDelete('delG<?= $item['id'] ?>')">
              <i class="fas fa-trash"></i>
            </button>
          </form>
        </div>
      </div>
    </div>
  </div>
  <?php endforeach; ?>
</div>
<?php endif; ?>

<!-- Gallery Modal -->
<div class="tfp-modal" id="galleryModal">
  <div class="modal-box">
    <div class="modal-header">
      <div class="modal-header-icon"><i class="fas fa-images"></i></div>
      <h5 class="modal-title" id="galleryModalTitle">Tambah Foto</h5>
      <button class="modal-close" onclick="closeGalleryModal()"><i class="fas fa-times"></i></button>
    </div>
    <form method="POST" action="process/gallery.php" class="admin-form" enctype="multipart/form-data">
      <input type="hidden" name="action" id="gAction" value="create">
      <input type="hidden" name="id" id="gId" value="">
      <input type="hidden" name="old_image" id="gOldImage" value="">
      <div class="modal-body">
        <div class="row g-3">
          <div class="col-12">
            <label>Judul Foto <span style="color:var(--danger)">*</span></label>
            <input type="text" name="title" id="gTitle" class="form-control" required>
          </div>
          <div class="col-12">
            <label>Upload Foto <span id="gImageRequired" style="color:var(--danger)">*</span></label>
            <input type="file" name="image" id="gImage" class="form-control" accept="image/jpeg,image/png,image/webp">
            <div style="font-size:11px;color:var(--text-muted);margin-top:4px;">Format: JPG, PNG, WebP. Maks 5MB. Saat edit, biarkan kosong jika tidak ingin mengganti foto.</div>
            <div id="imagePreviewWrap" style="display:none;margin-top:10px;">
              <img id="imagePreview" src="" alt="Preview" style="max-height:160px;border-radius:var(--radius-sm);border:1px solid var(--border);">
            </div>
          </div>
          <div class="col-md-6">
            <label>Kategori</label>
            <select name="category" id="gCat" class="form-select">
              <option value="completed_work">Hasil Servis</option>
              <option value="workshop">Workshop</option>
              <option value="tools">Peralatan</option>
              <option value="before_after">Before & After</option>
              <option value="team">Tim Kami</option>
            </select>
          </div>
          <div class="col-md-3">
            <label>Urutan</label>
            <input type="number" name="sort_order" id="gSort" class="form-control" value="0" min="0">
          </div>
          <div class="col-md-3">
            <label>Status</label>
            <select name="is_active" id="gActive" class="form-select">
              <option value="1">Aktif</option>
              <option value="0">Nonaktif</option>
            </select>
          </div>
          <div class="col-12">
            <label>Deskripsi (opsional)</label>
            <textarea name="description" id="gDesc" class="form-control" rows="2"></textarea>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" onclick="closeGalleryModal()" style="background:var(--bg-surface);border:1px solid var(--border);border-radius:var(--radius-sm);padding:10px 20px;color:var(--text-muted);cursor:pointer;font-size:13px;">Batal</button>
        <button type="submit" class="btn-new-record" style="padding:10px 24px;"><i class="fas fa-save me-1"></i> Simpan</button>
      </div>
    </form>
  </div>
</div>

<script>
function openGalleryModal() {
  document.getElementById('galleryModalTitle').textContent = 'Tambah Foto';
  document.getElementById('gAction').value = 'create';
  document.getElementById('gId').value = '';
  document.getElementById('gOldImage').value = '';
  document.getElementById('gImageRequired').style.display = 'inline';
  document.querySelector('#galleryModal form').reset();
  document.getElementById('imagePreviewWrap').style.display = 'none';
  document.getElementById('galleryModal').classList.add('show');
}
function editGallery(data) {
  document.getElementById('galleryModalTitle').textContent = 'Edit Foto';
  document.getElementById('gAction').value = 'update';
  document.getElementById('gId').value = data.id;
  document.getElementById('gOldImage').value = data.image;
  document.getElementById('gImageRequired').style.display = 'none';
  document.getElementById('gTitle').value = data.title || '';
  document.getElementById('gCat').value = data.category || 'completed_work';
  document.getElementById('gSort').value = data.sort_order || 0;
  document.getElementById('gActive').value = data.is_active;
  document.getElementById('gDesc').value = data.description || '';
  // Show current image preview
  const pw = document.getElementById('imagePreviewWrap');
  const pi = document.getElementById('imagePreview');
  if (data.image) { pi.src = '../uploads/gallery/' + data.image; pw.style.display = 'block'; }
  document.getElementById('galleryModal').classList.add('show');
}
function closeGalleryModal() { document.getElementById('galleryModal').classList.remove('show'); }
document.getElementById('galleryModal')?.addEventListener('click', function(e) { if(e.target===this) closeGalleryModal(); });

// Image file preview
document.getElementById('gImage')?.addEventListener('change', function() {
  const file = this.files[0];
  if (!file) return;
  const reader = new FileReader();
  reader.onload = e => {
    document.getElementById('imagePreview').src = e.target.result;
    document.getElementById('imagePreviewWrap').style.display = 'block';
  };
  reader.readAsDataURL(file);
});
</script>

<?php require_once 'includes/footer.php'; ?>
