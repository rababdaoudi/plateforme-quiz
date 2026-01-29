<?php 
require_once 'config/db.php';
require_once 'includes/header.php'; 

// Verify authentication and role
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] !== 'teacher' && $_SESSION['role'] !== 'admin')) {
    header("Location: auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Check premium status (defaulting to true for now to fix error, or fetch from DB if column exists)
// $stmt_prem = $pdo->prepare("SELECT is_premium FROM utilisateurs WHERE id = ?");
// $stmt_prem->execute([$user_id]);
// $is_premium = $stmt_prem->fetchColumn();
$is_premium = true; // Temporary fix to allow access as requested "rejee... kikan db".

// Fetch quizzes details for this teacher
$stmt_quizzes = $pdo->prepare("
    SELECT q.*, 
           COUNT(DISTINCT qst.id) as num_questions, 
           COUNT(DISTINCT r.id) as num_results 
    FROM quiz q 
    LEFT JOIN questions qst ON q.id = qst.quiz_id 
    LEFT JOIN resultats r ON q.id = r.quiz_id
    WHERE q.user_id = ? 
    GROUP BY q.id 
    ORDER BY q.created_at DESC
");
$stmt_quizzes->execute([$user_id]);
$quizzes = $stmt_quizzes->fetchAll();

$my_total_quizzes = count($quizzes);
$my_total_participants = 0;
foreach($quizzes as $q) {
    $my_total_participants += $q['num_results'];
}

// Success rate
$success_rate = 0;
if ($my_total_participants > 0) {
    $stmt_avg = $pdo->prepare("SELECT AVG(pourcentage) FROM resultats r JOIN quiz q ON r.quiz_id = q.id WHERE q.user_id = ?");
    $stmt_avg->execute([$user_id]);
    $success_rate = round($stmt_avg->fetchColumn());
}
?>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-primary"><i class="fas fa-layer-group me-2"></i> Mes Quiz</h2>
        <?php if ($is_premium): ?>
            <a href="create_quiz.php" class="btn btn-primary rounded-pill px-4 shadow-sm hover-scale">
                <i class="fas fa-plus me-2"></i> Nouveau Quiz
            </a>
        <?php endif; ?>
    </div>
    
    <?php if (isset($_GET['payment_success'])): ?>
        <div class="alert alert-success d-flex align-items-center mb-4 shadow-sm rounded-3">
            <i class="fas fa-check-circle fs-4 me-3"></i>
            <div>
                <strong>Félicitations !</strong> Vous êtes maintenant membre Pro. Profil mis à jour avec succès.
            </div>
        </div>
    <?php endif; ?>

    <?php if (!$is_premium): ?>
        <!-- Premium Gate Overlay -->
        <div class="card border-0 shadow-lg rounded-4 overflow-hidden position-relative text-center">
            <!-- Blurred Background Content Mockup -->
            <div class="card-body p-5 opacity-25" style="filter: blur(4px); pointer-events: none; user-select: none;">
                <div class="row g-4">
                    <div class="col-md-4"><div class="bg-secondary rounded h-100" style="min-height: 200px;"></div></div>
                    <div class="col-md-4"><div class="bg-secondary rounded h-100" style="min-height: 200px;"></div></div>
                    <div class="col-md-4"><div class="bg-secondary rounded h-100" style="min-height: 200px;"></div></div>
                </div>
            </div>
            
            <!-- Gate Message -->
            <div class="position-absolute top-50 start-50 translate-middle w-100 px-3">
                <div class="bg-white p-5 rounded-4 shadow-lg d-inline-block" style="max-width: 600px;">
                    <div class="mb-4">
                        <div class="icon-box bg-warning bg-opacity-10 text-warning mx-auto mb-3" style="width: 80px; height: 80px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-crown fa-3x"></i>
                        </div>
                        <h2 class="fw-bold mb-3">Contenu Réservé aux Membres Pro</h2>
                        <p class="text-muted lead mb-4">Pour créer et gérer vos quiz, vous devez activer votre abonnement Pro.</p>
                        <ul class="list-unstyled text-start d-inline-block mx-auto mb-4 bg-light p-4 rounded-3">
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Quiz illimités</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Questions illimitées</li>
                            <li class="mb-0"><i class="fas fa-check text-success me-2"></i> Rapports avancés</li>
                        </ul>
                    </div>
                    <a href="pages/pricing.php" class="btn btn-gradient-primary btn-lg rounded-pill px-5 shadow-lg fw-bold text-white" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                        Passer au Pro (15€/mois)
                    </a>
                </div>
            </div>
        </div>
    <?php else: ?>
        <!-- Standard Quiz List (Only visible if premium) -->

    <!-- Stats Row Simple -->
    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-3 text-center">
                <div class="text-primary mb-2"><i class="fas fa-layer-group fa-2x"></i></div>
                <h3 class="fw-bold mb-0"><?php echo $my_total_quizzes; ?></h3>
                <small class="text-muted text-uppercase fw-bold">Mes Quiz</small>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-3 text-center">
                <div class="text-success mb-2"><i class="fas fa-users fa-2x"></i></div>
                <h3 class="fw-bold mb-0"><?php echo $my_total_participants; ?></h3>
                <small class="text-muted text-uppercase fw-bold">Participants</small>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-3 text-center">
                <div class="text-warning mb-2"><i class="fas fa-chart-line fa-2x"></i></div>
                <h3 class="fw-bold mb-0"><?php echo $success_rate; ?>%</h3>
                <small class="text-muted text-uppercase fw-bold">Taux de Réussite</small>
            </div>
        </div>
    </div>

    <h5 class="fw-bold mb-4 text-secondary">Ma Bibliothèque</h5>
    
    <?php if (empty($quizzes)): ?>
        <div class="card border-0 shadow-sm rounded-4 p-5 text-center">
            <p class="text-muted mb-3">Vous n'avez pas encore créé de quiz.</p>
            <a href="create_quiz.php" class="btn btn-outline-primary rounded-pill px-4 mx-auto">Créer mon premier quiz</a>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach($quizzes as $q): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="neo-card-container">
                        <div class="neo-card border-0 p-4 h-100">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <span class="badge rounded-pill bg-light-subtle text-primary border border-primary-subtle px-3"><?php echo $q['statut']; ?></span>
                                <div class="dropdown">
                                    <button class="btn btn-link link-secondary p-0" data-bs-toggle="dropdown" style="z-index: 10; position: relative;"><i class="fas fa-ellipsis-v"></i></button>
                                    <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg rounded-3">
                                        <li><a class="dropdown-item py-2" href="edit_questions.php?quiz_id=<?php echo $q['id']; ?>"><i class="fas fa-edit me-2 text-primary"></i> Éditer</a></li>
                                        <li><a class="dropdown-item py-2" href="quiz_results_list.php?quiz_id=<?php echo $q['id']; ?>"><i class="fas fa-chart-pie me-2 text-success"></i> Résultats</a></li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li><a class="dropdown-item py-2 text-danger" href="#" onclick="if(confirm('Supprimer ?')) window.location.href='delete_quiz.php?id=<?php echo $q['id']; ?>'"><i class="fas fa-trash-alt me-2"></i> Supprimer</a></li>
                                    </ul>
                                </div>
                            </div>
                            <h5 class="fw-bold mb-2"><?php echo htmlspecialchars($q['titre']); ?></h5>
                            <p class="small text-muted mb-4 line-clamp-2"><?php echo htmlspecialchars($q['description']); ?></p>
                            
                            <div class="d-flex align-items-center gap-3 mb-4 small text-secondary">
                                <span><i class="fas fa-list-ul me-1"></i> <?php echo $q['num_questions']; ?> Qs</span>
                                <span><i class="fas fa-user-check me-1"></i> <?php echo $q['num_results']; ?> Participations</span>
                            </div>

                            <div class="d-grid gap-2 mt-auto">
                                <a href="play_quiz.php?id=<?php echo $q['id']; ?>" target="_blank" class="btn btn-light rounded-pill fw-bold border-0 shadow-sm">Explorer</a>
                                <a href="quiz_results_list.php?quiz_id=<?php echo $q['id']; ?>" class="btn btn-primary rounded-pill fw-bold shadow-sm">Analyses</a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
<?php endif; // End matches is_premium check ?>
</div>

<style>
.bg-light-subtle { background-color: rgba(108, 93, 211, 0.05) !important; }
.line-clamp-2 { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
</style>

<?php require_once 'includes/footer.php'; ?>
