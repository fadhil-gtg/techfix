    </div><!-- end admin-content -->
  </div><!-- end admin-main -->
</div><!-- end admin-wrapper -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Sidebar toggle
const sidebar  = document.getElementById('adminSidebar');
const mainWrap = document.getElementById('adminMain');
const toggleBtn= document.getElementById('sidebarToggle');
if (toggleBtn && sidebar) {
  toggleBtn.addEventListener('click', () => {
    if (window.innerWidth < 992) {
      sidebar.classList.toggle('show');
    } else {
      sidebar.classList.toggle('collapsed');
      mainWrap.style.marginLeft = sidebar.classList.contains('collapsed') ? '0' : 'var(--sidebar-w)';
    }
  });
  // Close sidebar on mobile when clicking outside
  document.addEventListener('click', (e) => {
    if (window.innerWidth < 992 && !sidebar.contains(e.target) && !toggleBtn.contains(e.target)) {
      sidebar.classList.remove('show');
    }
  });
}

// Clock
function updateClock() {
  const el = document.getElementById('headerClock');
  if (el) el.textContent = new Date().toLocaleTimeString('id-ID', {hour:'2-digit',minute:'2-digit',second:'2-digit'});
}
updateClock(); setInterval(updateClock, 1000);

// Admin toast helper
window.adminToast = function(type, msg) {
  const colors = {success:'var(--success)',error:'var(--danger)',warning:'var(--warning)',info:'var(--info)'};
  const icons  = {success:'fa-check-circle',error:'fa-times-circle',warning:'fa-exclamation-triangle',info:'fa-info-circle'};
  const t = document.createElement('div');
  t.className = 'admin-toast ' + type;
  t.innerHTML = `<i class="fas ${icons[type]||icons.info}" style="color:${colors[type]};"></i><span>${msg}</span><button onclick="this.parentNode.remove()" style="background:none;border:none;color:var(--text-muted);cursor:pointer;margin-left:auto;"><i class="fas fa-times"></i></button>`;
  document.body.appendChild(t);
  setTimeout(()=>t.remove(),4000);
};

// Confirm delete helper
window.confirmDelete = function(formId) {
  if (confirm('Yakin ingin menghapus data ini? Tindakan ini tidak dapat dibatalkan.')) {
    document.getElementById(formId).submit();
  }
};

// Search table
const searchInput = document.getElementById('tableSearch');
if (searchInput) {
  searchInput.addEventListener('input', function() {
    const q = this.value.toLowerCase();
    document.querySelectorAll('.tfp-table tbody tr').forEach(row => {
      row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
    });
  });
}
</script>
</body>
</html>
