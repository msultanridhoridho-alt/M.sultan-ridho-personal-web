<?php
ob_start();
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'auth.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Portfolio</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootswatch@5.3.0/dist/lux/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;600&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --dark-bg: #0f1113;
            --dark-card: #16191c;
            --gold-accent: #c5a059;
            --border-color: #2d3238;
        }

        body { 
            background-color: var(--dark-bg); 
            color: #ffffff;
            font-family: 'Montserrat', sans-serif;
        }

        .page-content { 
            background: var(--dark-card) !important; 
            padding: 30px; 
            border-radius: 0; 
            border: 1px solid var(--border-color) !important;
            min-height: 600px;
        }

        h1, h2, h3, h4, .display-title {
            font-family: 'Playfair Display', serif;
            color: var(--gold-accent) !important;
        }
    </style>
</head>
<body>

    <?php include 'header.php'; ?>
    <?php include 'menu.php'; ?>

    <div class="container my-5">
        <div class="row">
            
            <aside class="col-md-3">
                <?php include 'sidebar.php'; ?>
            </aside>

            <main class="col-md-9">
                <?php
                $page = $_GET['page'] ?? 'home';
                $allowed_pages = ['home', 'about', 'contact', 'login', 'logout', 'studies', 'level'];
                $restricted_pages = ['studies', 'level'];

                if (in_array($page, $allowed_pages)) {
                    if (in_array($page, $restricted_pages)) {
                        requireLogin(); 
                    }

                    if (file_exists($page . '.php')) {
                        echo '<div class="page-content shadow-sm">';
                        include $page . '.php';
                        echo '</div>';
                    } else {
                        echo '<div class="page-content"><h3>Halaman file .php tidak ditemukan.</h3></div>';
                    }
                } else {
                    echo '<div class="page-content"><h3>404 - Halaman tidak terdaftar!</h3></div>';
                }
                ?>
            </main>

        </div> </div> <div class="container-fluid p-0">
        <div class="row g-0">
            <div class="col-12">
                <?php include 'footer.php'; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php
ob_end_flush();
?>