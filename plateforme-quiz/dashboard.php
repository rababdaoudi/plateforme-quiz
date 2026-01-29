<?php 
require_once 'config/db.php';
require_once 'includes/header.php'; 

// Verify authentication and role
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    if (isset($_SESSION['role']) && $_SESSION['role'] === 'teacher') {
        header("Location: teacher-quizzes.php");
    } elseif (isset($_SESSION['role']) && $_SESSION['role'] === 'user') {
        header("Location: student-dashboard.php");
    } else {
        header("Location: auth/login.php");
    }
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch stats for this teacher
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

// Global Stats (Visible to teachers/admins)
$total_users = $pdo->query("SELECT COUNT(*) FROM utilisateurs")->fetchColumn();
$total_all_quizzes = $pdo->query("SELECT COUNT(*) FROM quiz")->fetchColumn();
$total_participants = $pdo->query("SELECT COUNT(*) FROM resultats")->fetchColumn();

// Global Recent Results (All quizzes across the platform)
$stmt_recent = $pdo->prepare("
    SELECT r.*, q.titre as quiz_titre,
           (SELECT COUNT(*) FROM questions WHERE quiz_id = q.id) as total_questions
    FROM resultats r 
    JOIN quiz q ON r.quiz_id = q.id 
    ORDER BY r.date_passage DESC 
    LIMIT 10
");
$stmt_recent->execute();
$stmt_recent->execute();
$recent_results = $stmt_recent->fetchAll();

// Fetch ALL results for global export (Admin/Teacher Report)
$stmt_all = $pdo->prepare("
    SELECT r.*, q.titre as quiz_titre, u.username, u.email as user_email
    FROM resultats r 
    JOIN quiz q ON r.quiz_id = q.id 
    LEFT JOIN utilisateurs u ON r.utilisateur_id = u.id
    ORDER BY r.date_passage DESC
");
$stmt_all->execute();
$all_results_export = $stmt_all->fetchAll();

// Fetch ALL quizzes for global export (Admin Report) - regardless of creator
$stmt_all_quizzes_export = $pdo->query("
    SELECT q.*, 
           COUNT(DISTINCT qst.id) as num_questions, 
           COUNT(DISTINCT r.id) as num_results,
           u.username as author_name
    FROM quiz q 
    LEFT JOIN questions qst ON q.id = qst.quiz_id 
    LEFT JOIN resultats r ON q.id = r.quiz_id
    LEFT JOIN utilisateurs u ON q.user_id = u.id
    GROUP BY q.id 
    ORDER BY q.created_at DESC
");
$all_quizzes_export = $stmt_all_quizzes_export->fetchAll();

$my_total_quizzes = count($quizzes);
$my_total_participants = 0;
foreach($quizzes as $q) {
    $my_total_participants += $q['num_results'];
}
?>

<style>
    :root {
        --glass-bg: rgba(255, 255, 255, 0.85);
        --purple-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
    .stats-card {
        border: none;
        border-radius: 20px;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        overflow: hidden;
    }
    .stats-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.1) !important;
    }
    .icon-box {
        width: 60px;
        height: 60px;
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
    }
    .quiz-card {
        border-radius: 20px;
        border: none;
        transition: all 0.3s ease;
    }
    .quiz-card:hover {
        transform: scale(1.02);
        box-shadow: 0 10px 25px rgba(0,0,0,0.08) !important;
    }
    .status-badge {
        padding: 5px 12px;
        border-radius: 50px;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
    }
    .table-responsive {
        border-radius: 15px;
        overflow: hidden;
    }
    .premium-header {
        background: var(--primary-gradient);
        border-radius: 0 0 40px 40px;
    }
</style>

<div class="dashboard-page bg-light bg-opacity-10" style="min-height: 100vh;">
    <!-- Premium Admin Header -->
    <div class="premium-header pb-5 shadow-sm">
        <div class="container py-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-4">
                <div>
                    <span class="badge rounded-pill bg-white text-primary px-3 py-2 mb-3 shadow-sm">
                        <i class="fas fa-shield-alt me-2"></i> Panneau d'Administration
                    </span>
                    <h1 class="display-6 fw-800 text-white mb-1">Bonjour, <?php echo htmlspecialchars($_SESSION['username']); ?> 👋</h1>
                    <p class="text-white opacity-75 mb-0">Voici le résumé de l'activité sur votre plateforme.</p>
                </div>
                <div class="d-flex gap-2">
                    <button onclick="exportAllResults()" class="btn btn-white bg-white text-primary fw-bold rounded-pill px-4 shadow-lg hover-lift">
                        <i class="fas fa-file-export me-2"></i> Rapport Global
                    </button>
                    <a href="create_quiz.php" class="btn btn-white bg-white text-primary fw-bold rounded-pill px-4 shadow-lg hover-lift">
                        <i class="fas fa-plus me-2"></i> Créer un Quiz
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="container" style="margin-top: -50px;">
        <!-- Stats Row with Neo Effects -->
        <div class="row g-4 mb-5">
            <div class="col-xl-3 col-md-6">
                <div class="neo-card-container">
                    <div class="neo-card border-0 p-4">
                        <div class="d-flex align-items-center gap-3">
                            <div class="icon-box purple" style="margin-bottom:0; width:50px; height:50px;">
                                <i class="fas fa-users" style="font-size:1.2rem;"></i>
                            </div>
                            <div>
                                <h6 class="text-muted small fw-bold text-uppercase mb-1" style="letter-spacing: 0.5px;">Utilisateurs</h6>
                                <h3 class="fw-800 mb-0"><?php echo number_format($total_users); ?></h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="neo-card-container">
                    <div class="neo-card border-0 p-4">
                        <div class="d-flex align-items-center gap-3">
                            <div class="icon-box blue" style="margin-bottom:0; width:50px; height:50px; background: rgba(56, 189, 248, 0.1); color: #0ea5e9;">
                                <i class="fas fa-clipboard-list" style="font-size:1.2rem;"></i>
                            </div>
                            <div>
                                <h6 class="text-muted small fw-bold text-uppercase mb-1" style="letter-spacing: 0.5px;">Total Quiz</h6>
                                <h3 class="fw-800 mb-0"><?php echo $total_all_quizzes; ?></h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="neo-card-container">
                    <div class="neo-card border-0 p-4">
                        <div class="d-flex align-items-center gap-3">
                            <div class="icon-box bg-success bg-opacity-10 text-success" style="margin-bottom:0; width:50px; height:50px;">
                                <i class="fas fa-check-double" style="font-size:1.2rem;"></i>
                            </div>
                            <div>
                                <h6 class="text-muted small fw-bold text-uppercase mb-1" style="letter-spacing: 0.5px;">Passages</h6>
                                <h3 class="fw-800 mb-0"><?php echo number_format($total_participants); ?></h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="neo-card-container">
                    <div class="neo-card border-0 p-4">
                        <div class="d-flex align-items-center gap-3">
                            <div class="icon-box bg-warning bg-opacity-10 text-warning" style="margin-bottom:0; width:50px; height:50px;">
                                <i class="fas fa-rocket" style="font-size:1.2rem;"></i>
                            </div>
                            <div>
                                <h6 class="text-muted small fw-bold text-uppercase mb-1" style="letter-spacing: 0.5px;">Mes Quiz</h6>
                                <h3 class="fw-800 mb-0"><?php echo $my_total_quizzes; ?></h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-5">
            <!-- Left: My Content Management -->
            <div class="col-lg-7 col-xl-8">
                <div class="section-header d-flex align-items-center justify-content-between mb-4">
                    <h4 class="fw-800 mb-0"><i class="fas fa-layer-group text-primary me-2"></i> Vos Créations Récentes</h4>
                    <a href="teacher-quizzes.php" class="btn btn-sm btn-light rounded-pill px-3 fw-bold">Gérer tout</a>
                </div>

                <?php if (empty($quizzes)): ?>
                    <div class="card border-0 shadow-sm rounded-4 text-center p-5 bg-white">
                        <div class="icon-box mx-auto mb-3" style="width:80px; height:80px;">
                            <i class="fas fa-plus fa-2x"></i>
                        </div>
                        <h5 class="fw-bold">Prêt à commencer ?</h5>
                        <p class="text-muted mb-4">Créez votre premier quiz pour dynamiser votre plateforme.</p>
                        <a href="create_quiz.php" class="btn btn-primary rounded-pill px-5">Lancer le créateur</a>
                    </div>
                <?php else: ?>
                    <div class="row g-4">
                        <?php foreach(array_slice($quizzes, 0, 4) as $quiz): ?>
                            <div class="col-md-6">
                                <div class="card border-0 shadow-sm rounded-4 h-100 transition-all hover-lift border-hover-primary bg-white">
                                    <div class="card-body p-4 d-flex flex-column">
                                        <div class="mb-3">
                                            <span class="badge rounded-pill bg-light text-primary small px-3"><?php echo ucfirst($quiz['statut']); ?></span>
                                        </div>
                                        <h5 class="fw-bold mb-2"><?php echo htmlspecialchars($quiz['titre']); ?></h5>
                                        <div class="d-flex gap-3 text-muted small mt-2 mb-4">
                                            <span title="Questions"><i class="fas fa-tasks me-1 text-primary"></i> <?php echo $quiz['num_questions']; ?></span>
                                            <span title="Participations"><i class="fas fa-users me-1 text-success"></i> <?php echo $quiz['num_results']; ?></span>
                                        </div>
                                        <div class="d-flex gap-2 mt-auto border-top pt-3">
                                            <a href="edit_questions.php?quiz_id=<?php echo $quiz['id']; ?>" class="btn btn-sm btn-light-primary rounded-pill flex-fill fw-bold">Éditer</a>
                                            <a href="quiz_results_list.php?quiz_id=<?php echo $quiz['id']; ?>" class="btn btn-sm btn-light-success rounded-pill flex-fill fw-bold">Stats</a>
                                            <a href="play_quiz.php?id=<?php echo $quiz['id']; ?>" target="_blank" class="btn btn-sm btn-light-info rounded-pill" title="Aperçu"><i class="fas fa-external-link-alt"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Right: Live Activity Feed (Sticky) -->
            <div class="col-lg-5 col-xl-4">
                <div class="sticky-top" style="top: 100px;">
                    <div class="section-header d-flex align-items-center justify-content-between mb-4">
                        <h4 class="fw-800 mb-0"><i class="fas fa-bolt text-warning me-2"></i> Activité Live</h4>
                        <span class="badge rounded-pill bg-warning bg-opacity-10 text-warning px-3">Temps réel</span>
                    </div>

                    <div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden">
                        <div class="card-body p-0">
                            <?php if (empty($recent_results)): ?>
                                <div class="p-5 text-center">
                                    <p class="text-muted small mb-0">En attente de nouveaux résultats...</p>
                                </div>
                            <?php else: ?>
                                <div class="list-group list-group-flush">
                                    <?php foreach($recent_results as $res): ?>
                                        <div class="list-group-item px-4 py-3 border-light-subtle transition-all hover-bg-light">
                                            <div class="d-flex align-items-start gap-3">
                                                <div class="avatar-sm bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 42px; height: 42px; min-width:42px;">
                                                    <i class="fas fa-user-circle fa-lg"></i>
                                                </div>
                                                <div class="flex-grow-1">
                                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                                        <h6 class="mb-0 fw-bold small text-dark"><?php echo htmlspecialchars($res['nom_participant']); ?></h6>
                                                        <span class="badge rounded-pill <?php echo $res['pourcentage'] >= 70 ? 'bg-success' : 'bg-warning text-dark'; ?>" style="font-size: 0.65rem;">
                                                            <?php echo round($res['pourcentage']); ?>%
                                                        </span>
                                                    </div>
                                                    <p class="text-primary fw-bold mb-2" style="font-size: 0.8rem;"><?php echo htmlspecialchars($res['quiz_titre']); ?></p>
                                                    
                                                    <div class="d-flex gap-3 text-muted" style="font-size: 0.7rem;">
                                                        <span title="Score"><i class="fas fa-check-circle text-success me-1"></i> <strong><?php echo $res['score']; ?></strong>/<?php echo $res['score_max']; ?></span>
                                                        <?php if($res['duree']): ?>
                                                            <span title="Durée"><i class="fas fa-clock text-info me-1"></i> <?php 
                                                                $m = floor($res['duree'] / 60);
                                                                $s = $res['duree'] % 60;
                                                                echo ($m > 0 ? $m.'m ' : '').$s.'s';
                                                            ?></span>
                                                        <?php endif; ?>
                                                        <span title="Questions"><i class="fas fa-list-ol text-secondary me-1"></i> <?php echo $res['total_questions']; ?> Qs</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                                <div class="p-3 bg-light bg-opacity-50 text-center border-top">
                                    <small class="text-muted fw-bold">Affichage des 10 derniers passages</small>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .btn-light-primary { background: rgba(108, 93, 211, 0.1); color: var(--bs-primary); }
    .btn-light-primary:hover { background: var(--bs-primary); color: white; }
    .btn-light-success { background: rgba(25, 135, 84, 0.1); color: #198754; }
    .btn-light-success:hover { background: #198754; color: white; }
    .btn-light-info { background: rgba(13, 202, 240, 0.1); color: #0dcaf0; }
    .btn-light-info:hover { background: #0dcaf0; color: white; }
    .border-hover-primary:hover { border-color: var(--bs-primary) !important; }
    .hover-bg-light:hover { background-color: rgba(0,0,0,0.01) !important; }
    .fw-800 { font-weight: 800; }
</style>

<!-- Export Libraries -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>

<script>
    function exportAllResults() {
        const wb = XLSX.utils.book_new();

        // --- Sheet 1: Résultats Détaillés (PRIORITIZED) ---
        const resultsData = [
            ["Participant", "Email", "Quiz", "Score", "Total", "Pourcentage", "Durée (sec)", "Date"]
        ];
        
        <?php foreach($all_results_export as $res): ?>
            <?php 
                // Determine participant name (registered user or guest name)
                $pName = !empty($res['username']) ? $res['username'] : ($res['nom_participant'] ?? 'Anonyme');
                // Determine email
                $pEmail = !empty($res['user_email']) ? $res['user_email'] : ($res['email'] ?? ''); 
            ?>
            resultsData.push([
                "<?php echo addslashes($pName); ?>",
                "<?php echo addslashes($pEmail); ?>",
                "<?php echo addslashes($res['quiz_titre']); ?>",
                <?php echo (int)$res['score']; ?>,
                <?php echo (int)$res['score_max']; ?>,
                "<?php echo $res['pourcentage']; ?>%",
                <?php echo (int)$res['duree']; ?>,
                "<?php echo date('d/m/Y H:i', strtotime($res['date_passage'])); ?>"
            ]);
        <?php endforeach; ?>

        const wsResults = XLSX.utils.aoa_to_sheet(resultsData);
        XLSX.utils.book_append_sheet(wb, wsResults, "Résultats Détaillés");

        // --- Sheet 2: Résumé de TOUS les Quiz (Platform Global) ---
        const quizzesData = [
            ["Titre du Quiz", "Description", "Auteur", "Questions", "Participants", "Statut", "Date de création"]
        ];
        
        <?php foreach($all_quizzes_export as $quiz): ?>
            quizzesData.push([
                "<?php echo addslashes($quiz['titre']); ?>",
                "<?php echo addslashes($quiz['description']); ?>",
                "<?php echo addslashes($quiz['author_name'] ?? 'Inconnu'); ?>",
                <?php echo (int)$quiz['num_questions']; ?>,
                <?php echo (int)$quiz['num_results']; ?>,
                "<?php echo $quiz['statut']; ?>",
                "<?php echo date('d/m/Y', strtotime($quiz['created_at'])); ?>"
            ]);
        <?php endforeach; ?>

        const wsQuizzes = XLSX.utils.aoa_to_sheet(quizzesData);
        XLSX.utils.book_append_sheet(wb, wsQuizzes, "Résumé Global des Quiz");

        // Export file
        XLSX.writeFile(wb, "Rapport_Global_Plateforme.xlsx");
    }
</script>

<?php require_once 'includes/footer.php'; ?>
