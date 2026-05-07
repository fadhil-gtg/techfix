<?php
// admin/process/services.php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once '../../config/database.php';
requireAdminLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect(SITE_URL . '/admin/services.php');

$action = sanitize($_POST['action'] ?? '');
$pdo    = getDB();

switch ($action) {

  case 'create':
  case 'update':
    $name      = sanitize($_POST['name'] ?? '');
    $slug      = sanitize($_POST['slug'] ?? '');
    $icon      = sanitize($_POST['icon'] ?? 'fa-tools');
    $shortDesc = sanitize($_POST['short_desc'] ?? '');
    $desc      = trim($_POST['description'] ?? '');
    $priceMin  = !empty($_POST['price_min']) ? (float)$_POST['price_min'] : null;
    $priceMax  = !empty($_POST['price_max']) ? (float)$_POST['price_max'] : null;
    $duration  = sanitize($_POST['duration'] ?? '');
    $sortOrder = (int)($_POST['sort_order'] ?? 0);
    $isActive  = (int)($_POST['is_active'] ?? 1);

    // Parse features from textarea (one per line)
    $featText = trim($_POST['features_text'] ?? '');
    $features = [];
    if ($featText) {
        $lines = array_filter(array_map('trim', explode("\n", $featText)));
        $features = array_slice(array_values($lines), 0, 8);
    }
    $featuresJson = json_encode($features, JSON_UNESCAPED_UNICODE);

    // Validations
    if (empty($name))      { flashMessage('error', 'Nama layanan wajib diisi.'); redirect(SITE_URL.'/admin/services.php'); }
    if (empty($slug))      { flashMessage('error', 'Slug URL wajib diisi.');      redirect(SITE_URL.'/admin/services.php'); }
    if (empty($shortDesc)) { flashMessage('error', 'Deskripsi singkat wajib diisi.'); redirect(SITE_URL.'/admin/services.php'); }

    // Sanitize slug
    $slug = preg_replace('/[^a-z0-9-]/', '', strtolower($slug));

    if ($action === 'create') {
        // Check slug uniqueness
        $check = $pdo->prepare("SELECT id FROM services WHERE slug = ?");
        $check->execute([$slug]);
        if ($check->fetch()) {
            flashMessage('error', 'Slug sudah digunakan. Gunakan slug yang berbeda.');
            redirect(SITE_URL.'/admin/services.php');
        }
        $stmt = $pdo->prepare("INSERT INTO services (name,slug,icon,short_desc,description,price_min,price_max,duration,features,is_active,sort_order) VALUES (?,?,?,?,?,?,?,?,?,?,?)");
        $stmt->execute([$name,$slug,$icon,$shortDesc,$desc,$priceMin,$priceMax,$duration,$featuresJson,$isActive,$sortOrder]);
        flashMessage('success', 'Layanan berhasil ditambahkan.');
    } else {
        $id = (int)($_POST['id'] ?? 0);
        if (!$id) { flashMessage('error','ID tidak valid.'); redirect(SITE_URL.'/admin/services.php'); }
        // Check slug uniqueness (exclude current)
        $check = $pdo->prepare("SELECT id FROM services WHERE slug = ? AND id != ?");
        $check->execute([$slug, $id]);
        if ($check->fetch()) {
            flashMessage('error', 'Slug sudah digunakan oleh layanan lain.');
            redirect(SITE_URL.'/admin/services.php');
        }
        $stmt = $pdo->prepare("UPDATE services SET name=?,slug=?,icon=?,short_desc=?,description=?,price_min=?,price_max=?,duration=?,features=?,is_active=?,sort_order=?,updated_at=NOW() WHERE id=?");
        $stmt->execute([$name,$slug,$icon,$shortDesc,$desc,$priceMin,$priceMax,$duration,$featuresJson,$isActive,$sortOrder,$id]);
        flashMessage('success', 'Layanan berhasil diperbarui.');
    }
    break;

  case 'delete':
    $id = (int)($_POST['id'] ?? 0);
    if (!$id) { flashMessage('error','ID tidak valid.'); redirect(SITE_URL.'/admin/services.php'); }
    // Check if service has bookings
    $checkBk = $pdo->prepare("SELECT COUNT(*) FROM bookings WHERE service_id = ?");
    $checkBk->execute([$id]);
    if ($checkBk->fetchColumn() > 0) {
        flashMessage('error','Tidak dapat menghapus layanan yang sudah memiliki data booking.');
        redirect(SITE_URL.'/admin/services.php');
    }
    $pdo->prepare("DELETE FROM services WHERE id = ?")->execute([$id]);
    flashMessage('success','Layanan berhasil dihapus.');
    break;

  default:
    flashMessage('error','Aksi tidak dikenal.');
}

redirect(SITE_URL.'/admin/services.php');
