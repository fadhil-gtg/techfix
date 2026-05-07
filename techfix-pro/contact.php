<?php
$pageTitle = 'Kontak & Lokasi';
require_once 'includes/header.php';
?>

<section class="page-hero">
  <div class="container">
    <div class="page-hero-content" data-aos="fade-up">
      <div class="breadcrumb-custom mb-3">
        <a href="index.php">Beranda</a><span class="mx-2">/</span><span>Kontak</span>
      </div>
      <h1>Hubungi <span class="text-gold">Kami</span></h1>
      <p class="section-subtitle mt-2">Punya pertanyaan, butuh konsultasi, atau ingin booking? Kami siap membantu Anda.</p>
    </div>
  </div>
</section>

<section class="section section-darker">
  <div class="container">

    <!-- Contact Cards -->
    <div class="row g-4 mb-5">
      <?php
      $contacts = [
        ['fa-map-marker-alt','Lokasi Workshop','Jl. Raya Darmo No. 88, Wonokromo, Surabaya 60241','Senin–Sabtu 08.00–17.00','https://maps.google.com'],
        ['fa-phone-alt','Telepon Langsung',getSetting('site_phone'),'+62 821-XXXX-XXXX (Service Advisor)','tel:'.getSetting('site_phone')],
        ['fab fa-whatsapp','Chat WhatsApp','Chat langsung dengan teknisi kami','Respons rata-rata &lt; 15 menit','https://wa.me/'.getSetting('site_whatsapp')],
        ['fa-envelope','Email',''.getSetting('site_email'),'Balasan dalam 1×24 jam kerja','mailto:'.getSetting('site_email')],
      ];
      foreach ($contacts as $i => [$icon,$title,$main,$sub,$link]):
      ?>
      <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="<?= $i*80 ?>">
        <a href="<?= $link ?>" target="_blank" class="contact-card d-block text-decoration-none">
          <div class="contact-icon-wrap"><i class="<?= strpos($icon,'fab')===0?$icon:'fas '.$icon ?>"></i></div>
          <h4><?= $title ?></h4>
          <p class="mb-1" style="font-weight:600;color:var(--text-primary);font-size:15px;"><?= $main ?></p>
          <p style="font-size:13px;"><?= $sub ?></p>
          <div style="margin-top:12px;font-size:12px;color:var(--gold);font-family:var(--font-mono);">
            Hubungi &rarr;
          </div>
        </a>
      </div>
      <?php endforeach; ?>
    </div>

    <div class="row g-5">

      <!-- Contact Form -->
      <div class="col-lg-6" data-aos="fade-right">
        <div class="booking-form-wrap">
          <div class="section-label mb-3"><span>Kirim Pesan</span></div>
          <h3 style="font-size:24px;margin-bottom:4px;">Ada yang Bisa <span class="text-gold">Kami Bantu?</span></h3>
          <p style="font-size:14px;color:var(--text-muted);margin-bottom:24px;">Isi form di bawah dan kami akan menghubungi Anda sesegera mungkin.</p>

          <form id="contactForm" class="tfp-form">
            <div class="row g-3">
              <div class="col-md-6 form-group">
                <label>Nama Lengkap <span class="required">*</span></label>
                <input type="text" name="name" class="form-control" placeholder="Nama Anda" required>
              </div>
              <div class="col-md-6 form-group">
                <label>Nomor HP <span class="required">*</span></label>
                <input type="tel" name="phone" class="form-control" placeholder="08XXXXXXXXX" required>
              </div>
              <div class="col-12 form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-control" placeholder="email@domain.com">
              </div>
              <div class="col-12 form-group">
                <label>Subjek <span class="required">*</span></label>
                <select name="subject" class="form-select" required>
                  <option value="">-- Pilih Topik --</option>
                  <option value="Konsultasi Servis">Konsultasi Servis</option>
                  <option value="Cek Status Booking">Cek Status Booking</option>
                  <option value="Komplain / Garansi">Komplain / Garansi</option>
                  <option value="Pertanyaan Harga">Pertanyaan Harga</option>
                  <option value="Kerja Sama">Kerja Sama / Partnership</option>
                  <option value="Lainnya">Lainnya</option>
                </select>
              </div>
              <div class="col-12 form-group">
                <label>Pesan <span class="required">*</span></label>
                <textarea name="message" class="form-control" rows="5" placeholder="Ceritakan pertanyaan atau kebutuhan Anda secara detail..." required></textarea>
              </div>
            </div>
            <button type="submit" class="btn-gold mt-2 w-100 justify-content-center">
              <i class="fas fa-paper-plane me-2"></i>Kirim Pesan
            </button>
          </form>
        </div>
      </div>

      <!-- Map + Hours -->
      <div class="col-lg-6" data-aos="fade-left">

        <!-- Map Embed -->
        <div style="border-radius:var(--radius-lg);overflow:hidden;border:1px solid var(--border);margin-bottom:24px;">
          <iframe
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3957.5770!2d112.7280!3d-7.2930!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2sJl.+Raya+Darmo%2C+Surabaya!5e0!3m2!1sid!2sid!4v1699000000000!5m2!1sid!2sid"
            width="100%" height="280" style="border:0;display:block;filter:invert(90%) hue-rotate(180deg);"
            allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
          </iframe>
        </div>

        <!-- Hours Table -->
        <div class="service-card mb-4">
          <h5 style="margin-bottom:16px;font-size:14px;text-transform:uppercase;letter-spacing:1px;color:var(--text-muted);font-family:var(--font-mono);">
            <i class="fas fa-clock text-gold me-2"></i>Jam Operasional
          </h5>
          <?php
          $hours = [
            ['Senin – Jumat','08.00 – 17.00 WIB','var(--success)'],
            ['Sabtu','08.00 – 15.00 WIB','var(--gold)'],
            ['Minggu','09.00 – 14.00 WIB (terbatas)','var(--amber)'],
          ];
          foreach ($hours as [$day,$time,$color]):
          ?>
          <div style="display:flex;justify-content:space-between;align-items:center;padding:10px 0;border-bottom:1px solid var(--border);">
            <span style="font-size:14px;color:var(--text-secondary);"><?= $day ?></span>
            <span style="font-family:var(--font-mono);font-size:13px;color:<?= $color ?>;"><?= $time ?></span>
          </div>
          <?php endforeach; ?>
          <div style="margin-top:12px;font-size:13px;color:var(--text-muted);">
            <i class="fas fa-info-circle text-gold me-1"></i>
            Konsultasi via WhatsApp tersedia 24/7
          </div>
        </div>

        <!-- Social Media -->
        <div class="service-card">
          <h5 style="margin-bottom:16px;font-size:14px;text-transform:uppercase;letter-spacing:1px;color:var(--text-muted);font-family:var(--font-mono);">
            <i class="fas fa-share-alt text-gold me-2"></i>Media Sosial
          </h5>
          <div class="d-flex flex-column gap-2">
            <a href="https://instagram.com/<?= getSetting('site_instagram') ?>" target="_blank"
               style="display:flex;align-items:center;gap:12px;padding:12px 16px;background:var(--bg-surface);border:1px solid var(--border);border-radius:var(--radius-sm);color:var(--text-secondary);transition:var(--transition);"
               onmouseover="this.style.borderColor='var(--border-gold)';this.style.color='var(--gold)'"
               onmouseout="this.style.borderColor='var(--border)';this.style.color='var(--text-secondary)'">
              <i class="fab fa-instagram" style="width:20px;color:#E1306C;"></i>
              <span>@<?= getSetting('site_instagram') ?></span>
              <i class="fas fa-external-link-alt ms-auto" style="font-size:11px;"></i>
            </a>
            <a href="https://facebook.com/<?= getSetting('site_facebook') ?>" target="_blank"
               style="display:flex;align-items:center;gap:12px;padding:12px 16px;background:var(--bg-surface);border:1px solid var(--border);border-radius:var(--radius-sm);color:var(--text-secondary);transition:var(--transition);"
               onmouseover="this.style.borderColor='var(--border-gold)';this.style.color='var(--gold)'"
               onmouseout="this.style.borderColor='var(--border)';this.style.color='var(--text-secondary)'">
              <i class="fab fa-facebook-f" style="width:20px;color:#1877F2;"></i>
              <span>TechFix Pro</span>
              <i class="fas fa-external-link-alt ms-auto" style="font-size:11px;"></i>
            </a>
          </div>
        </div>

      </div>
    </div>
  </div>
</section>

<?php require_once 'includes/footer.php'; ?>
