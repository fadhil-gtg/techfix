<?php
// admin/process/gallery.php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once '../../config/database.php';
requireAdminLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect(SITE_URL.'/admin/gallery.php');

$action = sanitize($_POST['action'] ?? '');
$pdo    = getDB();

$allowedCats = ['before_after','workshop','tools','completed_work','team'];
$uploadDir   = __DIR__ . '/../../uploads/gallery/';

function handleImageUpload(array $file, string $uploadDir): ?string {
    if ($file['error'] !== UPLOAD_ERR_OK) return null;

    $maxSize  = 5 * 1024 * 1024; // 5MB
    $allowed  = ['image/jpeg','image/png','image/webp'];
    $mimeType = mime_content_type($file['tmp_name']);

    if ($file['size'] > $maxSize) throw new RuntimeException('Ukuran file melebihi 5MB.');
    if (!in_array($mimeType, $allowed)) throw new RuntimeException('Format file tidak didukung. Gunakan JPG, PNG, atau WebP.');

    $ext      = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = 'gallery_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
    $destPath = $uploadDir . $filename;

    if (!move_uploaded_file($file['tmp_name'], $destPath)) {
        throw new RuntimeException('Gagal menyimpan file. Periksa izin folder uploads.');
    }
    return $filename;
}

switch ($action) {
  case 'create':
    $title     = sanitize($_POST['title'] ?? '');
    $category  = sanitize($_POST['category'] ?? 'completed_work');
    $desc      = sanitize($_POST['description'] ?? '');
    $sortOrder = (int)($_POST['sort_order'] ?? 0);
    $isActive  = (int)($_POST['is_active'] ?? 1);

    if (empty($title)) { flashMessage('error','Judul foto wajib diisi.'); redirect(SITE_URL.'/admin/gallery.php'); }
    if (!in_array($category, $allowedCats)) $category = 'completed_work';
    if (empty($_FILES['image']['name'])) { flashMessage('error','Foto wajib diunggah.'); redirect(SITE_URL.'/admin/gallery.php'); }

    try {
        $filename = handleImageUpload($_FILES['image'], $uploadDir);
        if (!$filename) { flashMessage('error','Gagal memproses file.'); redirect(SITE_URL.'/admin/gallery.php'); }
        $stmt = $pdo->prepare("INSERT INTO gallery (title,description,image,category,is_active,sort_order) VALUES (?,?,?,?,?,?)");
        $stmt->execute([$title,$desc,$filename,$category,$isActive,$sortOrder]);
        flashMessage('success','Foto berhasil ditambahkan.');
    } catch (RuntimeException $e) {
        flashMessage('error', $e->getMessage());
    }
    break;

  case 'update':
    $id        = (int)($_POST['id'] ?? 0);
    $title     = sanitize($_POST['title'] ?? '');
    $category  = sanitize($_POST['category'] ?? 'completed_work');
    $desc      = sanitize($_POST['description'] ?? '');
    $sortOrder = (int)($_POST['sort_order'] ?? 0);
    $isActive  = (int)($_POST['is_active'] ?? 1);
    $oldImage  = sanitize($_POST['old_image'] ?? '');

    if (!$id)        { flashMessage('error','ID tidak valid.'); redirect(SITE_URL.'/admin/gallery.php'); }
    if (empty($title)) { flashMessage('error','Judul foto wajib diisi.'); redirect(SITE_URL.'/admin/gallery.php'); }
    if (!in_array($category, $allowedCats)) $category = 'completed_work';

    $imageFile = $oldImage; // keep old image by default
    if (!empty($_FILES['image']['name']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        try {
            $newFile = handleImageUpload($_FILES['image'], $uploadDir);
            if ($newFile) {
                // Delete old file if exists
                if ($oldImage && file_exists($uploadDir . $oldImage)) unlink($uploadDir . $oldImage);
                $imageFile = $newFile;
            }
        } catch (RuntimeException $e) {
            flashMessage('error', $e->getMessage()); redirect(SITE_URL.'/admin/gallery.php');
        }
    }

    $stmt = $pdo->prepare("UPDATE gallery SET title=?,description=?,image=?,category=?,is_active=?,sort_order=? WHERE id=?");
    $stmt->execute([$title,$desc,$imageFile,$category,$isActive,$sortOrder,$id]);
    flashMessage('success','Foto berhasil diperbarui.');
    break;

  case 'delete':
    $id = (int)($_POST['id'] ?? 0);
    if (!$id) { flashMessage('error','ID tidak valid.'); redirect(SITE_URL.'/admin/gallery.php'); }
    $row = $pdo->prepare("SELECT image FROM gallery WHERE id=?"); $row->execute([$id]); $row = $row->fetch();
    if ($row && $row['image'] && file_exists($uploadDir.$row['image'])) unlink($uploadDir.$row['image']);
    $pdo->prepare("DELETE FROM gallery WHERE id=?")->execute([$id]);
    flashMessage('success','Foto berhasil dihapus.');
    break;
}

redirect(SITE_URL.'/admin/gallery.php');
