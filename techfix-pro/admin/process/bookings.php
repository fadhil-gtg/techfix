<?php
// admin/process/bookings.php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once '../../config/database.php';
requireAdminLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect(SITE_URL.'/admin/bookings.php');

$action = sanitize($_POST['action'] ?? '');
$pdo    = getDB();

$allowedStatuses = ['pending','confirmed','in_progress','completed','cancelled'];

switch ($action) {
  case 'update_status':
    $id            = (int)($_POST['id'] ?? 0);
    $status        = sanitize($_POST['status'] ?? '');
    $adminNotes    = sanitize($_POST['admin_notes'] ?? '');
    $estimatedCost = !empty($_POST['estimated_cost']) ? (float)$_POST['estimated_cost'] : null;
    $actualCost    = !empty($_POST['actual_cost'])    ? (float)$_POST['actual_cost']    : null;
    $redirectTo    = sanitize($_POST['redirect_to'] ?? '');

    if (!$id || !in_array($status, $allowedStatuses)) {
        flashMessage('error','Data tidak valid.');
        redirect(SITE_URL.'/admin/bookings.php');
    }

    $stmt = $pdo->prepare("UPDATE bookings SET status=?,admin_notes=?,estimated_cost=?,actual_cost=?,updated_at=NOW() WHERE id=?");
    $stmt->execute([$status,$adminNotes,$estimatedCost,$actualCost,$id]);
    flashMessage('success','Status booking berhasil diperbarui.');

    $back = $redirectTo ? SITE_URL.'/admin/'.$redirectTo : SITE_URL.'/admin/bookings.php';
    redirect($back);
    break;

  case 'delete':
    $id = (int)($_POST['id'] ?? 0);
    if (!$id) { flashMessage('error','ID tidak valid.'); redirect(SITE_URL.'/admin/bookings.php'); }
    $pdo->prepare("DELETE FROM bookings WHERE id=?")->execute([$id]);
    flashMessage('success','Data booking berhasil dihapus.');
    break;

  default:
    flashMessage('error','Aksi tidak dikenal.');
}

redirect(SITE_URL.'/admin/bookings.php');
