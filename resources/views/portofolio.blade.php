<!doctype html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description"
    content="Portofolio Triya Maryani, mahasiswa Informatika yang tertarik pada UI/UX Design dan pengembangan web.">
  <title>Portfolio | Triya Maryani</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: { portfolio: { bg: "#071321", cyan: "#20d4f5", panel: "#0d1d2e" } },
          fontFamily: { poppins: ["Poppins", "Arial", "sans-serif"] }
        }
      }
    };
  </script>
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>

<body>
  <header class="header sticky top-0 z-50 flex items-center justify-between">
    <a class="logo" href="#home" aria-label="Kembali ke halaman utama">Portfolio<span>.</span></a>
    <div class="header-actions">
      <button class="theme-toggle" id="themeToggle" type="button" aria-label="Aktifkan mode terang"
        title="Ganti tema"><i class="fa-solid fa-moon"></i></button>
      <button class="menu" id="menu" type="button" aria-label="Buka menu" aria-expanded="false"><i
          class="fa-solid fa-bars"></i></button>
    </div>
    <nav id="nav" aria-label="Navigasi utama">
      <a href="#home">Home</a><a href="#about">About</a><a href="#skills">Skills</a>
      <a href="#projects">Projects</a><a href="#experience">Experience</a><a href="#certificates">Certificates</a><a
        href="#contact">Contact</a>
    </nav>
  </header>

  <main>
    <section class="hero section" id="home">
      <div class="hero-copy">
        <p class="eyebrow intro-label"><b>HALO, SELAMAT DATANG</b></p>
        <h1>Halo, saya <span class="gradient">Triya<br class="desktop"> Maryani</span>.</h1>
        <h2>INFORMATICS STUDENT <span class="role-divider">|</span> UI/UX DESIGN</h2>
        <p>Saya adalah mahasiswa Informatika yang memiliki ketertarikan pada UI/UX Design, pengembangan website,
          aplikasi mobile, dan teknologi digital. Saya senang mempelajari hal baru dan membuat solusi digital yang
          sederhana, menarik, serta mudah digunakan.</p>
        <div class="actions flex flex-wrap items-center gap-4 mt-8">
          <a class="btn primary" href="#projects">Lihat Project <span>→</span></a>
          <a class="btn outline" href="#contact">Hubungi Saya</a>
          <a class="btn outline" href="cv-triya-maryani.txt" download><i class="fa-solid fa-download"></i> Unduh CV</a>
        </div>
        <div class="social flex items-center gap-6 mt-8" aria-label="Media sosial">
          <a href="https://github.com/" target="_blank" rel="noopener noreferrer" aria-label="GitHub" title="GitHub"><i
              class="fa-brands fa-github"></i></a>
          <a href="https://www.instagram.com/" target="_blank" rel="noopener noreferrer" aria-label="Instagram"
            title="Instagram"><i class="fa-brands fa-instagram"></i></a>
          <a href="https://www.linkedin.com/" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn"
            title="LinkedIn"><i class="fa-brands fa-linkedin"></i></a>
          <a href="mailto:triamaryani914@gmail.com" aria-label="Email" title="Email"><i
              class="fa-regular fa-envelope"></i></a>
        </div>
      </div>
      <div class="portrait-placeholder">
        <img src="{{ asset('images/foto profile.jpg') }}" alt="Foto profil">
      </div>
    </section>

    <section class="section about" id="about"> 
      <div class="eyebrow"><b>01.</b> Tentang Saya</div>
      <div class="about-grid grid grid-cols-1 md:grid-cols-2 gap-8">
        <div>
          <h2>Membangun solusi digital<br> dengan <span class="gradient">teknologi.</span></h2>
          <p>Saya adalah mahasiswa Informatika yang tertarik mempelajari bagaimana teknologi dapat membantu
            menyelesaikan kebutuhan sehari-hari. Saya menikmati proses merancang antarmuka, menyusun alur pengguna, dan
            mengembangkan website yang responsif. Melalui portofolio ini, saya mendokumentasikan proyek dan kemampuan
            yang saya kembangkan selama proses belajar.</p>
        </div>
        <div class="details">
          <p><i class="fa-regular fa-user detail-icon" aria-hidden="true"></i><span>Nama<strong>Triya
                Maryani</strong></span></p>
          <p><i class="fa-solid fa-graduation-cap detail-icon"
              aria-hidden="true"></i><span>Jurusan<strong>Informatika</strong></span></p>
          <p><i class="fa-solid fa-location-dot detail-icon" aria-hidden="true"></i><span>Lokasi<strong>Lampung,
                Indonesia</strong></span></p>
          <p><i class="fa-regular fa-envelope detail-icon"
              aria-hidden="true"></i><span>Email<strong>triamaryani914@gmail.com</strong></span></p>
        </div>
      </div>
    </section>

    <section class="section" id="skills">
      <div class="eyebrow"><b>02.</b> Skills</div>
      <h2 class="section-title">Keahlian yang <span class="gradient">saya pelajari.</span></h2>
      <p class="section-lead">Beberapa bidang dan tools yang saya gunakan selama belajar dan mengerjakan proyek.</p>
      <div class="skill-groups">
        <article class="card skill-group">
          <h3><i class="fa-solid fa-display"></i> Frontend</h3>
          <div class="skill-list">
            <span><i class="fa-brands fa-html5"></i> HTML5</span><span><i class="fa-brands fa-css3-alt"></i>
              CSS3</span><span><i class="fa-brands fa-js"></i> JavaScript</span><span><i class="fa-solid fa-wind"></i>
              Tailwind CSS</span>
          </div>
        </article>
        <article class="card skill-group">
          <h3><i class="fa-solid fa-server"></i> Backend & Database</h3>
          <div class="skill-list">
            <span><i class="fa-brands fa-php"></i> PHP</span><span><i class="fa-solid fa-database"></i>
              MySQL</span><span><i class="fa-solid fa-table"></i> phpMyAdmin</span>
          </div>
        </article>
        <article class="card skill-group">
          <h3><i class="fa-solid fa-swatchbook"></i> Design & Tools</h3>
          <div class="skill-list">
            <span><i class="fa-brands fa-figma"></i> Figma</span><span><i class="fa-brands fa-git-alt"></i>
              Git</span><span><i class="fa-brands fa-github"></i> GitHub</span><span><i class="fa-solid fa-code"></i> VS
              Code</span><span><i class="fa-brands fa-flutter"></i> Flutter / Dart</span>
          </div>
        </article>
      </div>
    </section>

    <section class="section" id="projects">
      <div class="eyebrow"><b>03.</b> Project</div>
      <h2 class="section-title">Beberapa karya <span class="gradient">saya.</span></h2>
      <p class="section-lead">Contoh proyek kuliah dan latihan. Pilih kategori untuk memfilter proyek.</p>
      <div class="project-filters" role="group" aria-label="Filter proyek">
        <button class="filter-btn active" data-filter="all" type="button">Semua</button>
        <button class="filter-btn" data-filter="web" type="button">Web</button>
        <button class="filter-btn" data-filter="mobile" type="button">Mobile</button>
        <button class="filter-btn" data-filter="design" type="button">Design</button>
      </div>
      <div class="cards projects grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <article class="project" data-category="web">
          <div class="project-art art-charger"><i class="fa-solid fa-battery-three-quarters"></i><span>CHARGER
              CHECK</span></div>
          <div class="project-body"><small>Website · Sistem Pakar</small>
            <h3>Charger Check</h3>
            <p>Website konsep sistem pakar untuk membantu pengguna mengenali kemungkinan gangguan pada sistem pengisian
              daya smartphone dan memperoleh saran awal.</p>
            <div class="tags"><span>HTML</span><span>CSS</span><span>JavaScript</span><span>Forward Chaining</span>
            </div>
            <a href="project.html?project=charger">View Project <span>↗</span></a>
          </div>
        </article>
        <article class="project" data-category="mobile">
          <div class="project-art art-wisata"><i class="fa-solid fa-mosque"></i><span>WISATA RELIGI ISLAM</span></div>
          <div class="project-body"><small>Aplikasi Mobile</small>
            <h3>Wisata Religi Islam</h3>
            <p>Konsep aplikasi mobile untuk menyajikan informasi destinasi wisata religi Islam agar pengguna lebih mudah
              mengenal tempat yang dapat dikunjungi.</p>
            <div class="tags"><span>Flutter</span><span>Dart</span><span>UI/UX</span></div>
            <a href="project.html?project=wisata">View Project <span>↗</span></a>
          </div>
        </article>
        <article class="project" data-category="design">
          <div class="project-art art-klinik"><i class="fa-solid fa-heart-pulse"></i><span>KLINIK SEHAT</span></div>
          <div class="project-body"><small>UI/UX Design</small>
            <h3>Klinik Sehat</h3>
            <p>Rancangan antarmuka aplikasi layanan kesehatan dengan fokus pada alur pengguna yang jelas, tampilan rapi,
              dan kemudahan akses informasi.</p>
            <div class="tags"><span>Figma</span><span>Prototype</span><span>User Flow</span></div>
            <a href="project.html?project=klinik">View Project <span>↗</span></a>
          </div>
        </article>
      </div>
    </section>

    <section class="section" id="experience">
      <div class="eyebrow"><b>04.</b> Perjalanan</div>
      <h2 class="section-title">Pendidikan & <span class="gradient">pengalaman.</span></h2>
      <p class="section-lead">Bagian ini dapat kamu perbarui dengan nama institusi, tahun, dan pengalaman yang
        benar-benar kamu miliki.</p>
      <div class="timeline">
        <article class="timeline-item"><span class="timeline-dot"></span>
          <div class="timeline-card"><span class="period">Saat ini</span>
            <h3>Mahasiswa Informatika</h3>
            <h4>Perguruan Tinggi Universitas Teknokrat Indonesia</h4>
            <p>Mempelajari pemrograman, perancangan antarmuka, basis data, dan pengembangan aplikasi melalui perkuliahan
              serta tugas praktikum.</p>
          </div>
        </article>
        <article class="timeline-item"><span class="timeline-dot"></span>
          <div class="timeline-card"><span class="period">Pengembangan Proyek</span>
            <h3>Proyek Perkuliahan</h3>
            <h4>Web Development & UI/UX</h4>
            <p>Membuat rancangan dan prototipe antarmuka, mengembangkan website sederhana, serta berlatih mengelola data
              dan menyusun dokumentasi proyek.</p>
          </div>
        </article>
        <article class="timeline-item"><span class="timeline-dot"></span>
          <div class="timeline-card"><span class="period">Pendidikan sebelumnya</span>
            <h3>Pendidikan Menengah Atas</h3>
            <h4>SMA Negeri 1 Bangun Rejo</h4>
            <p>Pendidikan menengah atas di SMA Negeri 1 Bangun Rejo tahun 2021 sampai 2024 .</p>
          </div>
        </article>
      </div>
    </section>

    <section class="section" id="certificates">
      <div class="eyebrow"><b>05.</b> Sertifikat</div>
      <h2 class="section-title">Belajar dan <span class="gradient">berkembang.</span></h2>
      <p class="section-lead">Contoh tempat sertifikat ditampilkan. Ganti dengan sertifikat asli yang kamu miliki
        sebelum dikumpulkan.</p>
      <div class="certificate-grid">
        <article class="card certificate-card certificate-real">
          <button cl ass="certificate-image-button" type="button" data-certificate="sertifikat-workshop.png"
            aria-label="Lihat sertifikat workshop dalam ukuran besar">
            <img src="{{ asset('images/sertifikat-workshop.jpg') }}"
              alt="Sertifikat peserta workshop MindBloom dari Universitas Teknokrat Indonesia"
              class="certificate-image">
            <span class="certificate-view"><i class="fa-solid fa-magnifying-glass-plus"></i> Lihat Sertifikat</span>
          </button>
          <div class="certificate-content">
            <span class="period">2025 · Certificate of Participation</span>
            <h3>Enrichment Track Workshop: MindBloom</h3>
            <p>Universitas Teknokrat Indonesia</p>
            <p class="certificate-description">Workshop bertema “MindBloom: AI-Based Mental Health Application for
              Students”, diselenggarakan pada 6 Desember 2025.</p>
            <button class="certificate-link" type="button" data-certificate="sertifikat-workshop.png">Lihat Sertifikat
              <span>↗</span></button>
          </div>
        </article>
        
