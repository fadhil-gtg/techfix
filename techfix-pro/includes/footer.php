<?php
// includes/footer.php
$siteName  = getSetting('site_name', 'TechFix Pro');
$siteWA    = getSetting('site_whatsapp', '6281234567890');
$sitePhone = getSetting('site_phone', '+62 812-3456-7890');
$siteEmail = getSetting('site_email', 'hello@techfixpro.id');
$siteAddr  = getSetting('site_address', 'Jl. Raya Darmo No. 88, Surabaya');
$siteHours = getSetting('site_hours', 'Senin–Sabtu: 08.00–17.00');
$siteIG    = getSetting('site_instagram', 'techfixpro.id');
$siteFB    = getSetting('site_facebook', 'techfixpro');
?>
</main><!-- end #mainContent -->

<!-- Footer -->
<footer class="tfp-footer">
  <div class="footer-top">
    <div class="container">
      <div class="row g-5">

        <!-- Brand Column -->
        <div class="col-lg-4 col-md-6">
          <div class="footer-brand">
            <div class="footer-logo">
              <div class="brand-icon"><i class="fas fa-bolt"></i></div>
              <div class="brand-text">
                <span class="brand-name"><?= $siteName ?></span>
                <span class="brand-sub">Service Center Premium</span>
              </div>
            </div>
            <p class="footer-desc">
              Solusi servis elektronik profesional dengan standar kualitas premium. Teknisi berpengalaman, komponen original, dan garansi nyata.
            </p>
            <div class="footer-social">
              <a href="https://wa.me/<?= $siteWA ?>" target="_blank" title="WhatsApp"><i class="fab fa-whatsapp"></i></a>
              <a href="https://instagram.com/<?= $siteIG ?>" target="_blank" title="Instagram"><i class="fab fa-instagram"></i></a>
              <a href="https://facebook.com/<?= $siteFB ?>" target="_blank" title="Facebook"><i class="fab fa-facebook-f"></i></a>
              <a href="https://tiktok.com/@<?= $siteIG ?>" target="_blank" title="TikTok"><i class="fab fa-tiktok"></i></a>
            </div>
          </div>
        </div>

        <!-- Quick Links -->
        <div class="col-lg-2 col-md-6 col-6">
          <h5 class="footer-heading">Navigasi</h5>
          <ul class="footer-links">
            <li><a href="<?= $baseUrl ?>/index.php"><i class="fas fa-chevron-right"></i>Beranda</a></li>
            <li><a href="<?= $baseUrl ?>/about.php"><i class="fas fa-chevron-right"></i>Tentang Kami</a></li>
            <li><a href="<?= $baseUrl ?>/services.php"><i class="fas fa-chevron-right"></i>Layanan</a></li>
            <li><a href="<?= $baseUrl ?>/gallery.php"><i class="fas fa-chevron-right"></i>Galeri</a></li>
            <li><a href="<?= $baseUrl ?>/testimonials.php"><i class="fas fa-chevron-right"></i>Testimoni</a></li>
            <li><a href="<?= $baseUrl ?>/contact.php"><i class="fas fa-chevron-right"></i>Kontak</a></li>
          </ul>
        </div>

        <!-- Services -->
        <div class="col-lg-3 col-md-6 col-6">
          <h5 class="footer-heading">Layanan</h5>
          <ul class="footer-links">
            <li><a href="<?= $baseUrl ?>/service-detail.php?slug=servis-laptop"><i class="fas fa-chevron-right"></i>Servis Laptop</a></li>
            <li><a href="<?= $baseUrl ?>/service-detail.php?slug=servis-smartphone"><i class="fas fa-chevron-right"></i>Servis Smartphone</a></li>
            <li><a href="<?= $baseUrl ?>/service-detail.php?slug=servis-printer"><i class="fas fa-chevron-right"></i>Servis Printer</a></li>
            <li><a href="<?= $baseUrl ?>/service-detail.php?slug=servis-komputer"><i class="fas fa-chevron-right"></i>Servis Komputer</a></li>
            <li><a href="<?= $baseUrl ?>/service-detail.php?slug=servis-tv-monitor"><i class="fas fa-chevron-right"></i>Servis TV & Monitor</a></li>
            <li><a href="<?= $baseUrl ?>/booking.php"><i class="fas fa-calendar-check"></i>Booking Servis</a></li>
          </ul>
        </div>

        <!-- Contact -->
        <div class="col-lg-3 col-md-6">
          <h5 class="footer-heading">Hubungi Kami</h5>
          <ul class="footer-contact">
            <li>
              <i class="fas fa-map-marker-alt"></i>
              <span><?= $siteAddr ?></span>
            </li>
            <li>
              <i class="fas fa-phone-alt"></i>
              <a href="tel:<?= $sitePhone ?>"><?= $sitePhone ?></a>
            </li>
            <li>
              <i class="fab fa-whatsapp"></i>
              <a href="https://wa.me/<?= $siteWA ?>" target="_blank">Chat WhatsApp</a>
            </li>
            <li>
              <i class="fas fa-envelope"></i>
              <a href="mailto:<?= $siteEmail ?>"><?= $siteEmail ?></a>
            </li>
            <li>
              <i class="fas fa-clock"></i>
              <span><?= $siteHours ?></span>
            </li>
          </ul>
        </div>

      </div>
    </div>
  </div>

  <div class="footer-bottom">
    <div class="container">
      <div class="footer-bottom-inner">
        <p>&copy; <?= date('Y') ?> <strong><?= $siteName ?></strong>. Semua hak dilindungi.</p>
        <p>Dibuat dengan <i class="fas fa-heart text-gold"></i> untuk pelanggan terbaik kami.</p>
      </div>
    </div>
  </div>
</footer>

<!-- WhatsApp Float Button -->
<a href="https://wa.me/<?= $siteWA ?>?text=Halo%20TechFix%20Pro,%20saya%20ingin%20konsultasi%20servis%20elektronik." target="_blank" class="wa-float" title="Chat WhatsApp">
  <i class="fab fa-whatsapp"></i>
  <span class="wa-tooltip">Chat Sekarang</span>
</a>

<!-- Back to Top -->
<button class="btn-back-top" id="backTop" title="Kembali ke Atas">
  <i class="fas fa-chevron-up"></i>
</button>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
<script src="<?= $baseUrl ?>/assets/js/main.js"></script>
</body>
</html>
