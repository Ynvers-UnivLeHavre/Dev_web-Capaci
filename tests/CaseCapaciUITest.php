<?php
require_once __DIR__ . '/../src/CaseCapaciUI.php';

// Liste des types pour simuler le placement
$types = ['pierre', 'feuille', 'ciseaux', 'pierre', 'feuille', 'ciseaux'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Interface de Jeu Capaci - Run 1</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            background: #2c3e50; 
            color: white;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
        }

        .game-container {
            background: #34495e;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
            text-align: center;
        }

        /* La Grille Capaci 6x6 */
        .plateau {
            display: grid;
            grid-template-columns: repeat(6, 65px);
            grid-template-rows: repeat(6, 65px);
            gap: 5px; /* Espace entre les cases */
            background: #2c3e50;
            padding: 10px;
            border: 2px solid #bdc3c7;
            margin: 20px 0;
        }

        h1 { margin-bottom: 5px; color: #ecf0f1; }
        .instructions { color: #bdc3c7; margin-bottom: 20px; font-size: 0.9em; }
        
        /* Ajustement pour que les boutons occupent toute la case de la grille */
        .case {
            width: 100% !important;
            height: 100% !important;
            margin: 0 !important;
        }
    </style>
</head>
<body>

    <div class="game-container">
        <h1>CAPACI</h1>
        <div class="instructions">Simulation du plateau 6x6 (Run 1)</div>

        <form method="POST" action="">
            <div class="plateau">
                <?php
                for ($y = 0; $y < 6; $y++) {
                    for ($x = 0; $x < 6; $x++) {
                        
                        // Lignes 0 et 1 : Camp NOIR (Haut)
                        if ($y == 0 || $y == 1) {
                            $type = $types[$x]; 
                            echo CaseCapaciUI::genererCasePiece($x, $y, $type, 'noir', true);
                        } 
                        
                        // Lignes 4 et 5 : Camp BLANC (Bas)
                        elseif ($y == 4 || $y == 5) {
                            $type = $types[5 - $x];
                            echo CaseCapaciUI::genererCasePiece($x, $y, $type, 'blanc', true);
                        } 
                        
                        // Le reste : Cases VIDES
                        else {
                            echo CaseCapaciUI::genererCaseVide($x, $y);
                        }
                    }
                }
                ?>
            </div>
        </form>
        
        <div style="margin-top: 10px; font-size: 0.8em; opacity: 0.7;">
            Cliquez sur une case pour envoyer les coordonnées (POST)
        </div>
    </div>

</body>
</html>