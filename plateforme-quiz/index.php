<?php require_once 'includes/header.php'; ?>

<!-- Advanced Hero Section -->
<section class="position-relative overflow-hidden" style="background: radial-gradient(circle at top right, #f3f4f6 0%, #fff 100%); padding: 120px 0 100px;">
    <!-- Abstract Background Shapes -->
    <div class="position-absolute top-0 end-0 translate-middle-y opacity-10" style="z-index: 0;">
        <svg viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg" width="600" height="600">
            <path fill="#764ba2" d="M44.7,-76.4C58.9,-69.2,71.8,-59.1,79.6,-46.9C87.4,-34.7,90.1,-20.4,85.8,-8.3C81.5,3.8,70.2,13.7,60.9,25.4C51.6,37.1,44.3,50.7,33.5,60.6C22.7,70.5,8.4,76.7,-3.9,83.4C-16.2,90.1,-26.5,97.3,-36.4,94C-46.3,90.7,-55.8,76.9,-66.6,64.2C-77.4,51.5,-89.5,39.9,-93.8,26.4C-98.1,12.9,-94.6,-2.5,-88.7,-16.9C-82.8,-31.3,-74.5,-44.7,-63.3,-53.8C-52.1,-62.9,-38,-67.7,-24.5,-75.4C-11,-83.1,1.9,-93.7,14.6,-93.3C27.3,-92.9,39.8,-81.5,44.7,-76.4Z" transform="translate(100 100)" />
        </svg>
    </div>

    <div class="container position-relative" style="z-index: 1;">
        <div class="row align-items-center">
            <!-- Text Content -->
            <div class="col-lg-6 mb-5 mb-lg-0">
                <div class="badge bg-light text-primary border px-3 py-2 rounded-pill mb-4 animate-up"><i class="fas fa-star me-2"></i> Nouvelle Version 2.0</div>
                <h1 class="display-3 fw-bold mb-4 animate-up delay-100 ls-tight">
                    Créez des quiz <br>
                    <span class="text-gradient">Intelligents & Beaux</span>
                </h1>
                <p class="lead text-muted mb-5 animate-up delay-200" style="max-width: 500px;">
                    Une plateforme tout-en-un pour engager votre audience. Créez, partagez et analysez vos évaluations avec une simplicité déconcertante.
                </p>
                <div class="d-flex gap-3 animate-up delay-300">
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <?php 
                        $dash_url = 'dashboard.php';
                        $dash_label = 'Accéder au Tableau de Bord';
                        if ($_SESSION['role'] === 'teacher') {
                            $dash_url = 'teacher-quizzes.php';
                            $dash_label = 'Gérer mes Quiz';
                        }
                        if ($_SESSION['role'] === 'user') {
                            $dash_url = 'student-dashboard.php';
                            $dash_label = 'Mes Quiz';
                        }
                        ?>
                        <a href="<?php echo $dash_url; ?>" class="btn btn-primary btn-lg px-5 py-3 shadow-lg hover-scale ripple">
                            <i class="fas fa-columns me-2"></i> <?php echo $dash_label; ?>
                        </a>
                    <?php else: ?>
                        <a href="auth/register.php" class="btn btn-primary btn-lg px-5 py-3 shadow-lg hover-scale">Commencer maintenant</a>
                    <?php endif; ?>
                    <a href="#features" class="btn btn-outline-secondary btn-lg px-4 py-3 hover-scale"><i class="fas fa-play me-2"></i> Démo</a>
                </div>
                
                <div class="mt-5 d-flex align-items-center gap-4 animate-up delay-300">
                    <div class="d-flex">
                        <img src="https://randomuser.me/api/portraits/women/44.jpg" class="rounded-circle border border-2 border-white" width="40" alt="">
                        <img src="https://randomuser.me/api/portraits/men/32.jpg" class="rounded-circle border border-2 border-white" width="40" alt="" style="margin-left: -15px;">
                        <img src="https://randomuser.me/api/portraits/women/68.jpg" class="rounded-circle border border-2 border-white" width="40" alt="" style="margin-left: -15px;">
                    </div>
                    <div class="text-muted small">
                        <strong>1,000+</strong> Créateurs de quiz nous font confiance
                    </div>
                </div>
            </div>

            <!-- Visual Content -->
            <div class="col-lg-6 position-relative">
                <!-- Main Card -->
                <div class="card border-0 shadow-lg glass-effect p-4 animate-up delay-200" style="transform: rotate(-2deg); max-width: 500px; margin: 0 auto;">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="d-flex align-items-center gap-3">
                            <div class="bg-primary text-white rounded-3 p-2">
                                <i class="fas fa-brain fa-lg"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-0">Culture Générale</h5>
                                <small class="text-muted">12 Questions • 15 min</small>
                            </div>
                        </div>
                        <span class="badge bg-success rounded-pill px-3">Public</span>
                    </div>
                    <div class="bg-light rounded-3 p-3 mb-3">
                        <div class="d-flex justify-content-between mb-2">
                            <small class="fw-bold">Progression</small>
                            <small class="text-primary fw-bold">75%</small>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-primary" role="progressbar" style="width: 75%"></div>
                        </div>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="student-dashboard.php" class="btn btn-primary flex-grow-1">Continuer</a>
                        <button class="btn btn-light"><i class="fas fa-share-alt"></i></button>
                    </div>
                </div>

                <!-- Floating Element 1 -->
                <div class="card border-0 shadow p-3 position-absolute top-0 end-0 glass-effect animate-up delay-300" style="max-width: 200px; margin-top: -30px; margin-right: -20px;">
                    <div class="d-flex align-items-center gap-3">
                        <div class="fs-1">🏆</div>
                        <div>
                            <div class="fw-bold small">Score Parfait</div>
                            <small class="text-muted">Pierre A.</small>
                        </div>
                    </div>
                </div>

                <!-- Floating Element 2 -->
                <div class="card border-0 shadow p-3 position-absolute bottom-0 start-0 glass-effect animate-up delay-300" style="max-width: 220px; margin-bottom: -40px; margin-left: -20px; z-index: 2;">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <i class="fas fa-chart-pie text-secondary"></i>
                        <span class="fw-bold small">Analytiques</span>
                    </div>
                    <div class="d-flex align-items-end gap-2" style="height: 40px;">
                        <div class="bg-primary opacity-25 rounded w-100" style="height: 40%;"></div>
                        <div class="bg-primary opacity-50 rounded w-100" style="height: 70%;"></div>
                        <div class="bg-primary rounded w-100" style="height: 100%;"></div>
                        <div class="bg-primary opacity-50 rounded w-100" style="height: 60%;"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Stats Strip -->
