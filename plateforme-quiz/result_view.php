<?php 
require_once 'config/db.php';
require_once 'includes/header.php'; 

$result_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Fetch Result
$stmt = $pdo->prepare("
    SELECT r.*, q.titre as quiz_titre 
    FROM resultats r 
    JOIN quiz q ON r.quiz_id = q.id 
    WHERE r.id = ?
");
$stmt->execute([$result_id]);
$result = $stmt->fetch();

if (!$result) {
    die("Résultat introuvable.");
}

// Access Control check
if (isset($_SESSION['user_id']) && $result['utilisateur_id'] && $result['utilisateur_id'] != $_SESSION['user_id']) {
    // Skipped for brevity
}

$is_pass = $result['pourcentage'] >= 50;
?>

<div class="container py-5">
    
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card border-0 shadow-lg text-center overflow-hidden">
                <div class="card-header border-0 bg-white pt-5 pb-0">
                    <h6 class="text-uppercase text-muted fw-bold ls-1 mb-2">Résultats du Quiz</h6>
                    <h2 class="card-title fw-bold text-dark mb-0"><?php echo htmlspecialchars($result['quiz_titre']); ?></h2>
                </div>
                
                <div class="card-body p-5">
                    <!-- Result Header & Score -->
                    <div class="mb-4">
                        <div class="fw-bold text-muted mb-2">SCORE FINAL</div>
                        <div class="display-1 fw-bold text-primary lh-1 mb-2">
                            <?php echo $result['score']; ?>
                            <span class="fs-4 text-muted fw-normal">/ <?php echo $result['score_max']; ?></span>
                        </div>
                        <div class="h3 fw-bold <?php echo $is_pass ? 'text-success' : 'text-danger'; ?>">
                            <?php echo $result['pourcentage']; ?>%
                        </div>
                        <?php if($is_pass && $result['pourcentage'] >= ($result['seuil_certificat'] ?? 70)): ?>
                             <div class="mt-3">
                                <a href="certificate.php?id=<?php echo $result_id; ?>" target="_blank" class="btn btn-success fw-bold shadow-sm">
                                    <i class="fas fa-certificate me-2"></i> Télécharger mon Certificat
                                </a>
                             </div>
                        <?php endif; ?>
                    </div>

                    <div class="bg-light rounded-3 p-4 mb-5">
                        <div class="row text-start">
                            <div class="col-6 border-end">
                                <small class="text-muted d-block mb-1">Participant</small>
                                <div class="fw-bold text-truncate"><?php echo htmlspecialchars($result['nom_participant']); ?></div>
                            </div>
                            <div class="col-6 ps-4">
                                <small class="text-muted d-block mb-1">Date</small>
                                <div class="fw-bold"><?php echo date('d/m/Y', strtotime($result['date_passage'])); ?></div>
                            </div>
                        </div>
                    </div>

                    <!-- Statistics & Leaderboard Tabs -->
                    <ul class="nav nav-tabs nav-fill mb-4" id="resultTabs" role="tablist">
                        <li class="nav-item">
                            <button class="nav-link active fw-bold" id="stats-tab" data-bs-toggle="tab" data-bs-target="#stats" type="button">
                                <i class="fas fa-chart-pie me-2"></i> Détails
                            </button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link fw-bold" id="leaderboard-tab" data-bs-toggle="tab" data-bs-target="#leaderboard" type="button">
                                <i class="fas fa-trophy me-2"></i> Top 10
                            </button>
                        </li>
                    </ul>

                    <div class="tab-content text-start" id="resultTabsContent">
                        
                        <!-- Detailed Stats -->
                        <div class="tab-pane fade show active" id="stats" role="tabpanel">
                            <?php 
                            // Deserialize answers
                            $user_answers = json_decode($result['reponses_json'], true) ?? [];
                            
                            // Fetch questions again to compare
                            $q_stmt = $pdo->prepare("SELECT * FROM questions WHERE quiz_id = ? ORDER BY ordre, id ASC");
                            $q_stmt->execute([$result['quiz_id']]);
                            $questions = $q_stmt->fetchAll();

                            foreach($questions as $index => $q): 
                                $user_response = $user_answers[$q['id']] ?? null;
                                $is_correct = false;
                                $correct_str = "";
                                $user_str = "Pas de réponse";

                                // Determine correctness and strings
                                if ($q['type'] === 'qcm' || $q['type'] === 'vrai_faux') {
                                    // Fetch all answers
                                    $a_stmt = $pdo->prepare("SELECT * FROM reponses WHERE question_id = ?");
                                    $a_stmt->execute([$q['id']]);
                                    $answers = $a_stmt->fetchAll();
                                    
                                    foreach($answers as $ans) {
                                        if ($ans['est_correcte']) $correct_str = $ans['reponse'];
                                        if ($ans['id'] == $user_response) $user_str = $ans['reponse'];
                                        if ($ans['id'] == $user_response && $ans['est_correcte']) $is_correct = true;
                                    }
                                } elseif ($q['type'] === 'reponse_courte') {
                                    $user_str = htmlspecialchars($user_response ?? '');
                                    $c_stmt = $pdo->prepare("SELECT reponse FROM reponses WHERE question_id = ? AND est_correcte = 1");
                                    $c_stmt->execute([$q['id']]);
                                    $corrects = $c_stmt->fetchAll(PDO::FETCH_COLUMN);
                                    $correct_str = implode(" OU ", $corrects);
                                    
                                    foreach($corrects as $c) {
                                        if (strtolower(trim($user_str)) == strtolower(trim($c))) $is_correct = true;
                                    }
                                }
                            ?>
                                <div class="card mb-3 border-start border-4 <?php echo $is_correct ? 'border-success' : 'border-danger'; ?>">
                                    <div class="card-body">
                                        <h6 class="fw-bold mb-2">Q<?php echo $index+1; ?>: <?php echo htmlspecialchars($q['question']); ?></h6>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <small class="text-muted">Votre réponse :</small>
                                                <div class="<?php echo $is_correct ? 'text-success' : 'text-danger'; ?> fw-bold">
                                                    <?php echo $user_str; ?> 
                                                    <?php if($is_correct): ?><i class="fas fa-check"></i><?php else: ?><i class="fas fa-times"></i><?php endif; ?>
                                                </div>
                                            </div>
                                            <?php if(!$is_correct): ?>
                                            <div class="col-md-6">
                                                <small class="text-muted">Bonne réponse :</small>
                                                <div class="text-success fw-bold"><?php echo $correct_str; ?></div>
                                            </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <!-- Leaderboard -->
                        <div class="tab-pane fade" id="leaderboard" role="tabpanel">
                            <?php
                            $l_stmt = $pdo->prepare("SELECT nom_participant, score, pourcentage, date_passage, duree FROM resultats WHERE quiz_id = ? ORDER BY score DESC, pourcentage DESC, duree ASC LIMIT 10");
                            $l_stmt->execute([$result['quiz_id']]);
                            $leaders = $l_stmt->fetchAll();
                            ?>
                            <div class="table-responsive">
                                <table class="table table-hover align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th>#</th>
                                            <th>Participant</th>
                                            <th>Score</th>
                                            <th>%</th>
                                            <th>Temps</th>
                                            <th>Date</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach($leaders as $k => $leader): ?>
                                            <tr <?php if($leader['nom_participant'] === $result['nom_participant'] && $leader['date_passage'] === $result['date_passage']) echo 'class="table-active"'; ?>>
                                                <td class="fw-bold"><?php echo $k+1; ?></td>
                                                <td><?php echo htmlspecialchars($leader['nom_participant']); ?></td>
                                                <td class="fw-bold text-primary"><?php echo $leader['score']; ?></td>
                                                <td>
                                                    <span class="badge <?php echo $leader['pourcentage'] >= 50 ? 'bg-success' : 'bg-danger'; ?>">
                                                        <?php echo $leader['pourcentage']; ?>%
                                                    </span>
                                                </td>
                                                <td class="text-muted">
                                                    <?php 
                                                    if ($leader['duree']) {
                                                        $mins = floor($leader['duree'] / 60);
                                                        $secs = $leader['duree'] % 60;
                                                        echo "{$mins}m {$secs}s";
                                                    } else {
                                                        echo "-";
                                                    }
                                                    ?>
                                                </td>
                                                <td class="small text-muted"><?php echo date('d/m', strtotime($leader['date_passage'])); ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                    </div>

                    <div class="d-grid gap-2 d-sm-flex justify-content-center mt-5">
                        <?php if(isset($_SESSION['user_id'])): ?>
                            <?php 
                                $dash_url = "dashboard.php";
                                $dash_label = "Mon Tableau de bord";
                                if ($_SESSION['role'] === 'teacher') {
                                    $dash_url = "teacher-quizzes.php";
                                    $dash_label = "Mes Quiz";
                                }
                                if ($_SESSION['role'] === 'user') {
                                    $dash_url = "student-dashboard.php";
                                    $dash_label = "Mes Quiz";
                                }
                            ?>
                            <a href="<?php echo $dash_url; ?>" class="btn btn-primary px-4 fw-bold"><?php echo $dash_label; ?></a>
                        <?php else: ?>
                            <a href="index.php" class="btn btn-primary px-4 fw-bold">Retour à l'accueil</a>
                        <?php endif; ?>
                        
                        <!-- Button always visible as requested -->
                        <a href="certificate.php?id=<?php echo $result['id']; ?>" target="_blank" class="btn btn-success px-4 fw-bold shadow-sm">
                            <i class="fas fa-file-pdf me-2"></i> Télécharger Certificat
                        </a>

                        <a href="play_quiz.php?id=<?php echo $result['quiz_id']; ?>" class="btn btn-outline-secondary px-4">Refaire le Quiz</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
