<?php 
require_once 'config/db.php';
require_once 'includes/header.php'; 

if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit();
}

// Check if user is premium
// We check session first, or fetch from DB to be sure
$is_premium = isset($_SESSION['is_premium']) && $_SESSION['is_premium'] == 1;

if (!$is_premium) {
    // If not in session, check DB to be safe (in case they just paid and session didn't update, though process_payment updates it)
    $stmt_u = $pdo->prepare("SELECT is_premium FROM utilisateurs WHERE id = ?");
    $stmt_u->execute([$_SESSION['user_id']]);
    $user_data = $stmt_u->fetch();
    if ($user_data && $user_data['is_premium']) {
        $is_premium = true;
        $_SESSION['is_premium'] = 1;
    }
}

// Allow Teachers and Admins to see everything (act as Premium)
if (isset($_SESSION['role']) && ($_SESSION['role'] === 'teacher' || $_SESSION['role'] === 'admin')) {
    $is_premium = true;
}

// Build Query
$sql = "
    SELECT q.*, u.username as creator_name,
           (SELECT COUNT(*) FROM questions WHERE quiz_id = q.id) as num_questions
    FROM quiz q 
    JOIN utilisateurs u ON q.user_id = u.id 
    WHERE 1=1 
";

// Logic:
// If User is Premium: Show ALL Public AND Private quizzes
// If User is Free: Show ONLY Public AND Free quizzes
if ($is_premium) {
    $sql .= " AND q.statut IN ('public', 'prive')";
} else {
    $sql .= " AND q.statut = 'public' AND (q.is_paid = 0 OR q.is_paid IS NULL)";
}
// Note: 'brouillon' is always hidden from students

// If premium, they see everything (no extra filter needed)

$sql .= " ORDER BY q.created_at DESC";

$stmt = $pdo->query($sql);
$quizzes = $stmt->fetchAll();
?>

<div class="container py-5">
    
    <div class="text-center mb-5">
        <h2 class="display-5 fw-bold text-primary mb-2">Quiz Disponibles</h2>
        <p class="lead text-muted">Testez vos connaissances sur ces sujets passionnants</p>
    </div>

    <?php if (isset($_GET['payment_success'])): ?>
        <div class="alert alert-success border-0 shadow-sm rounded-4 d-flex align-items-center mb-5 p-4" role="alert">
            <i class="fas fa-check-circle display-6 me-4"></i>
            <div>
                <h4 class="alert-heading fw-bold mb-1">Paiement réussi !</h4>
                <p class="mb-0">Votre abonnement Pro est activé. Vous avez maintenant accès à tous les quiz Premium.</p>
            </div>
        </div>
    <?php endif; ?>

    <div class="row g-4">
        <?php foreach($quizzes as $quiz): ?>
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 border-0 shadow-sm quiz-card">
                    <div class="quiz-card-header">
                        <!-- Standard header pattern -->
                    </div>
                    
                    <div class="card-body d-flex flex-column p-4">
                        <h4 class="card-title fw-bold mb-3"><?php echo htmlspecialchars($quiz['titre']); ?></h4>
                        
                        <div class="d-flex flex-wrap gap-3 text-muted small mb-3">
                            <span><i class="fas fa-user me-1 text-primary"></i> <?php echo htmlspecialchars($quiz['creator_name']); ?></span>
                            <span><i class="fas fa-question-circle me-1 text-primary"></i> <?php echo $quiz['num_questions']; ?> questions</span>
                            <?php if(!empty($quiz['is_paid'])): ?>
                                <span class="badge bg-warning text-dark"><i class="fas fa-crown me-1"></i> Premium</span>
                            <?php else: ?>
                                <span class="badge bg-success bg-opacity-10 text-success">Gratuit</span>
                            <?php endif; ?>
                            <?php if($quiz['temps_limite']): ?>
                                <span><i class="fas fa-clock me-1 text-primary"></i> <?php echo $quiz['temps_limite']; ?> min</span>
                            <?php endif; ?>
                        </div>
                        
                        <p class="card-text text-muted mb-4 flex-grow-1" style="display: -webkit-box; -webkit-line-clamp: 2; line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                            <?php echo htmlspecialchars($quiz['description']); ?>
                        </p>
                        
                        <a href="play_quiz.php?id=<?php echo $quiz['id']; ?>" class="btn btn-primary w-100 fw-bold py-2">Commencer le Quiz</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
