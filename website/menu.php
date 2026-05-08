<?php
require_once __DIR__ . '/auth.php';
$user = getUser();
$currentPage = $_GET['page'] ?? 'home';
?>

<style>
  .navbar-lux {
    background-color: #111 !important;
    letter-spacing: 1px;
  }
  .navbar-lux .nav-link {
    color: rgba(255,255,255,0.7) !important;
    font-size: 0.85rem;
    font-weight: 600;
  }
  .navbar-lux .nav-link:hover, .navbar-lux .nav-link.active {
    color: #fff !important;
  }
  .navbar-lux .nav-link.active {
    border-bottom: 2px solid #c5a059;
  }
  .dropdown-menu {
    border-radius: 0;
    margin-top: 10px !important;
  }
</style>

<div class="container-fluid p-0 mb-4">
  <div class="row g-0">
    <div class="col-12">
      <nav class="navbar navbar-expand-lg navbar-dark navbar-lux shadow-lg py-3 px-4">
        <div class="container">
          <a class="navbar-brand fw-bold text-uppercase" href="index.php" style="letter-spacing: 2px;">
            ✨ <span class="ms-1">MyPortfolio</span>
          </a>

          <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
            <span class="navbar-toggler-icon"></span>
          </button>

          <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 text-uppercase">
              <li class="nav-item">
                <a class="nav-link <?= $currentPage == 'home' ? 'active' : '' ?>" href="index.php?page=home">Home</a>
              </li>
              <li class="nav-item">
                <a class="nav-link <?= $currentPage == 'about' ? 'active' : '' ?>" href="index.php?page=about">About Me</a>
              </li>
              <li class="nav-item">
                <a class="nav-link <?= $currentPage == 'contact' ? 'active' : '' ?>" href="index.php?page=contact">Contact</a>
              </li>
              <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle <?= in_array($currentPage, ['level', 'studies']) ? 'active' : '' ?>" 
                   href="#" id="dropStudies" data-bs-toggle="dropdown">Studies</a>
                <ul class="dropdown-menu shadow-sm">
                  <li><a class="dropdown-item" href="index.php?page=level">🏫 Level Pendidikan</a></li>
                  <li><a class="dropdown-item" href="index.php?page=studies">📖 Riwayat Studi</a></li>
                </ul>
              </li>
            </ul>

            <ul class="navbar-nav ms-auto align-items-center">
              <?php if ($user): ?>
                <li class="nav-item dropdown">
                  <a class="nav-link dropdown-toggle btn btn-outline-light border-0 px-3 py-1" 
                     href="#" id="userMenu" data-bs-toggle="dropdown">
                    <strong><?= strtoupper(htmlspecialchars($user['nama'])) ?></strong>
                  </a>
                  <ul class="dropdown-menu dropdown-menu-end shadow">
                    <li><h6 class="dropdown-header small">Role: <?= strtoupper($user['role']) ?></h6></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item text-danger" href="index.php?page=logout">Logout</a></li>
                  </ul>
                </li>
              <?php else: ?>
                <li class="nav-item">
                  <a class="btn btn-primary btn-sm px-4 rounded-0 fw-bold" href="index.php?page=login">LOGIN</a>
                </li>
              <?php endif; ?>
            </ul>
          </div>
        </div>
      </nav>
    </div>
  </div>
</div>