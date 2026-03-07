<?php
require_once __DIR__ . '/vendor/autoload.php';

use App\Model\PartieCapaci;
use App\Model\ActionCapaci;
use App\Model\PDOCapaci;

session_start();

$action = $_POST['action'] ?? ($_GET['action'] ?? null);
$pdo = PDOCapaci::getInstance();

// 1. Actions Hors-Partie
if ($action === 'login') {
	$pseudo = trim($_POST['pseudo'] ?? '');
	if (empty($pseudo)) {
		$_SESSION['erreur_login'] = "Pseudo invalide.";
	} else {
		$_SESSION['joueur'] = $pdo->logInOrCreateJoueur($pseudo);
	}
	header("Location: index.php");
	exit;
}

if ($action === 'logout') {
	session_unset();
	session_destroy();
	header("Location: index.php");
	exit;
}

if (!isset($_SESSION['joueur'])) {
	header("Location: index.php");
	exit;
}

$joueurActuel = $_SESSION['joueur'];

if ($action === 'creer_partie') {
	$id = $pdo->creerPartieEnAttente($joueurActuel);
	header("Location: index.php?id=" . $id);
	exit;
}

if ($action === 'rejoindre_partie') {
	$id_partie = (int) $_POST['id_partie'];
	$pdo->rejoindrePartie($id_partie, $joueurActuel);
	// On redémarre la machine à états pour le nouveau tour
	$_SESSION['etat_tour'] = 'CHOIX_PIECE';
	header("Location: index.php?id=" . $id_partie);
	exit;
}

// 2. Actions en cours de Partie
$id_partie = (int) ($_POST['id_partie'] ?? 0);
if ($id_partie <= 0) {
	header("Location: index.php");
	exit;
}

$partieRow = $pdo->getPartieById($id_partie);
if (!$partieRow) {
	header("Location: index.php");
	exit;
}

$partie = PartieCapaci::jsonDeSerialize(json_decode($partieRow['json_data'], true));
$actionCapaci = new ActionCapaci($partie->getPlateau());

$etatTour = $_SESSION['etat_tour'] ?? 'CHOIX_PIECE';

switch ($etatTour) {
	case 'CHOIX_PIECE':
		if ($action === 'selection_piece' && isset($_POST['coords'])) {
			[$x, $y] = array_map('intval', explode(',', $_POST['coords']));
			$_SESSION['x_orig'] = $x;
			$_SESSION['y_orig'] = $y;
			$_SESSION['etat_tour'] = 'CHOIX_DESTINATION';
		}
		break;

	case 'CHOIX_DESTINATION':
		if ($action === 'choix_destination' && isset($_POST['coords'])) {
			[$xDest, $yDest] = array_map('intval', explode(',', $_POST['coords']));

			$pieceCliquee = $partie->getPlateau()->getPiece($yDest, $xDest);
			if ($pieceCliquee && $pieceCliquee->getCouleur() === $partie->getJoueurActif()->getCouleur()) {
				$_SESSION['x_orig'] = $xDest;
				$_SESSION['y_orig'] = $yDest;
				$_SESSION['etat_tour'] = 'CHOIX_DESTINATION';
			} else {
				$_SESSION['x_dest'] = $xDest;
				$_SESSION['y_dest'] = $yDest;
				$_SESSION['etat_tour'] = 'CONFIRMATION';
			}
		} elseif ($action === 'selection_piece' && isset($_POST['coords'])) {
			// Le joueur décide de changer d'avis et clique sur un de ses autres pions
			[$x, $y] = array_map('intval', explode(',', $_POST['coords']));
			$_SESSION['x_orig'] = $x;
			$_SESSION['y_orig'] = $y;
			$_SESSION['etat_tour'] = 'CHOIX_DESTINATION';
		} else {
			$_SESSION['etat_tour'] = 'CHOIX_PIECE';
		}
		break;

	case 'CONFIRMATION':
		if ($action === 'confirmer_deplacement' && isset($_POST['confirmer']) && $_POST['confirmer'] === 'oui') {
			$fromR = (int) $_SESSION['y_orig'];
			$fromC = (int) $_SESSION['x_orig'];
			$toR = (int) $_SESSION['y_dest'];
			$toC = (int) $_SESSION['x_dest'];

			if ($actionCapaci->isValideMove($fromR, $fromC, $toR, $toC)) {
				// Mouvement
				$actionCapaci->movePiece($fromR, $fromC, $toR, $toC);
				$color = $partie->getJoueurActif()->getCouleur();

				if ($actionCapaci->isTypeWin($color) || $actionCapaci->isBlockedWin($color)) {
					// Fin de partie
					$gagnant_id = $joueurActuel->getId();
					$pdo->sauvegarderPartie($id_partie, $partie, 'TERMINEE', $gagnant_id);
				} else {
					// Tour suivant
					$partie->tourSuivant();
					$_SESSION['etat_tour'] = 'CHOIX_PIECE';
					$pdo->sauvegarderPartie($id_partie, $partie, 'EN_COURS');
				}
			} else {
				$_SESSION['etat_tour'] = 'CHOIX_PIECE';
			}
		} else {
			$_SESSION['etat_tour'] = 'CHOIX_PIECE';
		}
		break;
}

// 3. Cas spécial : Abandon
if ($action === 'abandonner_partie') {
	// Le gagnant est l'autre joueur de la partie
	$createur_id = $partieRow['createur_id'];
	$adversaire_id = $partieRow['adversaire_id'];
	$gagnant_id = ($joueurActuel->getId() == $createur_id) ? $adversaire_id : $createur_id;

	$pdo->sauvegarderPartie($id_partie, $partie, 'TERMINEE', $gagnant_id);
	header("Location: index.php?id=" . $id_partie);
	exit;
}

header("Location: index.php?id=" . $id_partie);
exit;
