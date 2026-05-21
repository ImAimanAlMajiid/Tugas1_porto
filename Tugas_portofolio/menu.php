<?php
$current_page = isset($_GET['page']) ? $_GET['page'] : 'home';
?>

<nav class="navbar navbar-expand-lg navbar-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="?page=home">
            <i class="fas fa-code"></i> AimanPortfolio
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link <?= $current_page == 'home' ? 'active' : '' ?>" href="?page=home">
                        <i class="fas fa-home"></i> Home
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $current_page == 'about' ? 'active' : '' ?>" href="?page=about">
                        <i class="fas fa-user"></i> About
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $current_page == 'contact' ? 'active' : '' ?>" href="?page=contact">
                        <i class="fas fa-envelope"></i> Contact
                    </a>
                </li>

                <?php if (isset($_SESSION['user'])): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle <?= ($current_page == 'level' || $current_page == 'studies') ? 'active' : '' ?>" href="#" id="myStudiesDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-graduation-cap"></i> My Studies
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="myStudiesDropdown">
                            <li><a class="dropdown-item" href="?page=level"><i class="fas fa-layer-group"></i> Level</a></li>
                            <li><a class="dropdown-item" href="?page=studies"><i class="fas fa-school"></i> Studies</a></li>
                        </ul>
                    </li>
                <?php endif; ?>
            </ul>

            <div class="d-flex align-items-center">
                <!-- Tombol Toggle Theme -->
                <button id="themeToggle" class="btn btn-outline-light me-2" style="border-radius: 12px; padding: 8px 12px;">
                    <i class="fas fa-moon"></i>
                </button>

                <?php if (isset($_SESSION['user'])): ?>
                    <div class="dropdown">
                        <button class="btn btn-outline-light dropdown-toggle" type="button" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-user-circle"></i> <?= htmlspecialchars($_SESSION['user']['nama']) ?>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                            <li><a class="dropdown-item text-danger" href="auth/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                        </ul>
                    </div>
                <?php else: ?>
                    <a href="auth/login.php" class="btn btn-primary">
                        <i class="fas fa-sign-in-alt"></i> Login
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>