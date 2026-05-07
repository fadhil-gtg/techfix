<?php
$pageTitle = 'Booking Servis';
require_once 'includes/header.php';

$pdo = getDB();
$services = $pdo->query("SELECT id, name, icon FROM services WHERE is_active=1 ORDER BY sort_order")->fetchAll();

$selectedServiceId = (int)($_GET['service_id'] ?? 0);
?>

<section class="page-hero">
  <div class="container">
    <div class="page-hero-content" data-aos="fade-up">
      <div class="breadcrumb-custom mb-3">
        <a href="index.php">Beranda</a><span class="mx-2">/</span><span>Booking Servis</span>
      </div>
      <h1>Booking <span class="text-gold">Servis Elektronik</span></h1>
      <p class="section-subtitle mt-2">Isi form di bawah untuk menjadwalkan servis perangkat Anda. Konfirmasi akan dikirim via WhatsApp dalam 30 menit.</p>
    </div>
  </div>
</section>

<section class="section section-darker">
  <div class="container">
    <div class="row g-5 justify-content-center">

      <!-- Form -->
      <div class="col-lg-8" data-aos="fade-right">
        <div class="booking-form-wrap">
          <form id="bookingForm" method="POST" action="process/booking.php" class="tfp-form">
            <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?? bin2hex(random_bytes(32)) ?>">

            <!-- Step 1: Personal Info -->
            <div class="form-step-header">
              <div class="form-step-icon"><i class="fas fa-user-circle"></i></div>
              <div>
                <div class="form-step-title">Data Pelanggan</div>
                <div class="form-step-subtitle">Informasi identitas dan kontak Anda</div>
              </div>
              <div class="ms-auto" style="font-family:var(--font-mono);font-size:12px;color:var(--text-muted);">01/03</div>
            </div>

            <div class="row g-3 mb-4">
              <div class="col-md-6 form-group">
                <label>Nama Lengkap <span class="required">*</span></label>
                <input type="text" id="customer_name" name="customer_name" class="form-control"
                       placeholder="Contoh: Budi Santoso" required maxlength="150"
                       value="<?= htmlspecialchars($_POST['customer_name'] ?? '') ?>">
                <div class="invalid-feedback">Nama lengkap wajib diisi.</div>
              </div>
              <div class="col-md-6 form-group">
                <label>Nomor HP / WhatsApp <span class="required">*</span></label>
                <input type="tel" id="customer_phone" name="customer_phone" class="form-control"
                       placeholder="Contoh: 08123456789" required maxlength="20"
                       value="<?= htmlspecialchars($_POST['customer_phone'] ?? '') ?>">
                <div class="invalid-feedback">Nomor HP tidak valid.</div>
              </div>
              <div class="col-12 form-group">
                <label>Alamat Email <span class="required">*</span></label>
                <input type="email" id="customer_email" name="customer_email" class="form-control"
                       placeholder="Contoh: email@kamu.com" required maxlength="150"
                       value="<?= htmlspecialchars($_POST['customer_email'] ?? '') ?>">
                <div class="invalid-feedback">Alamat email tidak valid.</div>
              </div>
            </div>

            <!-- Step 2: Device Info -->
            <div class="form-step-header">
              <div class="form-step-icon"><i class="fas fa-laptop-medical"></i></div>
              <div>
                <div class="form-step-title">Data Perangkat</div>
                <div class="form-step-subtitle">Detail perangkat yang ingin diservis</div>
              </div>
              <div class="ms-auto" style="font-family:var(--font-mono);font-size:12px;color:var(--text-muted);">02/03</div>
            </div>

            <div class="row g-3 mb-4">
              <div class="col-md-6 form-group">
                <label>Jenis Layanan <span class="required">*</span></label>
                <select id="service_id" name="service_id" class="form-select" required>
                  <option value="">-- Pilih Layanan --</option>
                  <?php foreach ($services as $svc): ?>
                  <option value="<?= $svc['id'] ?>" <?= $selectedServiceId === (int)$svc['id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($svc['name']) ?>
                  </option>
                  <?php endforeach; ?>
                </select>
                <div class="invalid-feedback">Pilih jenis layanan.</div>
              </div>
              <div class="col-md-6 form-group">
                <label>Jenis Perangkat <span class="required">*</span></label>
                <select id="device_type" name="device_type" class="form-select" required>
                  <option value="">-- Pilih Jenis --</option>
                  <option value="Laptop">Laptop / Notebook</option>
                  <option value="Smartphone">Smartphone / HP</option>
                  <option value="Tablet">Tablet / iPad</option>
                  <option value="PC Desktop">PC Desktop</option>
                  <option value="Printer">Printer / Scanner</option>
                  <option value="TV">TV / Monitor</option>
                  <option value="AC">AC</option>
                  <option value="Kulkas">Kulkas</option>
                  <option value="Mesin Cuci">Mesin Cuci</option>
                  <option value="Lainnya">Lainnya</option>
                </select>
                <div class="invalid-feedback">Pilih jenis perangkat.</div>
              </div>
              <div class="col-md-6 form-group">
                <label>Merk / Brand <span class="required">*</span></label>
                <input type="text" name="device_brand" class="form-control"
                       placeholder="Contoh: ASUS, Samsung, Apple" required maxlength="100"
                       value="<?= htmlspecialchars($_POST['device_brand'] ?? '') ?>">
                <div class="invalid-feedback">Merk perangkat wajib diisi.</div>
              </div>
              <div class="col-md-6 form-group">
                <label>Model / Tipe <span class="required">*</span></label>
                <input type="text" name="device_model" class="form-control"
                       placeholder="Contoh: VivoBook 15, Galaxy S21" required maxlength="150"
                       value="<?= htmlspecialchars($_POST['device_model'] ?? '') ?>">
                <div class="invalid-feedback">Model perangkat wajib diisi.</div>
              </div>
              <div class="col-12 form-group">
                <label>Deskripsi Kerusakan <span class="required">*</span></label>
                <textarea name="problem_desc" id="problem_desc" class="form-control" required rows="4"
                          placeholder="Jelaskan gejala kerusakan secara detail: kapan mulai, bunyi aneh, indikator tertentu, dll."><?= htmlspecialchars($_POST['problem_desc'] ?? '') ?></textarea>
                <div class="invalid-feedback">Deskripsi kerusakan wajib diisi.</div>
                <div style="font-size:12px;color:var(--text-muted);margin-top:6px;">
                  <i class="fas fa-lightbulb text-gold me-1"></i>Semakin detail, semakin cepat kami mendiagnosa.
                </div>
              </div>
            </div>

            <!-- Step 3: Schedule -->
            <div class="form-step-header">
              <div class="form-step-icon"><i class="fas fa-calendar-alt"></i></div>
              <div>
                <div class="form-step-title">Jadwal & Pengiriman</div>
                <div class="form-step-subtitle">Pilih waktu dan metode pengiriman perangkat</div>
              </div>
              <div class="ms-auto" style="font-family:var(--font-mono);font-size:12px;color:var(--text-muted);">03/03</div>
            </div>

            <div class="row g-3 mb-4">
              <div class="col-md-6 form-group">
                <label>Tanggal Servis <span class="required">*</span></label>
                <input type="date" id="preferred_date" name="preferred_date" class="form-control" required
                       value="<?= htmlspecialchars($_POST['preferred_date'] ?? '') ?>">
                <div class="invalid-feedback">Pilih tanggal servis (minimal besok).</div>
              </div>
              <div class="col-md-6 form-group">
                <label>Preferensi Waktu <span class="required">*</span></label>
                <select name="preferred_time" class="form-select" required>
                  <option value="">-- Pilih Waktu --</option>
                  <option value="08:00-10:00">08.00 – 10.00 WIB</option>
                  <option value="10:00-12:00">10.00 – 12.00 WIB</option>
                  <option value="13:00-15:00">13.00 – 15.00 WIB</option>
                  <option value="15:00-17:00">15.00 – 17.00 WIB</option>
                </select>
                <div class="invalid-feedback">Pilih preferensi waktu.</div>
              </div>
              <div class="col-12 form-group">
                <label>Metode Pengiriman <span class="required">*</span></label>
                <select id="pickup_method" name="pickup_method" class="form-select" required>
                  <option value="datang_langsung">🏪 Datang Langsung ke Workshop</option>
                  <option value="jemput_antar">🚚 Jemput & Antar (area Surabaya)</option>
                </select>
              </div>
              <div class="col-12 form-group" id="addressGroup" style="display:none;">
                <label>Alamat Lengkap <span class="required">*</span></label>
                <textarea name="address" class="form-control" rows="3"
                          placeholder="Tulis alamat lengkap termasuk nama jalan, nomor, RT/RW, kelurahan, kecamatan."><?= htmlspecialchars($_POST['address'] ?? '') ?></textarea>
                <div class="invalid-feedback">Alamat wajib diisi untuk layanan antar-jemput.</div>
              </div>
            </div>

            <div class="info-box mb-4">
              <i class="fas fa-shield-alt text-gold me-2"></i>
              <strong>Jaminan Kami:</strong> Diagnostik gratis, estimasi biaya transparan sebelum perbaikan dimulai, dan garansi servis 30 hari pada setiap pekerjaan.
            </div>

            <button type="submit" class="btn-gold w-100 justify-content-center" style="font-size:15px;padding:16px;">
              <i class="fas fa-calendar-check me-2"></i> Konfirmasi Booking Sekarang
            </button>
          </form>
        </div>
      </div>

      <!-- Sidebar Info -->
      <div class="col-lg-4" data-aos="fade-left">
        <div style="position:sticky;top:80px;">
          <div class="service-card mb-4">
            <div class="service-card-icon"><i class="fas fa-headset"></i></div>
            <h4>Butuh Bantuan?</h4>
            <p style="font-size:14px;color:var(--text-muted);">Tim kami siap membantu Anda memilih layanan yang tepat sebelum booking.</p>
            <a href="https://wa.me/<?= getSetting('site_whatsapp') ?>" target="_blank" class="btn-outline-gold w-100 justify-content-center mb-2">
              <i class="fab fa-whatsapp me-2"></i>Chat WhatsApp
            </a>
            <a href="tel:<?= getSetting('site_phone') ?>" class="btn-dark-outline w-100 justify-content-center">
              <i class="fas fa-phone me-2"></i>Telepon Langsung
            </a>
          </div>
          <div class="service-card mb-4">
            <h5 style="font-size:14px;margin-bottom:16px;color:var(--text-muted);text-transform:uppercase;letter-spacing:1px;font-family:var(--font-mono);">Jam Operasional</h5>
            <?php
            $hours = [['Senin – Jumat','08.00 – 17.00'],['Sabtu','08.00 – 15.00'],['Minggu','09.00 – 14.00 (terbatas)']];
            foreach ($hours as [$day,$time]):
            ?>
            <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid var(--border);font-size:14px;">
              <span style="color:var(--text-secondary);"><?= $day ?></span>
              <span style="color:var(--gold);font-family:var(--font-mono);"><?= $time ?></span>
            </div>
            <?php endforeach; ?>
          </div>
          <div class="service-card">
            <h5 style="font-size:14px;margin-bottom:16px;color:var(--text-muted);text-transform:uppercase;letter-spacing:1px;font-family:var(--font-mono);">Cek Status Booking</h5>
            <p style="font-size:13px;color:var(--text-muted);">Sudah punya kode booking? Tanyakan status servis Anda via WhatsApp dengan menyebutkan kode booking Anda.</p>
            <a href="https://wa.me/<?= getSetting('site_whatsapp') ?>?text=Halo,%20saya%20ingin%20cek%20status%20booking%20saya." target="_blank" class="btn-outline-gold w-100 justify-content-center mt-2">
              <i class="fas fa-search me-2"></i>Cek Status Booking
            </a>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<?php require_once 'includes/footer.php'; ?>