<article class="card certificate-card certificate-real">

  <button class="certificate-image-button"
          type="button"
          data-certificate="{{ asset('images/sertifikat-amd.webp') }}"
          aria-label="Lihat sertifikat AMD">

    <img
      src="{{ asset('images/sertifikat-amd.webp') }}"
      alt="Sertifikat AMD Tech Gen"
      class="certificate-image">

    <span class="certificate-view">
      <i class="fa-solid fa-magnifying-glass-plus"></i>
      Lihat Sertifikat
    </span>
  </button>

  <div class="certificate-content">
    <span class="period">2025 · Certificate of Participation</span>

    <h3>AMD Tech Gen: Advancing AI</h3>

    <p>Universitas Teknokrat Indonesia</p>

    <p class="certificate-description">
      Sertifikat partisipasi dalam talkshow
      "Advancing AI: Where Technology and Innovation Meet",
      diselenggarakan pada 5 November 2025
      di Universitas Teknokrat Indonesia.
    </p>

    <button class="certificate-link"
            type="button"
            data-certificate="{{ asset('images/sertifikat-amd.webp') }}">
      Lihat Sertifikat <span>↗</span>
    </button>
  </div>

</article>

          <div class="certificate-icon"><i class="fa-solid fa-certificate"></i></div>
          <div>
            <span class="period">Sertifikat kedua</span>
            <h3>Tambahkan Sertifikat Lain</h3>
            <p>Bagian ini disediakan untuk sertifikat atau pencapaian lain yang benar-benar kamu miliki.</p>
          </div>
        </article>
      </div>
      <div class="certificate-modal" id="certificateModal" aria-hidden="true" role="dialog" aria-modal="true"
        aria-label="Pratinjau sertifikat">
        <button type="button" class="certificate-modal-close" id="closeCertificate"
          aria-label="Tutup sertifikat">×</button>
        <img src="{{ asset('images/sertifikat-workshop.jpg') }}"
     alt="Sertifikat workshop MindBloom Universitas Teknokrat Indonesia">
      </div>
    </section>

    <section class="section contact" id="contact">
      <div class="eyebrow"><b>06.</b> Contact</div>
      <div class="contact-grid grid grid-cols-1 md:grid-cols-[.8fr_1.2fr] gap-8">
        <div>
          <h2>Mari terhubung.</h2>
          <p>Punya proyek, tugas, atau ingin berdiskusi? Isi formulir di samping. Pesan akan disiapkan melalui aplikasi
            email kamu.</p>
          <p class="contact-info"><i class="fa-regular fa-envelope" aria-hidden="true"></i><a
              href="mailto:triamaryani914@gmail.com">triamaryani914@gmail.com</a></p>
          <p class="contact-info"><i class="fa-solid fa-mobile-screen-button"
              aria-hidden="true"></i><span>0895330529488</span></p>
        </div>
        <form id="contactForm" class="w-full space-y-4">
          <div class="fields grid grid-cols-1 sm:grid-cols-2 gap-4">
            <label><span>Nama lengkap</span><input class="w-full rounded-xl p-4" name="name" required
                placeholder="Nama kamu" autocomplete="name"></label>
            <label><span>Alamat email</span><input class="w-full rounded-xl p-4" type="email" name="email" required
                placeholder="nama@email.com" autocomplete="email"></label>
          </div>
          <label><span>Subjek</span><input class="w-full rounded-xl p-4" name="subject" required
              placeholder="Subjek pesan"></label>
          <label><span>Isi pesan</span><textarea class="w-full rounded-xl p-4" name="message" required
              placeholder="Tuliskan pesan..." rows="5"></textarea></label>
          <button class="btn primary" type="submit">Kirim Pesan <span>↗</span></button>
          <p id="formMessage" role="status" aria-live="polite"></p>
        </form>
      </div>
    </section>
  </main>
  <footer class="text-center py-8 px-4">
    <p>© <span id="year">2026</span> Triya Maryani. All rights reserved.</p><small>Built with Tailwind CSS, HTML, CSS
      &amp; JavaScript.</small>
    <div class="footer-links"><a href="#home">Home</a><a href="#about">About</a><a href="#projects">Projects</a><a
        href="#contact">Contact</a></div>
  </footer>
  <script src="{{ asset('js/script.js') }}"></script>
</body>
</html>