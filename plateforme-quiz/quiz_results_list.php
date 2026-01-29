<?php 
require_once 'config/db.php';
require_once 'includes/header.php'; 

// Verify authentication and role
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] !== 'admin' && $_SESSION['role'] !== 'teacher')) {
    header("Location: auth/login.php");
    exit();
}

$quiz_id = isset($_GET['quiz_id']) ? (int)$_GET['quiz_id'] : 0;

// Fetch Quiz Info to verify ownership
$q_stmt = $pdo->prepare("SELECT * FROM quiz WHERE id = ?");
$q_stmt->execute([$quiz_id]);
$quiz = $q_stmt->fetch();

if (!$quiz) {
    echo "<div class='container py-5'><div class='alert alert-danger'>Quiz introuvable.</div></div>";
    require_once 'includes/footer.php';
    exit();
}

// Check ownership (admins can see all)
if ($_SESSION['role'] !== 'admin' && $quiz['user_id'] != $_SESSION['user_id']) {
    echo "<div class='container py-5'><div class='alert alert-danger'>Accès non autorisé.</div></div>";
    require_once 'includes/footer.php';
    exit();
}

// Fetch Results
$stmt = $pdo->prepare("
    SELECT r.* 
    FROM resultats r 
    WHERE r.quiz_id = ? 
    ORDER BY r.date_passage DESC
");
$stmt->execute([$quiz_id]);
$results = $stmt->fetchAll();
?>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>

            <h2 class="fw-bold mb-0">Résultats : <?php echo htmlspecialchars($quiz['titre']); ?></h2>
        </div>
        <div class="d-flex gap-2">
            <button onclick="exportToPDF()" class="btn btn-outline-danger rounded-pill px-3 shadow-sm">
                <i class="fas fa-file-pdf me-2"></i>PDF
            </button>
            <button onclick="exportToExcel()" class="btn btn-outline-success rounded-pill px-3 shadow-sm">
                <i class="fas fa-file-excel me-2"></i>Excel
            </button>
            <?php 
                $back_url = "/plateforme-quiz/dashboard.php";
                if ($_SESSION['role'] === 'teacher') $back_url = "/plateforme-quiz/teacher-quizzes.php";
            ?>
            <a href="<?php echo $back_url; ?>" class="btn btn-primary px-4 py-2 fw-bold shadow-sm rounded-pill hover-scale transition-all ms-2">
                <i class="fas fa-arrow-left me-2"></i> Retour
            </a>
        </div>
    </div>

    <!-- Quick Stats for this quiz -->
    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-3 h-100">
                <div class="card-body text-center">
                    <h6 class="text-uppercase text-muted fw-bold mb-3 ls-1">Participants</h6>
                    <div class="display-5 fw-bold text-primary"><?php echo count($results); ?></div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-3 h-100">
                <div class="card-body text-center">
                    <h6 class="text-uppercase text-muted fw-bold mb-3 ls-1">Moyenne</h6>
                    <div class="display-5 fw-bold text-dark">
                        <?php 
                        if (count($results) > 0) {
                            $sum = 0;
                            foreach($results as $r) $sum += $r['pourcentage'];
                            echo number_format($sum / count($results), 1) . '%';
                        } else {
                            echo '--';
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php if (empty($results)): ?>
        <div class="card border-0 shadow-sm p-5 text-center">
            <div class="card-body">
                <i class="fas fa-chart-bar display-1 text-muted opacity-25 mb-3"></i>
                <h3>Aucun résultat pour le moment</h3>
                <p class="text-muted">Partagez votre quiz pour commencer à recevoir des réponses.</p>
            </div>
        </div>
    <?php else: ?>
        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4">Participant</th>
                                <th>Score</th>
                                <th>Pourcentage</th>
                                <th>Durée</th>
                                <th>Date</th>
                                <th class="text-end pe-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($results as $res): ?>
                                <tr>
                                    <td class="ps-4 fw-bold">
                                        <?php echo htmlspecialchars($res['nom_participant']); ?>
                                        <div class="small text-muted fw-normal"><?php echo htmlspecialchars($res['email'] ?? ''); ?></div>
                                    </td>
                                    <td>
                                        <span class="fw-bold"><?php echo $res['score']; ?></span> / <?php echo $res['score_max']; ?>
                                    </td>
                                    <td>
                                        <?php 
                                        $badges = [
                                            'bg-danger', 'bg-warning', 'bg-info', 'bg-success'
                                        ];
                                        // Simple coloring logic
                                        $color = 'bg-danger';
                                        if ($res['pourcentage'] >= 50) $color = 'bg-warning';
                                        if ($res['pourcentage'] >= 70) $color = 'bg-success';
                                        ?>
                                        <span class="badge <?php echo $color; ?>"><?php echo $res['pourcentage']; ?>%</span>
                                    </td>
                                    <td class="text-muted">
                                        <?php 
                                        if (!empty($res['duree'])) {
                                            $mins = floor($res['duree'] / 60);
                                            $secs = $res['duree'] % 60;
                                            echo "{$mins}m {$secs}s";
                                        } else {
                                            echo "-";
                                        }
                                        ?>
                                    </td>
                                    <td class="text-muted small">
                                        <?php echo date('d/m/Y H:i', strtotime($res['date_passage'])); ?>
                                    </td>
                                    <td class="text-end pe-4">
                                        <div class="btn-group">
                                            <a href="result_view.php?id=<?php echo $res['id']; ?>" class="btn btn-sm btn-outline-primary" title="Voir détails">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <?php if($res['pourcentage'] >= 50): // Assuming 50% pass ?>
                                                <a href="certificate.php?id=<?php echo $res['id']; ?>" target="_blank" class="btn btn-sm btn-outline-success" title="Certificat">
                                                    <i class="fas fa-file-pdf"></i>
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- Export Libraries -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.28/jspdf.plugin.autotable.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>

<script>
    function exportToPDF() {
        const { jsPDF } = window.jspdf;
        const doc = new jsPDF();
        
        // Title
        doc.setFontSize(18);
        doc.text("Résultats du Quiz : <?php echo addslashes($quiz['titre']); ?>", 14, 20);
        
        doc.setFontSize(11);
        doc.setTextColor(100);
        doc.text("Généré le : " + new Date().toLocaleString(), 14, 30);

        // Table
        const columns = ["Participant", "Score", "Pourcentage", "Durée", "Date"];
        const rows = [];
        
        <?php foreach($results as $res): ?>
            rows.push([
                "<?php echo addslashes($res['nom_participant']); ?>",
                "<?php echo $res['score'] . '/' . $res['score_max']; ?>",
                "<?php echo $res['pourcentage']; ?>%",
                "<?php echo !empty($res['duree']) ? floor($res['duree']/60).'m '.($res['duree']%60).'s' : '-'; ?>",
                "<?php echo date('d/m/Y H:i', strtotime($res['date_passage'])); ?>"
            ]);
        <?php endforeach; ?>

        doc.autoTable({
            head: [columns],
            body: rows,
            startY: 40,
            theme: 'grid',
            headStyles: { fillStyle: '#667eea', textColor: 255 }
        });

        doc.save("Resultats_<?php echo str_replace(' ', '_', $quiz['titre']); ?>.pdf");
    }

    function exportToExcel() {
        const data = [
            ["Participant", "Score", "Total", "Pourcentage", "Durée (sec)", "Date"]
        ];
        
        <?php foreach($results as $res): ?>
            data.push([
                "<?php echo addslashes($res['nom_participant']); ?>",
                <?php echo (int)$res['score']; ?>,
                <?php echo (int)$res['score_max']; ?>,
                "<?php echo $res['pourcentage']; ?>%",
                <?php echo (int)$res['duree']; ?>,
                "<?php echo date('d/m/Y H:i', strtotime($res['date_passage'])); ?>"
            ]);
        <?php endforeach; ?>

        const wb = XLSX.utils.book_new();
        const ws = XLSX.utils.aoa_to_sheet(data);
        XLSX.utils.book_append_sheet(wb, ws, "Résultats");
        XLSX.writeFile(wb, "Resultats_<?php echo str_replace(' ', '_', $quiz['titre']); ?>.xlsx");
    }
</script>

<?php require_once 'includes/footer.php'; ?>
