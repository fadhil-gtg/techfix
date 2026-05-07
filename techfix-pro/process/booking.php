<?php
// process/booking.php
require_once '../config/database.php';
if (session_status() === PHP_SESSION_NONE) session_start();

// Only accept POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(SITE_URL . '/booking.php');
}

$errors = [];

// Sanitize inputs
$data = [
    'service_id'     => (int)($_POST['service_id'] ?? 0),
    'customer_name'  => sanitize($_POST['customer_name'] ?? ''),
    'customer_phone' => sanitize($_POST['customer_phone'] ?? ''),
    'customer_email' => sanitize($_POST['customer_email'] ?? ''),
    'device_type'    => sanitize($_POST['device_type'] ?? ''),
    'device_brand'   => sanitize($_POST['device_brand'] ?? ''),
    'device_model'   => sanitize($_POST['device_model'] ?? ''),
    'problem_desc'   => sanitize($_POST['problem_desc'] ?? ''),
    'preferred_date' => sanitize($_POST['preferred_date'] ?? ''),
    'preferred_time' => sanitize($_POST['preferred_time'] ?? ''),
    'pickup_method'  => sanitize($_POST['pickup_method'] ?? 'datang_langsung'),
    'address'        => sanitize($_POST['address'] ?? ''),
];

// --- Validation ---
if (!$data['service_id']) $errors[] = 'Pilih jenis layanan.';
if (empty($data['customer_name'])) $errors[] = 'Nama lengkap wajib diisi.';
if (!preg_match('/^[\d\s\+\-]{9,16}$/', $data['customer_phone'])) $errors[] = 'Nomor HP tidak valid.';
if (!filter_var($data['customer_email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Email tidak valid.';
if (empty($data['device_type'])) $errors[] = 'Pilih jenis perangkat.';
if (empty($data['device_brand'])) $errors[] = 'Merk perangkat wajib diisi.';
if (empty($data['device_model'])) $errors[] = 'Model perangkat wajib diisi.';
if (strlen($data['problem_desc']) < 10) $errors[] = 'Deskripsi kerusakan minimal 10 karakter.';
if (empty($data['preferred_date'])) {
    $errors[] = 'Tanggal servis wajib diisi.';
} else {
    $today   = new DateTime('today');
    $chosen  = new DateTime($data['preferred_date']);
    if ($chosen <= $today) $errors[] = 'Tanggal servis harus minimal besok.';
}
if (empty($data['preferred_time'])) $errors[] = 'Pilih preferensi waktu.';
if ($data['pickup_method'] === 'jemput_antar' && empty($data['address'])) {
    $errors[] = 'Alamat wajib diisi untuk layanan antar-jemput.';
}

// Validate service exists
if (!$errors && $data['service_id']) {
    $pdo  = getDB();
    $stmt = $pdo->prepare("SELECT id FROM services WHERE id=? AND is_active=1");
    $stmt->execute([$data['service_id']]);
    if (!$stmt->fetch()) $errors[] = 'Layanan tidak ditemukan.';
}

if (!empty($errors)) {
    flashMessage('error', implode(' ', $errors));
    redirect(SITE_URL . '/booking.php');
}

// --- Insert to DB ---
$pdo          = getDB();
$bookingCode  = generateBookingCode();
$allowedTimes = ['08:00-10:00','10:00-12:00','13:00-15:00','15:00-17:00'];
$allowedMethods = ['datang_langsung','jemput_antar'];
$time   = in_array($data['preferred_time'], $allowedTimes) ? $data['preferred_time'] : '08:00-10:00';
$method = in_array($data['pickup_method'], $allowedMethods) ? $data['pickup_method'] : 'datang_langsung';

try {
    $stmt = $pdo->prepare("
        INSERT INTO bookings
          (booking_code, service_id, customer_name, customer_phone, customer_email,
           device_type, device_brand, device_model, problem_desc,
           preferred_date, preferred_time, pickup_method, address, status)
        VALUES
          (?, ?, ?, ?, ?,
           ?, ?, ?, ?,
           ?, ?, ?, ?, 'pending')
    ");
    $stmt->execute([
        $bookingCode,
        $data['service_id'],
        $data['customer_name'],
        $data['customer_phone'],
        $data['customer_email'],
        $data['device_type'],
        $data['device_brand'],
        $data['device_model'],
        $data['problem_desc'],
        $data['preferred_date'],
        $time,
        $method,
        $data['address'],
    ]);

    $_SESSION['booking_success'] = [
        'code'  => $bookingCode,
        'name'  => $data['customer_name'],
        'date'  => $data['preferred_date'],
        'time'  => $time,
        'phone' => $data['customer_phone'],
    ];
    redirect(SITE_URL . '/booking-success.php');

} catch (PDOException $e) {
    flashMessage('error', 'Terjadi kesalahan sistem. Silakan coba lagi atau hubungi kami via WhatsApp.');
    redirect(SITE_URL . '/booking.php');
}
