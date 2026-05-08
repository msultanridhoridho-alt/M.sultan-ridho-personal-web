<?php
// sidebar.php
$currentPage = $_GET['page'] ?? 'home';
?>

<div class="card border-0 shadow-sm rounded-0">
    <div class="card-body p-0">
        
        <div class="text-center py-4 border-bottom shadow-sm" style="background-color: #1a1a1a;">
         <div class="position-relative d-inline-block">
    <img src="uploads/sultan.jpeg" 
         alt="Profile Sultan" 
         class="rounded-circle border border-2 border-white shadow-sm" 
         width="90" 
         height="90" 
         style="object-fit: cover;">
</div>
            <h6 class="mt-3 mb-1 fw-bold text-white text-uppercase ls-1" style="letter-spacing: 2px;">
                M. Sultan Ridho
            </h6>
            <p class="small text-uppercase mb-0" style="font-size: 0.7rem; letter-spacing: 2px; color: #c5a059;">
                Web Developer
            </p>
        </div>

        <div class="p-3">
            <small class="text-muted fw-bold text-uppercase mb-2 d-block ls-1" style="font-size: 0.7rem;">📌 Navigasi</small>
            <div class="list-group list-group-flush mb-4">
                <a href="index.php?page=home" class="list-group-item list-group-item-action border-0 px-0 d-flex align-items-center <?= $currentPage=='home'?'active':'' ?>">
                    <i class="bi bi-house-door me-2"></i> HOME
                </a>
                <a href="index.php?page=about" class="list-group-item list-group-item-action border-0 px-0 d-flex align-items-center <?= $currentPage=='about'?'active':'' ?>">
                    <i class="bi bi-person me-2"></i> ABOUT ME
                </a>
                <a href="index.php?page=contact" class="list-group-item list-group-item-action border-0 px-0 d-flex align-items-center <?= $currentPage=='contact'?'active':'' ?>">
                    <i class="bi bi-envelope me-2"></i> CONTACT
                </a>
            </div>

            <small class="text-muted fw-bold text-uppercase mb-2 d-block ls-1" style="font-size: 0.7rem;">📚 My Studies</small>
            <div class="list-group list-group-flush mb-4">
                <a href="index.php?page=level" class="list-group-item list-group-item-action border-0 px-0 d-flex align-items-center <?= $currentPage=='level'?'active':'' ?>">
                    <i class="bi bi-mortarboard me-2"></i> LEVEL PENDIDIKAN
                </a>
                <a href="index.php?page=studies" class="list-group-item list-group-item-action border-0 px-0 d-flex align-items-center <?= $currentPage=='studies'?'active':'' ?>">
                    <i class="bi bi-journal-text me-2"></i> RIWAYAT STUDI
                </a>
            </div>

            <small class="text-muted fw-bold text-uppercase mb-2 d-block ls-1" style="font-size: 0.7rem;">💻 Skills</small>
            <?php 
            $skills = ['PHP' => 80, 'JAVASCRIPT' => 70, 'BOOTSTRAP' => 90];
            foreach($skills as $name => $val): ?>
            <div class="mb-3">
                <div class="d-flex justify-content-between mb-1"><small class="fw-bold"><?= $name ?></small><small><?= $val ?>%</small></div>
                <div class="progress rounded-0" style="height:4px">
                    <div class="progress-bar bg-dark" style="width:<?= $val ?>%"></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<style>
    .ls-1 { letter-spacing: 1px; }
    .list-group-item-action { transition: all 0.3s ease; font-size: 0.75rem; color: #666; font-weight: 500; }
    .list-group-item-action:hover { padding-left: 8px; color: #000; background: transparent; }
    .list-group-item.active { 
        background-color: transparent !important; 
        color: #000 !important; 
        font-weight: 700 !important;
        border-left: 3px solid #c5a059 !important; /* Aksen emas agar senada */
        padding-left: 8px !important;
    }
</style>