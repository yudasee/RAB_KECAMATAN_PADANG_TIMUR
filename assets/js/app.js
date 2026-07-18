(function () {
  const root = document.documentElement;
  const saved = localStorage.getItem('theme') || 'light';
  root.setAttribute('data-theme', saved);

  const btnTheme = document.getElementById('btnTheme');
  if (btnTheme) {
    btnTheme.addEventListener('click', () => {
      const next = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
      root.setAttribute('data-theme', next);
      localStorage.setItem('theme', next);
    });
  }

  const sidebar = document.getElementById('sidebar');
  const backdrop = document.getElementById('sidebarBackdrop');
  const btnSidebar = document.getElementById('btnSidebar');

  function closeSidebar() {
    sidebar?.classList.remove('open');
    backdrop?.classList.remove('show');
  }

  btnSidebar?.addEventListener('click', () => {
    sidebar?.classList.add('open');
    backdrop?.classList.add('show');
  });
  backdrop?.addEventListener('click', closeSidebar);

  window.confirmLogout = function (event) {
    event.preventDefault();
    const href = event.currentTarget.getAttribute('href');
    Swal.fire({
      title: 'Keluar aplikasi?',
      text: 'Anda akan keluar dari sesi saat ini.',
      icon: 'question',
      showCancelButton: true,
      confirmButtonText: 'Logout',
      cancelButtonText: 'Batal',
      confirmButtonColor: '#0f766e',
    }).then((result) => {
      if (result.isConfirmed) window.location.href = href;
    });
    return false;
  };

  window.confirmDelete = function (form) {
    Swal.fire({
      title: 'Hapus data?',
      text: 'Tindakan ini tidak dapat dibatalkan.',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonText: 'Hapus',
      cancelButtonText: 'Batal',
      confirmButtonColor: '#e11d48',
    }).then((result) => {
      if (result.isConfirmed) form.submit();
    });
    return false;
  };
})();