<section class="py-5 position-relative" style="background-color: #f9fbfc;">
    <div class="container position-relative z-1">
        <div class="row text-center g-4">
             <!-- Stat 1 -->
             <div class="col-md-4 animate-up delay-100">
                <div class="p-5 rounded-5 shadow-lg position-relative overflow-hidden hover-scale text-white" style="background: linear-gradient(135deg, #6C5DD3 0%, #764ba2 100%);">
                    <div class="position-absolute top-0 end-0 opacity-10 translate-middle-y me-n4 mt-n4">
                        <i class="fas fa-magic fa-6x"></i>
                    </div>
                    <div class="d-flex align-items-center justify-content-center mb-2 gap-3">
                        <i class="fas fa-magic fa-2x"></i>
                        <h2 class="fw-bold display-4 mb-0">10k+</h2>
                    </div>
                    <p class="mb-0 opacity-90 fw-medium text-uppercase ls-2 small">Quiz Créés</p>
                </div>
            </div>
            <!-- Stat 2 -->
            <div class="col-md-4 animate-up delay-200">
                 <div class="p-5 rounded-5 shadow-lg position-relative overflow-hidden hover-scale text-white" style="background: linear-gradient(135deg, #764ba2 0%, #6C5DD3 100%);">
                    <div class="position-absolute bottom-0 start-0 opacity-10 translate-middle-x ms-n4 mb-n4">
                        <i class="fas fa-users fa-6x"></i>
                    </div>
                    <div class="d-flex align-items-center justify-content-center mb-2 gap-3">
                         <i class="fas fa-users fa-2x"></i>
                        <h2 class="fw-bold display-4 mb-0">50k+</h2>
                    </div>
                    <p class="mb-0 opacity-90 fw-medium text-uppercase ls-2 small">Utilisateurs Actifs</p>
                </div>
            </div>
            <!-- Stat 3 -->
            <div class="col-md-4 animate-up delay-300">
                 <div class="p-5 rounded-5 shadow-lg position-relative overflow-hidden hover-scale text-white" style="background: linear-gradient(135deg, #6C5DD3 0%, #764ba2 100%);">
                    <div class="position-absolute top-50 start-50 translate-middle opacity-10">
                        <i class="fas fa-heart fa-8x"></i>
                    </div>
                    <div class="d-flex align-items-center justify-content-center mb-2 gap-3 position-relative z-1">
                        <i class="fas fa-heart fa-2x"></i>
                        <h2 class="fw-bold display-4 mb-0">99%</h2>
                    </div>
                    <p class="mb-0 opacity-90 fw-medium text-uppercase ls-2 small position-relative z-1">Satisfaction</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section id="features" class="py-5" style="background-color: #f8faff;">
    <div class="container py-5">
        <div class="text-center mb-5 mx-auto" style="max-width: 700px;">
            <span class="text-primary fw-bold text-uppercase ls-1 small">Fonctionnalités</span>
            <h2 class="fw-bold display-6 mt-2 mb-3">Tout ce dont vous avez besoin</h2>
            <p class="text-muted lead">Une suite d'outils complète pour gérer vos évaluations de A à Z, sans effort.</p>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-lg rounded-4 p-4 position-relative overflow-hidden feature-card-3d" style="border-bottom-color: #764ba2;">
                    <div class="card-body">
                        <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-3 d-inline-block mb-4">
                            <i class="fas fa-magic fa-2x"></i>
                        </div>
                        <h4 class="fw-bold">Création Facile</h4>
                        <p class="text-muted">Interface glisser-déposer intuitive. Créez des questions riches avec images et vidéos en quelques secondes.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-lg rounded-4 p-4 position-relative overflow-hidden feature-card-3d" style="border-bottom-color: #A78BFA;">
                    <div class="card-body">
                        <div class="bg-info bg-opacity-10 text-info rounded-3 p-3 d-inline-block mb-4">
                            <i class="fas fa-chart-line fa-2x"></i>
                        </div>
                        <h4 class="fw-bold">Analyses Poussées</h4>
                        <p class="text-muted">Visualisez les tendances, identifiez les lacunes et exportez des rapports détaillés pour chaque étudiant.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-lg rounded-4 p-4 position-relative overflow-hidden feature-card-3d" style="border-bottom-color: #fce38a;">
                    <div class="card-body">
                        <div class="bg-warning bg-opacity-10 text-warning rounded-3 p-3 d-inline-block mb-4">
                            <i class="fas fa-users fa-2x"></i>
                        </div>
                        <h4 class="fw-bold">Gestion de Classes</h4>
                        <p class="text-muted">Organisez vos apprenants en groupes, assignez des devoirs et suivez la progression collective.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="py-5 position-relative overflow-hidden">
    <div class="container py-5 text-center">
        <div class="card border-0 shadow-lg overflow-hidden py-5 px-4 position-relative rounded-5 transform-perspective hover-scale-sm" style="background: linear-gradient(135deg, #6C5DD3 0%, #764ba2 100%); transition: all 0.5s ease;">
            
            <!-- Abstract Shapes -->
            <div class="position-absolute top-0 start-0 w-100 h-100 opactiy-20" style="background-image: radial-gradient(circle at 20% 150%, rgba(255,255,255,0.1) 20%, transparent 40%), radial-gradient(circle at 80% -50%, rgba(255,255,255,0.15) 20%, transparent 40%); mix-blend-mode: overlay;"></div>
            <div class="position-absolute top-0 end-0 translate-middle-y mt-5 me-5 opacity-10 rotate-12">
                <i class="fas fa-rocket fa-10x text-white"></i>
            </div>

            <div class="position-relative z-1 py-3">
                <h2 class="fw-bold display-4 mb-4 text-white ls-tight">Prêt à transformer vos évaluations ?</h2>
                <p class="lead mb-5 text-white opacity-90 mx-auto" style="max-width: 600px; font-weight: 300;">Rejoignez FlexiReplica aujourd'hui et découvrez la puissance d'une plateforme d'évaluation moderne.</p>
                <div class="d-flex justify-content-center gap-3">
                    <a href="auth/register.php" class="btn btn-white btn-lg px-5 py-3 text-primary fw-bold shadow-lg hover-scale rounded-pill position-relative overflow-hidden group">
                        <span class="position-relative z-1">Créer un compte gratuit <i class="fas fa-arrow-right ms-2 group-hover-translate"></i></span>
                    </a>
                </div>
                <p class="text-white-50 mt-4 small mb-0"><i class="fas fa-check-circle me-1"></i> Pas de carte de crédit requise • 14 jours d'essai gratuit</p>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
