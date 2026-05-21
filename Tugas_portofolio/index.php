<?php
session_start();
$page = $_GET['page'] ?? 'home';
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio | Aiman Al Majiid</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <div class="container-fluid px-4 py-3">
        
        <!-- HEADER/HERO -->
        <?php include 'header.php'; ?>

        
        <!-- MENU -->
        <?php include 'menu.php'; ?>


        <!-- MAIN CONTENT -->
        <div class="row mt-4">

            <!-- SIDEBAR -->
            <div class="col-lg-3 mb-4" data-aos="fade-right">
                <?php include 'sidebar.php'; ?>
            </div>

            <!-- CONTENT -->
            <div class="col-lg-9" data-aos="fade-left">
                <div class="card">
                    <div class="card-body p-4">
                        <?php
                        $page_file = "pages/$page.php";
                        if (file_exists($page_file)) {
                            include $page_file;
                        } else {
                            echo "<div class='alert alert-warning'>Halaman tidak ditemukan</div>";
                        }
                        ?>
                    </div>
                </div>
            </div>

        </div>

        <!-- FOOTER -->
        <?php include 'footer.php'; ?>

    </div>

    <!-- ========== SCRIPTS (URUTAN PENTING!) ========== -->
    <!-- 1. Bootstrap JS (harus pertama) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- 2. AOS Animation JS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <!-- 3. Custom JS (terakhir) -->
    <script src="assets/js/script.js"></script>

    <script>
        // Initialize AOS Animation
        AOS.init({
            duration: 800,
            once: true,
            offset: 100
        });
    </script>

</body>

</html>