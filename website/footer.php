<?php // footer.php ?>
<footer class="site-footer w-100">
    <div class="footer-alerts container-fluid px-4 pt-4">
        <div class="alert alert-dismissible fade show mb-2 rounded-0 border-0 shadow-sm" role="alert" style="background-color: #c5a059; color: #111;">
            <strong>💡 TIPS!</strong> Jangan lupa untuk selalu belajar hal baru setiap hari. Ilmu adalah investasi terbaik!
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    </div>

    <div class="footer-content container-fluid px-4 pb-4 mt-4">
        <div class="row g-4">
            <div class="col-md-4">
                <h5 class="fw-bold text-white mb-3" style="letter-spacing: 2px;">✨ MYPORTFOLIO</h5>
                <p class="small opacity-75">Personal home page yang dibuat sebagai tugas mata kuliah Web Programming. Menggunakan PHP, Bootstrap 5, dan MySQL.</p>
                <div class="d-flex gap-3 mt-3">
                    <a href="#" class="text-white opacity-50 text-decoration-none"><i class="bi bi-github"></i></a>
                    <a href="#" class="text-white opacity-50 text-decoration-none"><i class="bi bi-linkedin"></i></a>
                    <a href="#" class="text-white opacity-50 text-decoration-none"><i class="bi bi-instagram"></i></a>
                </div>
            </div>

            <div class="col-md-4">
                <h6 class="text-white fw-bold text-uppercase small mb-3" style="letter-spacing: 2px; color: #c5a059 !important;">🔗 Quick Links</h6>
                <ul class="list-unstyled small">
                    <li class="mb-2"><a href="index.php?page=home" class="text-white-50 text-decoration-none">Home</a></li>
                    <li class="mb-2"><a href="index.php?page=about" class="text-white-50 text-decoration-none">About Me</a></li>
                    <li class="mb-2"><a href="index.php?page=contact" class="text-white-50 text-decoration-none">Contact Me</a></li>
                    <li class="mb-2"><a href="index.php?page=studies" class="text-white-50 text-decoration-none">My Studies</a></li>
                </ul>
            </div>

            <div class="col-md-4">
                <h6 class="text-white fw-bold text-uppercase small mb-3" style="letter-spacing: 2px; color: #c5a059 !important;">📌 Kontak</h6>
                <ul class="list-unstyled small text-white-50">
                    <li class="mb-2"><i class="bi bi-envelope me-2"></i> msultanridho111@email.com</li>
                    <li class="mb-2"><i class="bi bi-telephone me-2"></i> +62 813-8277-6543</li>
                    <li class="mb-2"><i class="bi bi-geo-alt me-2"></i> Bogor, Jawa Barat</li>
                </ul>
            </div>
        </div>

        <hr class="my-4 opacity-25" style="border-color: #c5a059;">

        <div class="footer-bottom text-center">
            <p class="mb-0 small text-white-50">© <?= date('Y') ?> <strong>MUHAMMAD SULTAN RIDHO</strong> — All Rights Reserved.</p>
            <small class="opacity-50" style="font-size: 0.65rem;">Built with Bootstrap 5 & Bootswatch Lux</small>
        </div>
    </div>
</footer>

<style>
    .site-footer {
        background-color: #0a0a0a;
        border-top: 2px solid #c5a059;
    }
    .footer-content a:hover {
        color: #c5a059 !important;
        transition: 0.3s;
    }
</style>