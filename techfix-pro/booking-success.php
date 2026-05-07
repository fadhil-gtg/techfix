<?php
$pageTitle = 'Booking Berhasil';
require_once 'includes/header.php';

if (!isset($_SESSION['booking_success'])) {
    redirect(SITE_URL . '/booking.php');
}
$info = $_SESSION['booking_success'];
unset($_SESSION['booking_success']);
$waMsg = urlencode("Halo TechFix Pro 👋\n\nSaya baru saja melakukan booking servis.\nKode Booking: *{$info['code']}*\nNama: {$info['name']}\nTanggal: {$info['date']} | {$info['time']}\n\nMohon konfirmasinya. Terima kasih! 🙏");
?>

<section class="section section-darker" style="min-height:70vh;display:flex;align-items:center;">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-6 col-md-8" data-aos="zoom-in">
        <div class="booking-success">
          <div class="success-icon"><i class="fas fa-check"></i></div>
          <h2 class="section-title" style="font-size:32px;margin-bottom:8px;">Booking <span class="accent">Berhasil!</span></h2>
          <p style="color:var(--text-muted);font-size:15px;margin-bottom:24px;">
            Terima kasih, <strong><?= htmlspecialchars($info['name']) ?></strong>! Booking Anda telah kami terima.
            Tim kami akan menghubungi Anda dalam <strong style="color:var(--gold);">30 menit</strong> untuk konfirmasi jadwal.
          </p>
          <div style="font-family:var(--font-mono);font-size:12px;color:var(--text-muted);margin-bottom:8px;text-transform:uppercase;letter-spacing:2px;">Kode Booking Anda</div>
          <div class="booking-code-display"><?= htmlspecialchars($info['code']) ?></div>
          <p style="font-size:13px;color:var(--text-muted);margin:16px 0 28px;">
            <i class="fas fa-info-circle text-gold me-1"></i>
            Simpan kode ini untuk cek status servis Anda.<br>
            Konfirmasi juga akan dikirim ke <strong><?= htmlspecialchars($info['phone']) ?></strong>
          </p>
          <div class="d-flex gap-3 justify-content-center flex-wrap">
            <a href="https://wa.me/<?= getSetting('site_whatsapp') ?>?text=<?= $waMsg ?>" target="_blank" class="btn-gold">
              <i class="fab fa-whatsapp me-2"></i>Konfirmasi via WhatsApp
            </a>
            <a href="index.php" class="btn-dark-outline">
              <i class="fas fa-home me-2"></i>Kembali ke Beranda
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<?php require_once 'includes/footer.php'; ?>
