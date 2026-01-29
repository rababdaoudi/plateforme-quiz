<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Plateforme Quiz - Créez et jouez</title>
    <!-- Google Fonts: Outfit (Headings) & Inter (Body) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Outfit:wght@500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Link Bootstrap & CSS with versioning to force refresh -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/plateforme-quiz/assets/css/style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="/plateforme-quiz/assets/css/dashboard.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

<header class="main-header sticky-top">
    <nav class="navbar navbar-expand-lg navbar-light py-3">
        <div class="container">
            <a href="/plateforme-quiz/" class="navbar-brand d-flex align-items-center gap-3 fw-bold text-dark">
                <div class="logo-icon text-white rounded-3 d-flex align-items-center justify-content-center shadow-lg" style="width: 45px; height: 45px; background: var(--primary-gradient); font-size: 1.5rem;">Q</div>
                <span class="fs-4 tracking-tight">Flexi<span class="text-gradient">Replica</span></span>
            </a>
            
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent" aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarContent">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0 fw-medium">
                    <li class="nav-item">
                        <a class="nav-link px-3 text-dark hover-primary nav-custom-link" href="/plateforme-quiz/">Accueil</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3 text-dark hover-primary nav-custom-link" href="/plateforme-quiz/pages/features.php">Fonctionnalités</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3 text-dark hover-primary nav-custom-link" href="/plateforme-quiz/pages/pricing.php">Tarifs</a>
                    </li>
                </ul>

                <div class="d-flex gap-2 align-items-center">
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <?php 
                        $dash_url = '/plateforme-quiz/dashboard.php';
                        $dash_label = 'Dashboard';
                        if ($_SESSION['role'] === 'teacher') {
                            $dash_url = '/plateforme-quiz/teacher-quizzes.php';
                        }
                        if ($_SESSION['role'] === 'user') {
                            $dash_url = '/plateforme-quiz/student-dashboard.php';
                        }
                        ?>
                        
                        <div class="d-flex align-items-center gap-4">
                            <!-- Mon Compte -->
                            <a href="<?php echo $dash_url; ?>" class="nav-icon-link text-center">
                                <i class="fas fa-user mb-1 d-block fs-5"></i>
                                <span class="small fw-bold">Mon Compte</span>
                            </a>

                            <!-- Dashboard (Admin Only) -->
                            <?php if ($_SESSION['role'] === 'admin'): ?>
                            <a href="<?php echo $dash_url; ?>" class="nav-icon-link text-center">
                                <i class="fas fa-chart-line mb-1 d-block fs-5"></i>
                                <span class="small fw-bold">Dashboard</span>
                            </a>
                            <?php endif; ?>

                            <!-- Déconnexion -->
                            <a href="/plateforme-quiz/auth/logout.php" class="nav-icon-link text-center text-danger">
                                <i class="fas fa-sign-out-alt mb-1 d-block fs-5"></i>
                                <span class="small fw-bold">Déconnexion</span>
                            </a>
                        </div>
                    <?php else: ?>
                        <a href="/plateforme-quiz/auth/login.php" class="btn btn-link text-decoration-none text-dark fw-bold px-3 btn-login">Se connecter</a>
                        <a href="/plateforme-quiz/auth/register.php" class="btn btn-primary rounded-pill shadow-sm px-4 animate-up btn-register">S'inscrire</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>
</header>
<main>
