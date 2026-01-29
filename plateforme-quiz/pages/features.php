<?php require_once '../includes/header.php'; ?>

<!-- Header -->
<!-- Header -->
<section class="position-relative overflow-hidden py-5 text-center" style="background: linear-gradient(135deg, #fdfbfd 0%, #f4f1f8 100%);">
    <!-- Decorative Circle -->
    <div class="position-absolute top-0 start-50 translate-middle rounded-circle opacity-25" style="width: 600px; height: 600px; background: radial-gradient(circle, #764ba2 0%, transparent 70%); filter: blur(80px); z-index: 0;"></div>

    <div class="container position-relative py-5" style="z-index: 1;">
        <a href="#details" class="btn btn-primary text-white shadow rounded-pill px-4 py-2 mb-4 fw-bold hover-scale border-0">
            <i class="fas fa-chevron-down me-2"></i> Explorer les détails
        </a>
        <h1 class="display-3 fw-bold mb-4 animate-up delay-100 ls-tight">
            Des Fonctionnalités <br>
            <span class="text-gradient">Qui Font La Différence</span>
        </h1>
        <p class="lead text-muted mx-auto animate-up delay-200 opacity-75" style="max-width: 700px; font-size: 1.25rem;">
            Ne vous contentez pas de créer des quiz. Créez des expériences d'apprentissage inoubliables avec notre suite d'outils avancée.
        </p>
    </div>
</section>

