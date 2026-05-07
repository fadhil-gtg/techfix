<?php
$pageTitle = 'Tentang Kami';
require_once 'includes/header.php';
?>

<section class="page-hero">
  <div class="container">
    <div class="page-hero-content" data-aos="fade-up">
      <div class="breadcrumb-custom mb-3">
        <a href="index.php">Beranda</a><span class="mx-2">/</span><span>Tentang Kami</span>
      </div>
      <h1>Tentang <span class="text-gold">TechFix Pro</span></h1>
      <p class="section-subtitle mt-2">Lebih dari sekadar tempat servis — kami adalah mitra teknologi terpercaya Anda sejak 2016.</p>
    </div>
  </div>
</section>

<!-- Story -->
<section class="section section-darker">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-6" data-aos="fade-right">
        <div class="section-label"><span>Cerita Kami</span></div>
        <h2 class="section-title">Berawal dari <span class="accent">Passion</span><br>Teknologi</h2>
        <div class="gold-divider"></div>
        <p style="color:var(--text-secondary);font-size:16px;line-height:1.9;margin-top:20px;">
          TechFix Pro didirikan pada 2016 oleh Ahmad Fauzan, seorang teknisi berpengalaman yang telah berkecimpung di industri servis elektronik sejak 2010. Berawal dari workshop kecil di rumah dengan modal peralatan sederhana, TechFix Pro kini telah berkembang menjadi service center modern dengan fasilitas lengkap dan tim profesional.
        </p>
        <p style="color:var(--text-secondary);font-size:16px;line-height:1.9;">
          Kami percaya bahwa setiap perangkat elektronik yang rusak berhak mendapat penanganan terbaik — bukan sekadar diperbaiki secara kasar, melainkan dipulihkan dengan penuh ketelitian menggunakan standar workshop premium. Itulah filosofi yang kami pegang sejak hari pertama.
        </p>
        <p style="color:var(--text-secondary);font-size:16px;line-height:1.9;">
          Hingga kini, lebih dari 2.500 pelanggan telah mempercayakan perangkat mereka kepada kami — dari pelanggan individu, pelajar, hingga perusahaan menengah. Tingkat keberhasilan 98% menjadi kebanggaan yang terus kami pertahankan.
        </p>
      </div>
      <div class="col-lg-6" data-aos="fade-left">
        <div class="row g-3">
          <?php
          $milestones = [
            ['2016','Pendirian TechFix Pro','Workshop pertama buka di Wonokromo, Surabaya dengan 2 teknisi.'],
            ['2018','Ekspansi Tim','Tim berkembang menjadi 6 teknisi spesialis berbeda bidang.'],
            ['2020','Workshop Premium','Pindah ke lokasi lebih besar dengan fasilitas micro-soldering profesional.'],
            ['2023','2.500+ Pelanggan','Mencapai milestone 2.500 pelanggan puas dengan rating rata-rata 4.9/5.'],
          ];
          foreach ($milestones as $i => [$year,$title,$desc]):
          ?>
          <div class="col-6" data-aos="fade-up" data-aos-delay="<?= $i*80 ?>">
            <div class="service-card" style="padding:24px;">
              <div style="font-family:var(--font-display);font-size:32px;font-weight:900;color:var(--gold);margin-bottom:8px;"><?= $year ?></div>
              <h5 style="font-size:15px;margin-bottom:6px;"><?= $title ?></h5>
              <p style="font-size:13px;color:var(--text-muted);margin:0;"><?= $desc ?></p>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Values -->
