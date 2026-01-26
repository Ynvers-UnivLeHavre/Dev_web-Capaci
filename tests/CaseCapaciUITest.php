<?php
require_once __DIR__ . '/../src/CaseCapaciUI.php';

// Liste pour générer les tests
$camps = ['blanc', 'noir'];
$types = ['pierre', 'feuille', 'ciseaux'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Run 1 - Test UI Capaci</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        body { font-family: sans-serif; padding: 30px; line-height: 1.6; background: #f0f2f5; }
        .test-wrapper { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .row-test { display: flex; gap: 10px; align-items: center; margin-bottom: 20px; padding: 10px; border-bottom: 1px solid #eee; }
        .label { width: 200px; font-weight: bold; color: #555; }
    </style>
</head>
<body>

    <div class="test-wrapper">
        <h1>Validation UI - Run 1</h1>

        <form method="POST">
            <div class="row-test">
                <div class="label">Cases Vides :</div>
                <?= CaseCapaciUI::genererCaseVide(0,0) ?>
                <?= CaseCapaciUI::genererCaseVide(0,1) ?>
            </div>

            <div class="row-test">
                <div class="label">Camp Blanc (Actif) :</div>
                <?php foreach($types as $t) echo CaseCapaciUI::genererCasePiece(0,0, $t, 'blanc', true); ?>
            </div>

            <div class="row-test">
                <div class="label">Camp Noir (Actif) :</div>
                <?php foreach($types as $t) echo CaseCapaciUI::genererCasePiece(0,0, $t, 'noir', true); ?>
            </div>

            <div class="row-test">
                <div class="label">États Désactivés :</div>
                <?= CaseCapaciUI::genererCasePiece(0,0, 'pierre', 'blanc', false) ?>
                <?= CaseCapaciUI::genererCasePiece(0,0, 'ciseaux', 'noir', false) ?>
            </div>
        </form>
        
    </div>

</body>
</html>