document.addEventListener('DOMContentLoaded', () => {
  const menuButton = document.getElementById('menu');
  const nav = document.getElementById('nav');
  const themeToggle = document.getElementById('themeToggle');

  if (menuButton && nav) {
    menuButton.addEventListener('click', () => {
      const opened = nav.classList.toggle('open');
      menuButton.setAttribute('aria-expanded', String(opened));
     menuButton.innerHTML = opened
  ? '<i class="fa-solid fa-xmark"></i>'
  : '<i class="fa-solid fa-bars"></i>';
    });
    nav.querySelectorAll('a').forEach(link => link.addEventListener('click', () => {
      nav.classList.remove('open');
      menuButton.setAttribute('aria-expanded', 'false');
      menuButton.innerHTML = '<i class="fa-solid fa-bars"></i>';
    }));
  }

  const setThemeIcon = () => {
    if (!themeToggle) return;
    const light = document.body.classList.contains('light-mode');
    themeToggle.innerHTML = light ? '<i class="fa-solid fa-sun"></i>' : '<i class="fa-solid fa-moon"></i>';
    themeToggle.setAttribute('aria-label', light ? 'Aktifkan mode gelap' : 'Aktifkan mode terang');
    themeToggle.title = light ? 'Aktifkan mode gelap' : 'Aktifkan mode terang';
  };
  const savedTheme = localStorage.getItem('portfolio-theme');
  if (savedTheme === 'light') document.body.classList.add('light-mode');
  setThemeIcon();
  themeToggle?.addEventListener('click', () => {
    document.body.classList.toggle('light-mode');
    localStorage.setItem('portfolio-theme', document.body.classList.contains('light-mode') ? 'light' : 'dark');
    setThemeIcon();
  });

  const filterButtons = document.querySelectorAll('.filter-btn');
  const projectCards = document.querySelectorAll('.project[data-category]');
  filterButtons.forEach(button => button.addEventListener('click', () => {
    filterButtons.forEach(item => item.classList.remove('active'));
    button.classList.add('active');
    const filter = button.dataset.filter;
    projectCards.forEach(card => { card.hidden = filter !== 'all' && card.dataset.category !== filter; });
  }));

  const form = document.getElementById('contactForm');
  const formMessage = document.getElementById('formMessage');
  form?.addEventListener('submit', event => {
    event.preventDefault();
    const data = new FormData(form);
    const name = String(data.get('name') || '').trim();
    const email = String(data.get('email') || '').trim();
    const subject = String(data.get('subject') || '').trim();
    const message = String(data.get('message') || '').trim();
    if (!name || !email || !subject || !message) {
      if (formMessage) formMessage.textContent = 'Mohon lengkapi semua kolom terlebih dahulu.';
      return;
    }
    const body = `Nama: ${name}\nEmail: ${email}\n\n${message}`;
    const mailto = `mailto:triamaryani914@gmail.com?subject=${encodeURIComponent(subject)}&body=${encodeURIComponent(body)}`;
    if (formMessage) formMessage.textContent = 'Aplikasi email akan dibuka untuk mengirim pesan. Form ini belum memakai backend.';
    window.location.href = mailto;
  });

  const year = document.getElementById('year');
  if (year) year.textContent = new Date().getFullYear();

  const currentSectionLinks = document.querySelectorAll('#nav a');
  const sections = document.querySelectorAll('main section[id]');
  if ('IntersectionObserver' in window && currentSectionLinks.length) {
    const observer = new IntersectionObserver(entries => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          currentSectionLinks.forEach(link => link.classList.toggle('active', link.getAttribute('href') === `#${entry.target.id}`));
        }
      });
    }, { rootMargin: '-35% 0px -55% 0px' });
    sections.forEach(section => observer.observe(section));
  }
});

  const certificateModal = document.getElementById('certificateModal');
  const closeCertificate = document.getElementById('closeCertificate');
  document.querySelectorAll('[data-certificate]').forEach(button => {
    button.addEventListener('click', () => {
      if (!certificateModal) return;
      certificateModal.classList.add('open');
      certificateModal.setAttribute('aria-hidden', 'false'); 
      document.body.style.overflow = 'hidden';
    });
  });
  const hideCertificate = () => {
    certificateModal?.classList.remove('open');
    certificateModal?.setAttribute('aria-hidden', 'true');
    document.body.style.overflow = '';
  };
  closeCertificate?.addEventListener('click', hideCertificate);
  certificateModal?.addEventListener('click', event => {
    if (event.target === certificateModal) hideCertificate();
  });
  document.addEventListener('keydown', event => {
    if (event.key === 'Escape') hideCertificate();
  });
