<?php
/**
 * Contrôleur des actions – Jeu Capaci
 * Traitement des requêtes POST et machine à état
 */

ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/vendor/autoload.php';

use App\Model\PartieCapaci;
use App\Model\ActionCapaci;

session_start();

// Si la session n'est pas initialisée ou si ce n'est pas une requête POST, on redirige vers l'accueil
if (!isset($_SESSION['partie']) || !isset($_POST['action'])) {
	header("Location: index.php");
	exit;
}

$partie = $_SESSION['partie'];
$etat = $_SESSION['etat'] ?? 'CHOIX_PIECE';
$action = $_POST['action'];

$actionCapaci = new ActionCapaci($partie->getPlateau());

switch ($etat) {
	case 'CHOIX_PIECE':
		if ($action === 'selection_piece' && isset($_POST['coords'])) {
			[$x, $y] = array_map('intval', explode(',', $_POST['coords']));
			$_SESSION['x_orig'] = $x;
			$_SESSION['y_orig'] = $y;
			$_SESSION['etat'] = 'CHOIX_DESTINATION';
		}
		break;

	case 'CHOIX_DESTINATION':
		if ($action === 'choix_destination' && isset($_POST['coords'])) {
			[$xDest, $yDest] = array_map('intval', explode(',', $_POST['coords']));

			// Si on clique sur une autre de nos pièces, on change la sélection
			$pieceCliquee = $partie->getPlateau()->getPiece($yDest, $xDest);
			if ($pieceCliquee && $pieceCliquee->getCouleur() === $partie->getJoueurActif()->getCouleur()) {
				$_SESSION['x_orig'] = $xDest;
				$_SESSION['y_orig'] = $yDest;
				$_SESSION['etat'] = 'CHOIX_DESTINATION';
			} else {
				// Sinon, c'est une destination normale
				$_SESSION['x_dest'] = $xDest;
				$_SESSION['y_dest'] = $yDest;
				$_SESSION['etat'] = 'CONFIRMATION';
			}
		} else {
			$_SESSION['etat'] = 'CHOIX_PIECE';
		}
		break;

	case 'CONFIRMATION':
		if ($action === 'confirmer_deplacement' && isset($_POST['confirmer']) && $_POST['confirmer'] === 'oui') {
			$fromR = $_SESSION['y_orig'];
			$fromC = $_SESSION['x_orig'];
			$toR = $_SESSION['y_dest'];
			$toC = $_SESSION['x_dest'];

			if ($actionCapaci->isValideMove($fromR, $fromC, $toR, $toC)) {
				$actionCapaci->movePiece($fromR, $fromC, $toR, $toC);
				$color = $partie->getJoueurActif()->getCouleur();

				if ($actionCapaci->isTypeWin($color) || $actionCapaci->isBlockedWin($color)) {
					$_SESSION['etat'] = 'VICTOIRE';
					$_SESSION['gagnant'] = $partie->getJoueurActif();
				} else {
					$partie->tourSuivant();
					$_SESSION['etat'] = 'CHOIX_PIECE';
				}
				$_SESSION['partie'] = $partie;
			} else {
				$_SESSION['etat'] = 'CHOIX_PIECE';
			}
		} else {
			$_SESSION['etat'] = 'CHOIX_PIECE';
		}
		break;
}

// Sauvegarde l'état de la partie APRÈS ses potentielles modifications (ex: selections temporaires ignorées, mais utile pour s'assurer que PHP sérialise l'objet s'il a changé)
$_SESSION['partie'] = $partie;

header("Location: index.php");
exit;