<section class="section process-section">
  <div class="container">
    <div class="text-center mb-5" data-aos="fade-up">
      <div class="section-label justify-content-center"><span>Nilai Kami</span></div>
      <h2 class="section-title">Prinsip yang <span class="accent">Kami Pegang</span></h2>
      <div class="gold-divider centered"></div>
    </div>
    <div class="row g-4">
      <?php
      $values = [
        ['fa-gem','Kualitas Tanpa Kompromi','Setiap pekerjaan dikerjakan dengan standar tertinggi. Kami tidak pernah memilih jalan pintas yang mengorbankan kualitas hasil.'],
        ['fa-handshake','Transparansi Total','Tidak ada biaya tersembunyi. Setiap estimasi biaya dijelaskan secara rinci dan Anda berhak mengetahui apa yang dikerjakan.'],
        ['fa-user-check','Kepercayaan Pelanggan','Kepercayaan Anda adalah aset terbesar kami. Itulah mengapa garansi servis kami berikan secara tertulis, bukan sekadar lisan.'],
        ['fa-graduation-cap','Teknisi Terlatih','Tim kami secara rutin mengikuti pelatihan dan sertifikasi terbaru untuk menghadapi teknologi yang terus berkembang.'],
      ];
      foreach ($values as $j => [$icon,$title,$desc]):
      ?>
      <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="<?= $j*80 ?>">
        <div class="service-card text-center" style="padding:36px 24px;">
          <div class="service-card-icon mx-auto mb-4"><i class="fas <?= $icon ?>"></i></div>
          <h4 style="font-size:18px;margin-bottom:12px;"><?= $title ?></h4>
          <p style="font-size:14px;color:var(--text-muted);margin:0;"><?= $desc ?></p>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Team -->
<section class="section section-darker">
  <div class="container">
    <div class="text-center mb-5" data-aos="fade-up">
      <div class="section-label justify-content-center"><span>Tim Kami</span></div>
      <h2 class="section-title">Dibalik <span class="accent">TechFix Pro</span></h2>
      <div class="gold-divider centered"></div>
    </div>
    <div class="row g-4 justify-content-center">
      <?php
      $team = [
        ['AF','Ahmad Fauzan','Founder & Lead Technician','Spesialis laptop & komputer. 14 tahun pengalaman.','fa-laptop'],
        ['DR','Doni Rahmanto','Senior Mobile Technician','Spesialis smartphone & tablet. Micro-soldering expert.','fa-mobile-alt'],
        ['SF','Siti Fadilah','Service Manager','Memastikan setiap servis memenuhi standar kualitas TechFix Pro.','fa-clipboard-check'],
        ['BP','Bagas Pratama','Junior Technician','Spesialis printer & elektronik rumah tangga.','fa-print'],
      ];
      foreach ($team as $t => [$init,$name,$role,$bio,$icon]):
      ?>
      <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="<?= $t*80 ?>">
        <div class="service-card text-center" style="padding:36px 24px;">
          <div style="width:72px;height:72px;background:linear-gradient(135deg,var(--gold),var(--amber));border-radius:50%;display:flex;align-items:center;justify-content:center;font-family:var(--font-display);font-size:26px;font-weight:900;color:#000;margin:0 auto 16px;"><?= $init ?></div>
          <h4 style="font-size:18px;margin-bottom:4px;"><?= $name ?></h4>
          <div style="font-size:12px;color:var(--gold);font-family:var(--font-mono);letter-spacing:1px;margin-bottom:12px;"><?= $role ?></div>
          <p style="font-size:13px;color:var(--text-muted);margin:0;"><?= $bio ?></p>
          <div style="margin-top:16px;"><i class="fas <?= $icon ?> text-gold"></i></div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="section process-section">
  <div class="container">
    <div class="row align-items-center g-4">
      <div class="col-lg-8" data-aos="fade-right">
        <h3 class="section-title" style="font-size:36px;margin-bottom:8px;">Siap Mempercayakan<br>Perangkat Anda kepada <span class="accent">Kami?</span></h3>
        <p style="color:var(--text-muted);">Tim TechFix Pro siap memberikan solusi terbaik untuk semua masalah elektronik Anda.</p>
      </div>
      <div class="col-lg-4 text-lg-end" data-aos="fade-left">
        <a href="booking.php" class="btn-gold me-2"><i class="fas fa-calendar-check me-2"></i>Booking Sekarang</a>
        <a href="contact.php" class="btn-outline-gold mt-2 mt-md-0"><i class="fas fa-envelope me-2"></i>Kontak Kami</a>
      </div>
    </div>
  </div>
</section>

<?php require_once 'includes/footer.php'; ?>
