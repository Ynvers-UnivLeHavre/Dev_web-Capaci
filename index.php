<?php
/**
 * Point d'entrée unique – Jeu Capaci
 * Affichage
 */

ini_set('display_errors', 1);
error_reporting(E_ALL);

/* ===== Chargement de l'autoloader ===== */
require_once __DIR__ . '/vendor/autoload.php';

use App\Model\PartieCapaci;
use App\View\CapaciUIGenerator;

/* ===== Session ===== */
session_start();

// Gestion du redémarrage (explicite via ?restart=1)
if (isset($_GET['restart'])) {
	session_unset();
	session_destroy();
	header("Location: index.php");
	exit;
}

/* ===== Initialisation de la partie ===== */
if (!isset($_SESSION['partie'])) {
	$_SESSION['partie'] = new PartieCapaci("Joueur Blanc", "Joueur Noir");
	$_SESSION['etat'] = 'CHOIX_PIECE';
}

$partie = $_SESSION['partie'];
$etat = $_SESSION['etat'];

$htmlOutput = '';

switch ($etat) {
	case 'CHOIX_PIECE':
		$htmlOutput = CapaciUIGenerator::genererPageDebutTour($partie);
		break;

	case 'CHOIX_DESTINATION':
		// x_orig et y_orig devraient être dans la session si on est ici
		$htmlOutput = CapaciUIGenerator::genererPageFinTour($partie, $_SESSION['x_orig'] ?? 0, $_SESSION['y_orig'] ?? 0);
		break;

	case 'CONFIRMATION':
		$htmlOutput = CapaciUIGenerator::genererPageConfirmation(
			$partie,
			$_SESSION['x_orig'] ?? 0,
			$_SESSION['y_orig'] ?? 0,
			$_SESSION['x_dest'] ?? 0,
			$_SESSION['y_dest'] ?? 0
		);
		break;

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