<!-- Detailed Features -->
<section class="py-5" id="details">
    <div class="container">
        
        <!-- Feature 1: Quiz Builder -->
        <div class="row align-items-center mb-5 gx-5">
            <div class="col-lg-6 mb-4 mb-lg-0 animate-up delay-100 position-relative">
                <div class="position-absolute top-0 start-0 w-100 h-100 bg-primary opacity-10 rounded-5" style="transform: rotate(-3deg) scale(0.95);"></div>
                <img src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80" class="img-fluid rounded-5 shadow-lg position-relative z-1 hover-scale" alt="Quiz Builder">
                
                <!-- Floating Badge -->
                <div class="position-absolute bottom-0 end-0 mb-4 me-n3 bg-white p-3 rounded-4 shadow-lg animate-up delay-300 z-2" style="max-width: 200px;">
                    <div class="d-flex align-items-center gap-3">
                        <div class="bg-success text-white rounded-circle p-2"><i class="fas fa-check"></i></div>
                        <div>
                            <small class="text-muted d-block uppercase fw-bold" style="font-size: 0.7rem;">Status</small>
                            <span class="fw-bold text-dark">Prêt à l'emploi</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 animate-up delay-200">
                <div class="p-5 bg-white rounded-5 shadow-sm border position-relative overflow-hidden group-hover-border">
                    <div class="position-absolute top-0 end-0 bg-primary opacity-10 rounded-circle" style="width: 200px; height: 200px; transform: translate(30%, -30%);"></div>
                    
                    <div class="d-inline-flex align-items-center justify-content-center bg-primary bg-opacity-10 text-primary rounded-4 p-3 mb-4">
                        <i class="fas fa-layer-group fa-2x"></i>
                    </div>
                    <h2 class="fw-bold mb-3 ls-tight">Éditeur Intuitif & <span class="text-primary">Puissant</span></h2>
                    <p class="text-muted lead mb-4 opacity-75">Créez des évaluations complexes sans écrire une seule ligne de code. Notre interface glisser-déposer est conçue pour les enseignants modernes.</p>
                    
                    <div class="d-flex flex-column gap-3">
                        <div class="d-flex align-items-start gap-3">
                            <i class="fas fa-check-circle text-primary mt-1"></i>
                            <div>
                                <h6 class="fw-bold mb-1">Support Multimédia</h6>
                                <p class="small text-muted mb-0">Intégrez images, vidéos et audio directement dans vos questions.</p>
                            </div>
                        </div>
                        <div class="d-flex align-items-start gap-3">
                            <i class="fas fa-clock text-primary mt-1"></i>
                            <div>
                                <h6 class="fw-bold mb-1">Contrôle Total</h6>
                                <p class="small text-muted mb-0">Limites de temps, tentatives multiples et feedback instantané.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Feature 2: Analytics -->
        <div class="row align-items-center mt-5 py-5 gx-5">
            <div class="col-lg-6 order-2 order-lg-1 animate-up delay-200">
                <div class="p-5 bg-white rounded-5 shadow-sm border position-relative overflow-hidden">
                    <div class="position-absolute bottom-0 start-0 bg-warning opacity-10 rounded-circle" style="width: 200px; height: 200px; transform: translate(-30%, 30%);"></div>
                    
                    <div class="d-inline-flex align-items-center justify-content-center bg-warning bg-opacity-10 text-warning rounded-4 p-3 mb-4">
                        <i class="fas fa-chart-pie fa-2x"></i>
                    </div>
                    <h2 class="fw-bold mb-3 ls-tight">Analytiques en <span class="text-warning">Temps Réel</span></h2>
                    <p class="text-muted lead mb-4 opacity-75">Transformez les données en actions. Suivez la progression de chaque apprenant avec des graphiques détaillés.</p>
                    
                    <ul class="list-unstyled d-flex flex-wrap gap-2 mb-4">
                        <li class="badge bg-light text-dark border px-3 py-2 rounded-pill"><i class="fas fa-file-csv me-2 text-muted"></i> Export CSV</li>
                        <li class="badge bg-light text-dark border px-3 py-2 rounded-pill"><i class="fas fa-file-pdf me-2 text-muted"></i> Rapports PDF</li>
                        <li class="badge bg-light text-dark border px-3 py-2 rounded-pill"><i class="fas fa-trophy me-2 text-muted"></i> Classements</li>
                    </ul>
                    
                    <a href="#" class="text-decoration-none fw-bold text-warning hover-scale d-inline-block">Voir un exemple de rapport <i class="fas fa-arrow-right ms-2"></i></a>
                </div>
            </div>
            <div class="col-lg-6 offset-lg-0 order-1 order-lg-2 mb-5 mb-lg-0 animate-up delay-100 position-relative">
                 <div class="position-absolute top-0 end-0 w-100 h-100 bg-warning opacity-10 rounded-5" style="transform: rotate(3deg) scale(0.95);"></div>
                 <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80" class="img-fluid rounded-5 shadow-lg position-relative z-1 hover-scale" alt="Analytics">
                 
                 <!-- Decor Card -->
                 <div class="card border-0 shadow-lg position-absolute top-0 start-0 m-4 p-3 rounded-4 animate-up delay-300 z-2" style="width: 180px;">
                    <span class="text-muted small fw-bold text-uppercase">Performance</span>
                    <div class="d-flex align-items-end gap-1 mt-2" style="height: 40px;">
                        <div class="bg-warning opacity-50 w-100 rounded-top" style="height: 40%"></div>
                        <div class="bg-warning opacity-75 w-100 rounded-top" style="height: 60%"></div>
                        <div class="bg-warning w-100 rounded-top" style="height: 85%"></div>
                        <div class="bg-warning opacity-50 w-100 rounded-top" style="height: 50%"></div>
                    </div>
                 </div>
            </div>
        </div>
        
        <!-- Extra Grid Section -->
        <div class="row g-4 mt-5">
            <div class="col-12 text-center mb-4">
                 <a href="pricing.php" class="badge bg-primary bg-opacity-10 text-primary border px-3 py-2 rounded-pill text-decoration-none hover-scale">Plus de possibilités <i class="fas fa-arrow-right ms-1"></i></a>
                 <h3 class="fw-bold mt-3">Tout est inclus</h3>
            </div>
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm rounded-4 hover-scale text-center p-4">
                    <div class="mx-auto bg-light rounded-circle d-flex align-items-center justify-content-center mb-3" style="width: 50px; height: 50px;"><i class="fas fa-lock text-dark"></i></div>
                    <h5 class="fw-bold">Sécurité Avancée</h5>
                    <p class="text-muted small">Vos données et celles de vos étudiants sont cryptées et protégées.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm rounded-4 hover-scale text-center p-4">
                    <div class="mx-auto bg-light rounded-circle d-flex align-items-center justify-content-center mb-3" style="width: 50px; height: 50px;"><i class="fas fa-mobile-alt text-dark"></i></div>
                    <h5 class="fw-bold">100% Mobile</h5>
                    <p class="text-muted small">L'interface s'adapte parfaitement à tous les écrans, du smartphone à la tablette.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm rounded-4 hover-scale text-center p-4">
                    <div class="mx-auto bg-light rounded-circle d-flex align-items-center justify-content-center mb-3" style="width: 50px; height: 50px;"><i class="fas fa-award text-dark"></i></div>
                    <h5 class="fw-bold">Certificats</h5>
                    <p class="text-muted small">Générez automatiquement des certificats de réussite personnalisés.</p>
                </div>
            </div>
        </div>

    </div>
</section>

<!-- CTA -->
<section class="py-5 bg-dark text-white text-center position-relative overflow-hidden">
    <div class="position-absolute top-0 start-0 w-100 h-100 opacity-10" style="background: url('https://www.transparenttextures.com/patterns/cubes.png');"></div>
    <div class="container position-relative py-5">
        <h2 class="display-4 fw-bold mb-4">Prêt à passer au niveau supérieur ?</h2>
        <p class="lead opacity-75 mb-5 mx-auto" style="max-width: 600px;">L'inscription est gratuite et ne prend que quelques secondes.</p>
        <a href="../auth/register.php" class="btn btn-primary btn-lg px-5 py-3 shadow hover-scale">Créer un compte maintenant</a>
    </div>
</section>

<?php require_once '../includes/footer.php'; ?>
