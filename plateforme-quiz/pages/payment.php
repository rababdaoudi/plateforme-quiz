<?php
require_once '../config/db.php';
require_once '../includes/header.php';

// redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card border-0 shadow-lg rounded-4">
                <div class="card-header bg-gradient-primary text-white p-4 rounded-top-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <h4 class="mb-0 fw-bold"><i class="fas fa-credit-card me-2"></i> Paiement Sécurisé</h4>
                    <p class="mb-0 small opacity-75">Abonnement Pro - 15€/mois</p>
                </div>
                <div class="card-body p-4">
                    <form action="process_payment.php" method="POST" id="paymentForm">
                        <div class="mb-4">
                            <label class="form-label fw-bold text-muted small text-uppercase">Titulaire de la carte</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fas fa-user text-muted"></i></span>
                                <input type="text" class="form-control bg-light border-start-0 ps-0" placeholder="Nom Prénom" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold text-muted small text-uppercase">Numéro de carte</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fas fa-lock text-muted"></i></span>
                                <input type="text" class="form-control bg-light border-start-0 ps-0" placeholder="0000 0000 0000 0000" maxlength="19" required>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-6">
                                <label class="form-label fw-bold text-muted small text-uppercase">Expiration</label>
                                <input type="text" class="form-control bg-light" placeholder="MM/AA" maxlength="5" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label fw-bold text-muted small text-uppercase">CVC</label>
                                <div class="input-group">
                                    <input type="text" class="form-control bg-light border-end-0" placeholder="123" maxlength="3" required>
                                    <span class="input-group-text bg-light border-start-0"><i class="fas fa-question-circle text-muted"></i></span>
                                </div>
                            </div>
                        </div>

                        <div class="alert alert-info d-flex align-items-center small">
                            <i class="fas fa-shield-alt me-2 fs-5"></i>
                            <div>Paiement sécurisé par simulation (Aucun débit réel).</div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 py-3 rounded-pill fw-bold shadow-sm hover-scale transition-all">
                            Payer 15.00€
                        </button>
                    </form>
                </div>
            </div>
            
            <div class="text-center mt-4">
                <a href="pricing.php" class="text-muted small text-decoration-none"><i class="fas fa-arrow-left me-1"></i> Annuler et retour</a>
            </div>
        </div>
    </div>
</div>

<script>
    // Simple mock validation/formatting
    document.querySelector('form').addEventListener('submit', function(e) {
        e.preventDefault();
        const btn = this.querySelector('button[type="submit"]');
        btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Traitement...';
        btn.disabled = true;
        
        setTimeout(() => {
            this.submit();
        }, 1500);
    });
</script>

<?php require_once '../includes/footer.php'; ?>
