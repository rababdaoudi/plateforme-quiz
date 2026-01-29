<?php require_once '../includes/header.php'; ?>

<section class="py-5 bg-light">
    <div class="container py-5">
        <div class="text-center mb-5">
            <h1 class="display-4 fw-bold mb-3 text-gradient">Plans et Tarifs</h1>
            <p class="lead text-muted">Choisissez la solution adaptée à vos besoins.</p>
        </div>

        <div class="row g-4 align-items-center">
            
            <!-- Free Plan -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm h-100 p-4 rounded-4 hover-scale">
                    <div class="card-body">
                        <h3 class="h4 fw-bold mb-3">Gratuit</h3>
                        <div class="display-4 fw-bold mb-2">0€ <span class="fs-6 fw-normal text-muted">/mois</span></div>
                        <p class="text-muted mb-4">Pour découvrir la plateforme.</p>
                        <a href="../auth/register.php" class="btn btn-outline-primary w-100 rounded-pill py-2 mb-4">S'inscrire</a>
                        <ul class="list-unstyled mb-0 d-grid gap-3">
                            <li class="d-flex align-items-center"><i class="fas fa-check text-success me-3"></i> Jusqu'à 10 quiz</li>
                            <li class="d-flex align-items-center"><i class="fas fa-check text-success me-3"></i> 20 questions par quiz</li>
                            <li class="d-flex align-items-center"><i class="fas fa-check text-success me-3"></i> Rapports basiques</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Pro Plan -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-lg h-100 p-4 rounded-4 position-relative overflow-hidden transform-perspective" style="z-index: 1;">
                    <!-- Badge -->
                    <div class="position-absolute top-0 end-0 mt-3 me-3">
                         <span class="badge bg-primary rounded-pill px-3 py-2 shadow-sm text-uppercase ls-1">Populaire</span>
                    </div>

                    <div class="card-body">
                        <h3 class="h4 fw-bold mb-3 text-primary">Pro</h3>
                        <div class="display-4 fw-bold mb-2 text-dark">15€ <span class="fs-6 fw-normal text-muted">/mois</span></div>
                        <p class="text-muted mb-4">Pour les enseignants actifs.</p>
                        <a href="payment.php" class="btn btn-primary w-100 rounded-pill py-2 mb-4 shadow-sm">Choisir Pro</a>
                        <ul class="list-unstyled mb-0 d-grid gap-3">
                            <li class="d-flex align-items-center"><i class="fas fa-check text-success me-3"></i> Quiz illimités</li>
                            <li class="d-flex align-items-center"><i class="fas fa-check text-success me-3"></i> Questions illimitées</li>
                            <li class="d-flex align-items-center"><i class="fas fa-check text-success me-3"></i> Rapports détaillés</li>
                            <li class="d-flex align-items-center"><i class="fas fa-check text-success me-3"></i> Export PDF</li>
                        </ul>
                    </div>
                    <!-- Decorative border bottom -->
                    <div class="position-absolute bottom-0 start-0 w-100" style="height: 6px; background: var(--primary-gradient);"></div>
                </div>
            </div>

            <!-- Enterprise Plan -->
            <div class="col-lg-4">
                 <div class="card border-0 shadow-sm h-100 p-4 rounded-4 hover-scale">
                    <div class="card-body">
                        <h3 class="h4 fw-bold mb-3">Institution</h3>
                        <div class="display-4 fw-bold mb-2">Premium</div>
                        <p class="text-muted mb-4">Pour les écoles et entreprises.</p>
                        <a href="mailto:contact@flexireplica.com" class="btn btn-outline-primary w-100 rounded-pill py-2 mb-4">Nous contacter</a>
                        <ul class="list-unstyled mb-0 d-grid gap-3">
                            <li class="d-flex align-items-center"><i class="fas fa-check text-success me-3"></i> Tout du plan Pro</li>
                            <li class="d-flex align-items-center"><i class="fas fa-check text-success me-3"></i> Gestion multi-utilisateurs</li>
                            <li class="d-flex align-items-center"><i class="fas fa-check text-success me-3"></i> API Access</li>
                            <li class="d-flex align-items-center"><i class="fas fa-check text-success me-3"></i> Support dédié</li>
                        </ul>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<?php require_once '../includes/footer.php'; ?>
