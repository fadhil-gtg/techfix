/* ============================================================
   TechFix Pro — Main JavaScript
   ============================================================ */

document.addEventListener('DOMContentLoaded', function () {

  // ── Loading Screen ──────────────────────────────────────
  const loader = document.getElementById('loadingScreen');
  if (loader) {
    setTimeout(() => loader.classList.add('hidden'), 1400);
    setTimeout(() => loader.remove(), 2000);
  }

  // ── Init AOS ────────────────────────────────────────────
  if (typeof AOS !== 'undefined') {
    AOS.init({
      duration: 700,
      easing: 'ease-out-cubic',
      once: true,
      offset: 60,
    });
  }

  // ── Navbar Scroll Effect ────────────────────────────────
  const nav = document.getElementById('mainNav');
  if (nav) {
    const handleScroll = () => {
      nav.classList.toggle('scrolled', window.scrollY > 60);
    };
    window.addEventListener('scroll', handleScroll, { passive: true });
  }

  // ── Back to Top ─────────────────────────────────────────
  const backTopBtn = document.getElementById('backTop');
  if (backTopBtn) {
    window.addEventListener('scroll', () => {
      backTopBtn.classList.toggle('visible', window.scrollY > 400);
    }, { passive: true });
    backTopBtn.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
  }

  // ── Flash Message Auto-hide ─────────────────────────────
  const flash = document.getElementById('flashMsg');
  if (flash) {
    setTimeout(() => flash.style.opacity = '0', 4000);
    setTimeout(() => flash.remove(), 4500);
  }

  // ── Counter Animation ───────────────────────────────────
  function animateCounter(el) {
    const target = parseInt(el.getAttribute('data-target') || el.textContent, 10);
    const duration = 2000;
    const step = target / (duration / 16);
    let current = 0;
    const update = () => {
      current = Math.min(current + step, target);
      el.textContent = Math.floor(current).toLocaleString('id-ID');
      if (current < target) requestAnimationFrame(update);
    };
    requestAnimationFrame(update);
  }

  const counters = document.querySelectorAll('.count-anim');
  if (counters.length) {
    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting && !entry.target.dataset.animated) {
          entry.target.dataset.animated = '1';
          animateCounter(entry.target);
        }
      });
    }, { threshold: 0.5 });
    counters.forEach(el => observer.observe(el));
  }

  // ── Booking Form Validation ─────────────────────────────
  const bookingForm = document.getElementById('bookingForm');
  if (bookingForm) {
    const pickupSelect = document.getElementById('pickup_method');
    const addressGroup = document.getElementById('addressGroup');

    if (pickupSelect && addressGroup) {
      const toggleAddress = () => {
        const show = pickupSelect.value === 'jemput_antar';
        addressGroup.style.display = show ? 'block' : 'none';
        const addrInput = addressGroup.querySelector('textarea, input');
        if (addrInput) addrInput.required = show;
      };
      pickupSelect.addEventListener('change', toggleAddress);
      toggleAddress();
    }

    bookingForm.addEventListener('submit', function (e) {
      let valid = true;
      const required = bookingForm.querySelectorAll('[required]');

      required.forEach(field => {
        field.classList.remove('is-invalid');
        if (!field.value.trim()) {
          field.classList.add('is-invalid');
          valid = false;
        }
      });

      // Phone validation
      const phone = document.getElementById('customer_phone');
      if (phone && phone.value) {
        if (!/^[\d\s\+\-]{9,16}$/.test(phone.value.trim())) {
          phone.classList.add('is-invalid');
          valid = false;
        }
      }

      // Email validation
      const email = document.getElementById('customer_email');
      if (email && email.value) {
        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value.trim())) {
          email.classList.add('is-invalid');
          valid = false;
        }
      }

      // Date: must be future
      const dateField = document.getElementById('preferred_date');
      if (dateField && dateField.value) {
        const today = new Date(); today.setHours(0,0,0,0);
        const chosen = new Date(dateField.value);
        if (chosen <= today) {
          dateField.classList.add('is-invalid');
          showFormError(dateField, 'Tanggal harus minimal besok.');
          valid = false;
        }
      }

      if (!valid) {
        e.preventDefault();
        const firstInvalid = bookingForm.querySelector('.is-invalid');
        if (firstInvalid) firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
      } else {
        const btn = bookingForm.querySelector('[type="submit"]');
        if (btn) {
          btn.disabled = true;
          btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Memproses...';
        }
      }
    });

    bookingForm.querySelectorAll('.form-control, .form-select').forEach(field => {
      field.addEventListener('input', () => field.classList.remove('is-invalid'));
    });
  }

  function showFormError(field, msg) {
    let fb = field.nextElementSibling;
    if (!fb || !fb.classList.contains('invalid-feedback')) {
      fb = document.createElement('div');
      fb.className = 'invalid-feedback';
      field.parentNode.insertBefore(fb, field.nextSibling);
    }
    fb.textContent = msg;
  }

  // ── Contact Form ────────────────────────────────────────
  const contactForm = document.getElementById('contactForm');
  if (contactForm) {
    contactForm.addEventListener('submit', function(e) {
      e.preventDefault();
      const btn = contactForm.querySelector('[type="submit"]');
      btn.disabled = true;
      btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Mengirim...';

      setTimeout(() => {
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-paper-plane me-2"></i>Kirim Pesan';
        showToast('success', 'Pesan berhasil dikirim! Kami akan menghubungi Anda segera.');
        contactForm.reset();
      }, 1500);
    });
  }

  // ── Gallery Lightbox (simple) ───────────────────────────
  const galleryItems = document.querySelectorAll('.gallery-item');
  if (galleryItems.length) {
    galleryItems.forEach(item => {
      item.addEventListener('click', () => {
        const img = item.querySelector('img');
        const title = item.querySelector('.gallery-title')?.textContent || '';
        if (img) openLightbox(img.src, title);
      });
    });
  }

  function openLightbox(src, title) {
    const lb = document.createElement('div');
    lb.className = 'tfp-lightbox';
    lb.innerHTML = `
      <div class="lightbox-backdrop"></div>
      <div class="lightbox-content">
        <button class="lightbox-close"><i class="fas fa-times"></i></button>
        <img src="${src}" alt="${title}" />
        <p>${title}</p>
      </div>`;
    document.body.appendChild(lb);
    document.body.style.overflow = 'hidden';
    requestAnimationFrame(() => lb.classList.add('show'));
    lb.querySelector('.lightbox-close').addEventListener('click', () => closeLightbox(lb));
    lb.querySelector('.lightbox-backdrop').addEventListener('click', () => closeLightbox(lb));
  }

  function closeLightbox(lb) {
    lb.classList.remove('show');
    setTimeout(() => { lb.remove(); document.body.style.overflow = ''; }, 300);
  }

  // ── Toast Notification ──────────────────────────────────
  window.showToast = function(type, message, duration = 4000) {
    const icons = { success: 'fa-check-circle', error: 'fa-times-circle', warning: 'fa-exclamation-triangle', info: 'fa-info-circle' };
    const colors = { success: '#22C55E', error: '#EF4444', warning: '#F59E0B', info: '#3B82F6' };

    const toast = document.createElement('div');
    toast.style.cssText = `
      position:fixed;top:80px;right:20px;z-index:9999;
      background:#1E1E1E;border:1px solid rgba(255,255,255,0.1);
      border-left:3px solid ${colors[type]||colors.info};
      border-radius:8px;padding:14px 18px;
      display:flex;align-items:center;gap:10px;font-size:14px;
      min-width:280px;max-width:380px;
      box-shadow:0 8px 24px rgba(0,0,0,0.4);
      animation:slideInRight 0.3s ease;color:#E8E8E8;
    `;
    toast.innerHTML = `
      <i class="fas ${icons[type]||icons.info}" style="color:${colors[type]||colors.info}"></i>
      <span>${message}</span>
      <button onclick="this.parentNode.remove()" style="background:none;border:none;color:#666;cursor:pointer;margin-left:auto;font-size:12px;">
        <i class="fas fa-times"></i>
      </button>`;
    document.body.appendChild(toast);
    setTimeout(() => toast.remove(), duration);
  };

  // ── Set min date for booking ────────────────────────────
  const dateInput = document.getElementById('preferred_date');
  if (dateInput) {
    const tomorrow = new Date();
    tomorrow.setDate(tomorrow.getDate() + 1);
    dateInput.min = tomorrow.toISOString().split('T')[0];
  }

  // ── Smooth scroll for anchor links ─────────────────────
  document.querySelectorAll('a[href^="#"]').forEach(link => {
    link.addEventListener('click', e => {
      const target = document.querySelector(link.getAttribute('href'));
      if (target) {
        e.preventDefault();
        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }
    });
  });

  // ── Navbar collapse on mobile link click ───────────────
  const navLinks = document.querySelectorAll('.tfp-navbar .nav-link');
  const navCollapse = document.getElementById('navMenu');
  if (navCollapse) {
    const bsCollapse = bootstrap.Collapse.getOrCreateInstance(navCollapse, { toggle: false });
    navLinks.forEach(link => {
      link.addEventListener('click', () => {
        if (window.innerWidth < 992) bsCollapse.hide();
      });
    });
  }
});

/* ── Lightbox CSS (injected) ───────────────────────────── */
const lbStyle = document.createElement('style');
lbStyle.textContent = `
.tfp-lightbox{position:fixed;inset:0;z-index:9998;display:flex;align-items:center;justify-content:center;padding:20px;opacity:0;transition:opacity 0.3s ease;}
.tfp-lightbox.show{opacity:1;}
.lightbox-backdrop{position:absolute;inset:0;background:rgba(0,0,0,0.9);}
.lightbox-content{position:relative;z-index:1;max-width:900px;width:100%;text-align:center;}
.lightbox-content img{max-height:80vh;border-radius:8px;border:1px solid rgba(201,162,39,0.3);}
.lightbox-content p{margin-top:12px;color:#A8A8A8;font-size:14px;}
.lightbox-close{position:absolute;top:-16px;right:-16px;width:40px;height:40px;background:#1E1E1E;border:1px solid rgba(255,255,255,0.1);border-radius:50%;color:#E8E8E8;font-size:16px;cursor:pointer;display:flex;align-items:center;justify-content:center;transition:all 0.2s;}
.lightbox-close:hover{background:#EF4444;border-color:#EF4444;}
`;
document.head.appendChild(lbStyle);
