<?php // pages/home.php ?>
<div class="page-content">
  <div class="page-header mb-4">
    <h2 class="page-title">🏠 Home</h2>
    <p class="page-subtitle">Selamat datang di personal home page saya!</p>
  </div>

  <!-- Card Horizontal Profile Bootstrap -->
  <div class="card card-horizontal-profile mb-4 shadow">
    <div class="row g-0">
      <div class="col-md-3 d-flex align-items-center justify-content-center p-4 card-img-side">
        <div class="text-center">
          <img src="uploads/sultan.jpeg" 
     alt="Foto Profil Sultan" 
     class="rounded-circle profile-photo shadow-lg"
     style="width: 150px; height: 150px; object-fit: cover; border: 4px solid white;">
          <div class="mt-3">
            <span class="badge bg-success px-3 py-2">🟢 Available</span>
          </div>
        </div>
      </div>
      <div class="col-md-9">
        <div class="card-body p-4">
          <div class="d-flex align-items-center mb-2">
            <h3 class="card-title mb-0 me-3">Muhammad Sultan Ridho</h3>
            <span class="badge bg-primary">Mahasiswa</span>
          </div>
          <p class="text-muted mb-3"><em>🎓 Teknik Informatika | STT Terpadu Nurul Fikri</em></p>
          <p class="card-text">
            Halo! Nama saya <strong>Muhammad Sultan Ridho</strong>, mahasiswa semester 2 Jurusan Teknik Informatika. 
            Saya memiliki ketertarikan besar pada dunia pengembangan web dan teknologi informasi. 
            Senang berkenalan dengan Anda! 👋
          </p>
          <p class="card-text">
            Saya aktif belajar berbagai teknologi seperti <strong>PHP, JavaScript, Python</strong>, 
            dan framework modern seperti Laravel dan Bootstrap. Selain coding, saya juga suka 
            berkontribusi di organisasi kampus dan mengikuti berbagai kompetisi programming. 💻
          </p>
          <div class="row g-3 mt-2">
            <div class="col-6 col-md-3">
              <div class="stat-card text-center p-2 rounded">
                <div class="stat-number">15+</div>
                <div class="stat-label">Proyek</div>
              </div>
            </div>
            <div class="col-6 col-md-3">
              <div class="stat-card text-center p-2 rounded">
                <div class="stat-number">3+</div>
                <div class="stat-label">Tahun Coding</div>
              </div>
            </div>
            <div class="col-6 col-md-3">
              <div class="stat-card text-center p-2 rounded">
                <div class="stat-number">5+</div>
                <div class="stat-label">Organisasi</div>
              </div>
            </div>
            <div class="col-6 col-md-3">
              <div class="stat-card text-center p-2 rounded">
                <div class="stat-number">3.8</div>
                <div class="stat-label">IPK</div>
              </div>
            </div>
          </div>
          <div class="mt-4">
            <a href="index.php?page=about" class="btn btn-primary me-2">👤 About Me</a>
            <a href="index.php?page=contact" class="btn btn-outline-secondary">📬 Contact Me</a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Info Cards -->
  <div class="row g-4 mb-4">
    <div class="col-md-4">
      <div class="card info-card h-100 shadow-sm">
        <div class="card-body text-center p-4">
          <div class="info-icon">🎯</div>
          <h5 class="card-title">Visi Saya</h5>
          <p class="card-text">Menjadi software engineer yang berdampak positif bagi masyarakat melalui teknologi inovatif.</p>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card info-card h-100 shadow-sm">
        <div class="card-body text-center p-4">
          <div class="info-icon">💪</div>
          <h5 class="card-title">Keahlian Utama</h5>
          <p class="card-text">PHP, JavaScript, MySQL, Bootstrap, Laravel, Git, dan pengembangan aplikasi web modern.</p>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card info-card h-100 shadow-sm">
        <div class="card-body text-center p-4">
          <div class="info-icon">🌱</div>
          <h5 class="card-title">Sedang Belajar</h5>
          <p class="card-text">React.js, Node.js, Docker, dan Cloud Computing untuk mempersiapkan karir di era digital.</p>
        </div>
      </div>
    </div>
  </div>
</div>