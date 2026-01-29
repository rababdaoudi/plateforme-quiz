<?php
require_once 'config/db.php';

$result_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Fetch Result & Quiz
$stmt = $pdo->prepare("
    SELECT r.*, q.titre as quiz_titre 
    FROM resultats r 
    JOIN quiz q ON r.quiz_id = q.id 
    WHERE r.id = ?
");
$stmt->execute([$result_id]);
$result = $stmt->fetch();

if (!$result) die("Certificat introuvable.");

// Verify Pass - REMOVED for user testing
// if ($result['pourcentage'] < 50) { ... }
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Certificat de Réussite - <?php echo htmlspecialchars($result['nom_participant']); ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700&family=Great+Vibes&family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700;900&family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=Great+Vibes&display=swap');

        body {
            margin: 0;
            padding: 0;
            background: #e9ecef;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            font-family: 'Playfair Display', serif;
        }

        /* 
           Adjusted Dimensions for PDF:
           A4 Landscape is 297mm x 210mm.
           We use 260mm x 180mm to ensure ample white space/margins and prevent clipping.
        */
        .cert-container {
            width: 260mm;
            height: 180mm;
            background: #fff;
            padding: 10mm;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            position: relative;
            box-sizing: border-box;
            color: #1f2937;
        }

        /* Purple Theme */
        .cert-frame {
            width: 100%;
            height: 100%;
            border: 2px solid #8e44ad; /* Purple border */
            padding: 5px;
            box-sizing: border-box;
            position: relative;
        }

        .cert-inner-frame {
            width: 100%;
            height: 100%;
            border: 10px solid #4a148c; /* Darker Purple for inner frame */
            background: linear-gradient(135deg, rgba(255,255,255,1) 0%, #f3e5f5 100%); /* Light Purple BG */
            padding: 30px 40px; 
            box-sizing: border-box;
            text-align: center;
            position: relative;
            z-index: 1;
        }

        /* Decorative Corners in Purple */
        .corner {
            position: absolute;
            width: 60px;
            height: 60px;
            border: 2px solid #8e44ad;
            z-index: 2;
        }
        .tl { top: 15px; left: 15px; border-right: none; border-bottom: none; }
        .tr { top: 15px; right: 15px; border-left: none; border-bottom: none; }
        .bl { bottom: 15px; left: 15px; border-right: none; border-top: none; }
        .br { bottom: 15px; right: 15px; border-left: none; border-top: none; }

        .cert-header {
            font-family: 'Cinzel', serif;
            font-size: 52px; 
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 8px;
            color: #4a148c; /* Dark Purple */
            margin-bottom: 5px;
            text-shadow: 2px 2px 0px rgba(0,0,0,0.1);
        }

        .cert-subtitle {
            font-family: 'Cinzel', serif;
            font-size: 18px;
            color: #8e44ad; /* Wisteria */
            text-transform: uppercase;
            letter-spacing: 3px;
            margin-bottom: 30px;
            position: relative;
            display: inline-block;
        }
        .cert-subtitle::before, .cert-subtitle::after {
            content: '';
            position: absolute;
            top: 50%;
            width: 40px;
            height: 1px;
            background: #8e44ad;
        }
        .cert-subtitle::before { left: -50px; }
        .cert-subtitle::after { right: -50px; }

        .presented-text {
            font-size: 16px;
            color: #555;
            margin-bottom: 15px;
            font-style: italic;
        }

        .candidate-name {
            font-family: 'Great Vibes', cursive;
            font-size: 80px; 
            background: linear-gradient(45deg, #4a148c, #8e44ad);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin: 5px 0 25px 0;
            line-height: 1.2;
            padding: 0 20px;
        }

        .cert-divider {
            width: 200px;
            height: 2px;
            background: #e1bee7; /* Light Purple divider */
            margin: 0 auto 25px auto;
        }

        .course-name {
            font-size: 28px;
            font-weight: 700;
            color: #333;
            margin-bottom: 40px; /* Increased margin since score is moved */
        }

        .no-print-btn {
            position: fixed;
            bottom: 30px;
            left: 50%;
            transform: translateX(-50%);
            padding: 15px 40px;
            background: linear-gradient(135deg, #4a148c, #8e44ad);
            color: white;
            border: none;
            border-radius: 50px;
            cursor: pointer;
            font-size: 18px;
            font-weight: 700;
            box-shadow: 0 4px 20px rgba(74, 20, 140, 0.4);
            z-index: 1000;
            transition: transform 0.2s, box-shadow 0.2s;
            display: flex;
            align-items: center;
            gap: 12px;
            font-family: 'Roboto', sans-serif;
            letter-spacing: 0.5px;
        }
        .no-print-btn:hover {
            transform: translateX(-50%) translateY(-2px);
            box-shadow: 0 6px 25px rgba(74, 20, 140, 0.6);
        }
        /* Repositioned Score */
        .score-block {
            position: absolute;
            bottom: 40px;
            left: 50px;
            text-align: left;
        }
        .score-label {
            font-size: 14px;
            color: #888;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .score-val {
            font-size: 32px;
            font-weight: 700;
            color: #4a148c;
            line-height: 1;
        }

        .cert-footer {
            display: flex;
            justify-content: flex-end; /* Align mostly to right */
            align-items: flex-end;
            padding: 0 50px;
            position: relative;
            margin-top: auto;        
        }

        .signature-block {
            text-align: center;
            width: 220px;
            margin-left: auto; /* Push to right */
        }
        
        .sign-line {
            border-bottom: 2px solid #8e44ad;
            margin-bottom: 8px;
            min-height: 35px;
        }
        
        /* Enhanced Site Name "PolyQuiz" */
        .sign-img {
            font-family: 'Great Vibes', cursive;
            font-size: 42px; /* Much larger */
            color: #4a148c;
            font-weight: bold;
        }

        .meta-label {
            font-family: 'Cinzel', serif;
            font-size: 12px;
            color: #999;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .date-block {
            position: absolute;
            bottom: 40px; /* Align with score */
            right: 300px; /* Left of signature */
            text-align: center;
        }

        /* Purple Seal */
        .seal-container {
            position: absolute;
            left: 50%;
            bottom: 50px; /* Moved up slightly */
            transform: translateX(-50%);
        }
        .seal {
            width: 130px;
            height: 130px;
            background: radial-gradient(circle, #e1bee7 0%, #ce93d8 0%, #ba68c8 30%, #8e44ad 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            position: relative;
        }
        .seal::after {
            content: '';
            position: absolute;
            top: 5px; left: 5px; right: 5px; bottom: 5px;
            border: 2px dashed #fff;
            border-radius: 50%;
        }
        .seal-text {
            color: #fff;
            font-family: 'Cinzel', serif;
            font-weight: 900;
            font-size: 16px;
            text-align: center;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.3);
            line-height: 1.4;
        }

        /* Watermark Background */
        .watermark {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-30deg);
            font-family: 'Cinzel', serif;
            font-size: 120px;
            color: rgba(142, 68, 173, 0.05); /* Very light purple */
            white-space: nowrap;
            pointer-events: none;
            z-index: 0;
            text-transform: uppercase;
        }
    </style>
    <!-- Same scripts ... -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <script>
    function downloadPDF() {
        const element = document.querySelector('.cert-container');
        const opt = {
            margin:       5, 
            filename:     'Certificat_<?php echo htmlspecialchars($result['nom_participant']); ?>.pdf',
            image:        { type: 'jpeg', quality: 0.98 },
            html2canvas:  { scale: 2, scrollY: 0, useCORS: true, logging: true },
            jsPDF:        { unit: 'mm', format: 'a4', orientation: 'landscape' }
        };
        html2pdf().set(opt).from(element).save();
    }
    </script>
</head>
<body>

    <button onclick="downloadPDF()" class="no-print no-print-btn">
        <i class="fas fa-download" style="margin-right: 5px;"></i> Télécharger PDF
    </button>

    <div class="cert-container">
        <!-- Decorative Corners -->
        <div class="corner tl"></div>
        <div class="corner tr"></div>
        <div class="corner bl"></div>
        <div class="corner br"></div>

        <div class="cert-frame">
            <div class="cert-inner-frame">
                <div class="watermark">Excellence</div>
                
                <div class="cert-header">Certificat de Réussite</div>
                <div class="cert-subtitle">Décerné pour excellence académique</div>
                
                <div class="presented-text">Ce certificat est fièrement présenté à</div>
                
                <div class="candidate-name"><?php echo htmlspecialchars($result['nom_participant']); ?></div>
                
                <div class="cert-divider"></div>
                
                <div class="presented-text">Pour avoir complété avec succès et distinction le module</div>
                
                <div class="course-name">"<?php echo htmlspecialchars($result['quiz_titre']); ?>"</div>
                
                <!-- Score moved to side (bottom left) -->
                <div class="score-block">
                    <div class="score-label">Score Obtenu</div>
                    <div class="score-val"><?php echo $result['pourcentage']; ?>%</div>
                </div>

                <div class="seal-container">
                    <div class="seal">
                        <div class="seal-text">
                            CERTIFIÉ<br>VALIDÉ
                        </div>
                    </div>
                </div>

                <div class="cert-footer">
                    <!-- Date (just left of signature) -->
                    <div style="text-align: center; margin-right: 40px;">
                        <div class="sign-line" style="width: 150px;">
                            <?php echo date('d/m/Y', strtotime($result['date_passage'])); ?>
                        </div>
                        <div class="meta-label">Date</div>
                    </div>

                    <!-- Signature -->
                    <div class="signature-block">
                        <div class="sign-line">
                            <span class="sign-img">PolyQuiz</span>
                        </div>
                        <div class="meta-label">Signature</div>
                    </div>
                </div>

                <div style="position: absolute; bottom: 10px; right: 20px; font-size: 10px; color: #aaa; font-family: sans-serif;">
                    ID: <?php echo substr(md5($result['id'] . $result['date_passage']), 0, 16); ?>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
