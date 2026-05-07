<?php
// admin/process/testimonials.php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once '../../config/database.php';
requireAdminLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect(SITE_URL.'/admin/testimonials.php');

$action = sanitize($_POST['action'] ?? '');
$pdo    = getDB();

switch ($action) {
  case 'create':
  case 'update':
    $name       = sanitize($_POST['customer_name'] ?? '');
    $city       = sanitize($_POST['customer_city'] ?? '');
    $device     = sanitize($_POST['device_type'] ?? '');
    $serviceId  = !empty($_POST['service_id']) ? (int)$_POST['service_id'] : null;
    $rating     = max(1, min(5, (int)($_POST['rating'] ?? 5)));
    $message    = sanitize($_POST['message'] ?? '');
    $isActive   = (int)($_POST['is_active'] ?? 1);
    $isFeatured = (int)($_POST['is_featured'] ?? 0);

    if (empty($name))    { flashMessage('error','Nama pelanggan wajib diisi.');   redirect(SITE_URL.'/admin/testimonials.php'); }
    if (empty($message)) { flashMessage('error','Isi testimoni wajib diisi.');    redirect(SITE_URL.'/admin/testimonials.php'); }

    if ($action === 'create') {
        $stmt = $pdo->prepare("INSERT INTO testimonials (customer_name,customer_city,device_type,service_id,rating,message,is_active,is_featured) VALUES (?,?,?,?,?,?,?,?)");
        $stmt->execute([$name,$city,$device,$serviceId,$rating,$message,$isActive,$isFeatured]);
        flashMessage('success','Testimoni berhasil ditambahkan.');
    } else {
        $id = (int)($_POST['id'] ?? 0);
        if (!$id) { flashMessage('error','ID tidak valid.'); redirect(SITE_URL.'/admin/testimonials.php'); }
        $stmt = $pdo->prepare("UPDATE testimonials SET customer_name=?,customer_city=?,device_type=?,service_id=?,rating=?,message=?,is_active=?,is_featured=? WHERE id=?");
        $stmt->execute([$name,$city,$device,$serviceId,$rating,$message,$isActive,$isFeatured,$id]);
        flashMessage('success','Testimoni berhasil diperbarui.');
    }
    break;

  case 'delete':
    $id = (int)($_POST['id'] ?? 0);
    if (!$id) { flashMessage('error','ID tidak valid.'); redirect(SITE_URL.'/admin/testimonials.php'); }
    $pdo->prepare("DELETE FROM testimonials WHERE id=?")->execute([$id]);
    flashMessage('success','Testimoni berhasil dihapus.');
    break;
}

redirect(SITE_URL.'/admin/testimonials.php');
