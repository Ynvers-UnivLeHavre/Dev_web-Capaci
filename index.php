<?php
/* =======================================================
 * ROUTEUR D'AFFICHAGE PRINCIPAL (GET)
 * ======================================================= */

require_once __DIR__ . '/vendor/autoload.php';

use App\View\CapaciUIGenerator;
use App\Model\PDOCapaci;
use App\Model\PartieCapaci;

/* ===== Session ===== */
session_start();

// Gestion du redémarrage/déconnexion d'urgence
if (isset($_GET['restart'])) {
	session_unset();
	session_destroy();
	header("Location: index.php");
	exit;
}

// 1. Protection : redirection vers login si non identifié
if (!isset($_SESSION['joueur'])) {
	$erreur = $_SESSION['erreur_login'] ?? '';
	unset($_SESSION['erreur_login']);
	echo CapaciUIGenerator::genererPageLogin($erreur);
	exit;
}

$joueurActuel = $_SESSION['joueur'];
$pdoCapaci = PDOCapaci::getInstance();

// 2. Affichage du Salon (Home) par défaut, si pas d'ID de partie
if (!isset($_GET['id'])) {
	$enAttente = $pdoCapaci->getPartiesEnAttente();
	$enCours = $pdoCapaci->getPartiesEnCours($joueurActuel);
	$terminees = $pdoCapaci->getPartiesTerminees($joueurActuel);

	echo CapaciUIGenerator::genererPageHome($enAttente, $enCours, $terminees, $joueurActuel->getPseudo());
	exit;
}

// 3. Affichage d'une Partie spécifique
$id_partie = (int) $_GET['id'];
$partieRow = $pdoCapaci->getPartieById($id_partie);

if (!$partieRow) {
	echo "<p>Partie introuvable. <a href='index.php'>Retour au salon</a></p>";
	exit;
}

// Reconstruire l'objet PartieCapaci depuis le JSON en BD
$partie = PartieCapaci::jsonDeSerialize(json_decode($partieRow['json_data'], true));
$etatPartieBDD = $partieRow['etat_partie'];

// Gérer l'état local du tour (pour la sélection de la destination)
// Si le joueur est inactif ou si c'est fini, on montre juste le plateau
$estJoueurActif = ($joueurActuel->getPseudo() === $partie->getJoueurActif()->getPseudo());
$etatTour = $_SESSION['etat_tour'] ?? 'CHOIX_PIECE'; // CHOIX_PIECE, CHOIX_DESTINATION, CONFIRMATION

if ($etatPartieBDD === 'ATTENTE') {
	echo "<p>En attente d'un adversaire... <a href='index.php'>Retour au salon</a></p>";
	echo CapaciUIGenerator::genererPageDebutTour($partie); // Mode lecture seule via CSS possible
	exit;
}

if ($etatPartieBDD === 'TERMINEE') {
	$gagnantRow = $pdoCapaci->getPartieById($id_partie);
	// On triche un peu en reconstruisant un joueur gagnant temporaire
	$gagnantPseudo = $gagnantRow['gagnant'] ?? 'Inconnu';
	$gagnant = new \App\Model\Joueur($gagnantPseudo, 0);
	echo CapaciUIGenerator::genererPageVictoire($partie, $gagnant);
	exit;
}

// --- Partie en Cours (EN_COURS) ---
if (!$estJoueurActif) {
	echo "<p>Au tour de l'adversaire de jouer... <a href='index.php'>Retour au salon</a></p>";
	echo CapaciUIGenerator::genererPageDebutTour($partie);
	exit;
}

// C'est à notre tour
switch ($etatTour) {
	case 'CHOIX_PIECE':
		echo CapaciUIGenerator::genererPageDebutTour($partie);
		break;
	case 'CHOIX_DESTINATION':
		echo CapaciUIGenerator::genererPageFinTour($partie, $_SESSION['x_orig'] ?? 0, $_SESSION['y_orig'] ?? 0);
		break;
	case 'CONFIRMATION':
		echo CapaciUIGenerator::genererPageConfirmation($partie, $_SESSION['x_orig'] ?? 0, $_SESSION['y_orig'] ?? 0, $_SESSION['x_dest'] ?? 0, $_SESSION['y_dest'] ?? 0);
		break;
	default:
		echo CapaciUIGenerator::genererPageDebutTour($partie);
}
