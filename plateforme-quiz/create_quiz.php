<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre = trim($_POST['titre']);
    $description = trim($_POST['description']);
    $temps_limite = !empty($_POST['temps_limite']) ? (int)$_POST['temps_limite'] : NULL;
    $statut = $_POST['statut'] ?? 'brouillon';
    
    if (empty($titre)) {
        $error = "Le titre est obligatoire.";
    } else {
        // Anti-Duplicate Check: Check if a quiz with same title was created by this user in last minute
        $chk = $pdo->prepare("SELECT id FROM quiz WHERE user_id = ? AND titre = ? AND created_at > (NOW() - INTERVAL 1 MINUTE)");
        $chk->execute([$_SESSION['user_id'], $titre]);
        $existing = $chk->fetch();

        if ($existing) {
            // Already created, assume double click and redirect to existing
            header("Location: edit_questions.php?quiz_id=" . $existing['id']);
            exit();
        }

        $melanger_questions = isset($_POST['melanger_questions']) ? 1 : 0;
        $is_paid = isset($_POST['is_paid']) ? 1 : 0;
        $feedback_mode = $_POST['feedback_mode'] ?? 'differe';
        $seuil_certificat = (int)$_POST['seuil_certificat'];

        $sql = "INSERT INTO quiz (user_id, titre, description, temps_limite, statut, melanger_questions, feedback_mode, seuil_certificat, is_paid) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        if ($stmt->execute([$_SESSION['user_id'], $titre, $description, $temps_limite, $statut, $melanger_questions, $feedback_mode, $seuil_certificat, $is_paid])) {
            $quiz_id = $pdo->lastInsertId();
            header("Location: edit_questions.php?quiz_id=" . $quiz_id);
            exit();
        } else {
            $error = "Erreur lors de la création du quiz.";
        }
    }
}
require_once 'includes/header.php'; 
?>

<div class="container py-5">
    
    <div class="mb-4">
        <?php 
            $back_url = "dashboard.php";
            if ($_SESSION['role'] === 'teacher') $back_url = "teacher-quizzes.php";
            if ($_SESSION['role'] === 'user') $back_url = "student-dashboard.php";
        ?>
        <a href="<?php echo $back_url; ?>" class="text-decoration-none text-muted hover-primary transition-all">
            <i class="fas fa-arrow-left me-2"></i> Retour à ma bibliothèque
        </a>
    </div>

    <div class="d-flex align-items-center justify-content-between border-bottom pb-4 mb-5">
        <div>
            <h2 class="fw-800 text-gradient mb-1">Créer un nouveau quiz</h2>
            <p class="text-muted mb-0">Définissez les paramètres de base de votre évaluation.</p>
        </div>
        <div class="text-end">
            <span class="badge rounded-pill bg-primary bg-opacity-10 text-primary border border-primary-subtle px-3 py-2">Étape 1/2 : Configuration</span>
        </div>
    </div>

    <?php if($error): ?>
        <div class="alert alert-danger border-0 shadow-sm rounded-4 d-flex align-items-center mb-4" role="alert">
            <i class="fas fa-exclamation-triangle me-3 fa-lg"></i> 
            <div><?php echo htmlspecialchars($error); ?></div>
        </div>
    <?php endif; ?>

    <div class="neo-card-container mx-auto" style="max-width: 850px;">
        <div class="neo-card border-0 p-4 p-md-5">
            <form action="" method="POST" onsubmit="this.querySelector('button[type=submit]').disabled = true; this.querySelector('button[type=submit]').innerHTML = 'Création...';">
                
                <div class="mb-4">
                    <label for="titre" class="form-label fw-bold text-dark">Titre du Quiz <span class="text-danger">*</span></label>
                    <input type="text" id="titre" name="titre" class="form-control form-control-lg rounded-3 border-light-subtle shadow-sm" required placeholder="Ex: Mathématiques - Chapitre 1">
                </div>

                <div class="mb-4">
                    <label for="description" class="form-label fw-bold text-dark">Description</label>
                    <textarea id="description" name="description" class="form-control rounded-3 border-light-subtle shadow-sm" rows="3" placeholder="De quoi parle ce quiz ? (Optionnel)"></textarea>
                </div>

                <div class="row g-4 mb-5">
                    <div class="col-md-6">
                        <label for="temps_limite" class="form-label fw-bold text-dark">Temps limite (minutes)</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-light-subtle"><i class="fas fa-clock text-primary"></i></span>
                            <input type="number" id="temps_limite" name="temps_limite" class="form-control rounded-end-3 border-light-subtle shadow-sm" placeholder="Illimité si vide">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label for="statut" class="form-label fw-bold text-dark">Visibilité</label>
                        <select id="statut" name="statut" class="form-select rounded-3 border-light-subtle shadow-sm">
                            <option value="brouillon">Brouillon (Caché)</option>
                            <option value="public">Public (Visible par tous)</option>
                            <option value="prive">Privé (Accès restreint)</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                         <label class="form-label fw-bold text-dark">Type</label>
                         <div class="form-check form-switch mt-2">
                            <input class="form-check-input" type="checkbox" id="is_paid" name="is_paid" value="1">
                            <label class="form-check-label" for="is_paid">Payant</label>
                         </div>
                    </div>
                </div>

                <!-- Advanced Options Section -->
                <div class="p-4 rounded-4 bg-light bg-opacity-50 border border-light-subtle mb-5">
                    <h5 class="fw-bold mb-4 d-flex align-items-center text-primary">
                        <span class="icon-box blue me-3" style="width:35px; height:35px; margin-bottom:0;"><i class="fas fa-magic" style="font-size:0.9rem;"></i></span>
                        Paramètres Avancés
                    </h5>
                    
                    <div class="form-check form-switch mb-4">
                        <input class="form-check-input" type="checkbox" id="melanger_questions" name="melanger_questions" value="1" style="transform: scale(1.1);">
                        <label class="form-check-label ms-2 fw-medium" for="melanger_questions">Mélanger les questions aléatoirement</label>
                    </div>

                    <div class="row g-4">
                        <div class="col-md-6">
                            <label for="feedback_mode" class="form-label fw-bold small text-muted text-uppercase">Mode de Feedback</label>
                            <select id="feedback_mode" name="feedback_mode" class="form-select rounded-3 border-light-subtle">
                                <option value="differe">Différé (Fin du quiz)</option>
                                <option value="immediat">Immédiat (Après chaque question)</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="seuil_certificat" class="form-label fw-bold small text-muted text-uppercase">Réussite (%)</label>
                            <div class="input-group">
                                <input type="number" id="seuil_certificat" name="seuil_certificat" class="form-control border-light-subtle" value="70" min="0" max="100">
                                <span class="input-group-text bg-white border-light-subtle">%</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
                    <a href="<?php echo $back_url; ?>" class="btn btn-link text-decoration-none text-muted fw-bold order-2 order-md-1">
                        Annuler
                    </a>
                    <button type="submit" class="btn btn-primary btn-lg px-5 rounded-pill shadow-lg hover-lift order-1 order-md-2 w-100 w-md-auto">
                        Suivant : Ajouter Questions <i class="fas fa-arrow-right ms-2"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
