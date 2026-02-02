<?php
/**
 * Point d'entrée unique – Jeu Capaci (Étape 3 complète)
 * Contrôleur + automate d’état
 */

ini_set('display_errors', 1);
error_reporting(E_ALL);

/* ===== Chargement des classes ===== */
require_once __DIR__ . '/src/Model/Joueur.php';
require_once __DIR__ . '/src/Model/PieceCapaci.php';
require_once __DIR__ . '/src/Model/PlateauCapaci.php';
require_once __DIR__ . '/src/Model/PartieCapaci.php';
require_once __DIR__ . '/src/Model/ActionCapaci.php';

require_once __DIR__ . '/src/View/CaseCapaciUI.php';
require_once __DIR__ . '/src/View/CapaciUIGenerator.php';

/* ===== Session ===== */
session_start();

/* ===== Initialisation de la partie ===== */
if (!isset($_SESSION['partie'])) {
    $_SESSION['partie'] = new PartieCapaci("Joueur Blanc", "Joueur Noir");
    $_SESSION['etat'] = 'CHOIX_PIECE';
}

$partie = $_SESSION['partie'];
$etat   = $_SESSION['etat'];

$actionCapaci = new ActionCapaci($partie->getPlateau());

$action = $_POST['action'] ?? null;
$htmlOutput = '';

switch ($etat) {

    case 'CHOIX_PIECE':
        if ($action === 'selection_piece' && isset($_POST['coords'])) {
            [$x, $y] = array_map('intval', explode(',', $_POST['coords']));
            $_SESSION['x_orig'] = $x;
            $_SESSION['y_orig'] = $y;
            $_SESSION['etat'] = 'CHOIX_DESTINATION';

            $htmlOutput = CapaciUIGenerator::genererPageFinTour($partie, $x, $y);
        } else {
            $htmlOutput = CapaciUIGenerator::genererPageDebutTour($partie);
        }
        break;

    case 'CHOIX_DESTINATION':
        if ($action === 'choix_destination' && isset($_POST['coords'])) {
            [$xDest, $yDest] = array_map('intval', explode(',', $_POST['coords']));
            $_SESSION['x_dest'] = $xDest;
            $_SESSION['y_dest'] = $yDest;
            $_SESSION['etat'] = 'CONFIRMATION';

            $htmlOutput = CapaciUIGenerator::genererPageConfirmation(
                $partie,
                $_SESSION['x_orig'],
                $_SESSION['y_orig'],
                $xDest,
                $yDest
            );
        } else {
            $_SESSION['etat'] = 'CHOIX_PIECE';
            $htmlOutput = CapaciUIGenerator::genererPageDebutTour($partie);
        }
        break;

    case 'CONFIRMATION':
        if ($action === 'confirmer_deplacement' && $_POST['confirmer'] === 'oui') {

            $fromR = $_SESSION['y_orig'];
            $fromC = $_SESSION['x_orig'];
            $toR   = $_SESSION['y_dest'];
            $toC   = $_SESSION['x_dest'];

            // ✅ VALIDATION MÉTIER (indispensable)
            if ($actionCapaci->isValideMove($fromR, $fromC, $toR, $toC)) {

                $actionCapaci->movePiece($fromR, $fromC, $toR, $toC);

                $color = $partie->getJoueurActif()->getCouleur();

                if (
                    $actionCapaci->isTypeWin($color) ||
                    $actionCapaci->isBlockedWin($color)
                ) {
                    $_SESSION['etat'] = 'VICTOIRE';
                    $_SESSION['gagnant'] = $partie->getJoueurActif();
                } else {
                    $partie->tourSuivant();
                    $_SESSION['etat'] = 'CHOIX_PIECE';
                }

                $_SESSION['partie'] = $partie;
            } else {
                // coup invalide → retour choix pièce
                $_SESSION['etat'] = 'CHOIX_PIECE';
            }
        } else {
            $_SESSION['etat'] = 'CHOIX_PIECE';
        }

        header("Location: index.php");
        exit;

    case 'VICTOIRE':
        $htmlOutput = CapaciUIGenerator::genererPageVictoire(
            $partie,
            $_SESSION['gagnant']
        );
        break;

    default:
        $_SESSION['etat'] = 'CHOIX_PIECE';
        $htmlOutput = CapaciUIGenerator::genererPageDebutTour($partie);
}

echo $htmlOutput;
