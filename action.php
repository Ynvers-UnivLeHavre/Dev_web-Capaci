<?php
/**
 * Routeur d'Actions (Traitement des requêtes)
 * Reçoit toutes les requêtes POST et les requêtes GET avec une action spécifique.
 * Modifie l'état de l'application (BDD, Session) puis redirige vers index.php.
 */
require_once __DIR__ . '/vendor/autoload.php';

// Charger les variables d'environnement
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->safeLoad();

use App\Controller\AuthController;
use App\Controller\GameController;

session_start();

$action = $_POST['action'] ?? ($_GET['action'] ?? null);

// 1. Actions publiques (Non-authentifié)
if ($action === 'login') {
	(new AuthController())->login();
}

if ($action === 'logout') {
	(new AuthController())->logout();
}

// Bloquer tout accès aux actions suivantes si non connecté
if (!isset($_SESSION['joueur'])) {
	header("Location: index.php");
	exit;
}

$joueurActuel = $_SESSION['joueur'];
$gameController = new GameController();

// 2. Actions de gestion de partie (Création / Rejoindre)
if ($action === 'creer_partie') {
	$gameController->creerPartie($joueurActuel);
}

if ($action === 'rejoindre_partie') {
	$gameController->rejoindrePartie($joueurActuel);
}

// 3. Actions intra-partie (Pendant le jeu)
$id_partie = (int) ($_POST['id_partie'] ?? $_GET['id'] ?? 0);

if ($id_partie > 0) {
	// API Ajax pour rafraîchir le statut de la partie 
	if ($action === 'api_status') {
		$gameController->apiStatus($id_partie);
		exit;
	}

	if ($action === 'abandonner_partie') {
		$gameController->abandonnerPartie($joueurActuel, $id_partie);
	}

	// Actions de mouvement sur le plateau
	if (in_array($action, ['selection_piece', 'choix_destination', 'confirmer_deplacement'])) {
		$gameController->gererTour($joueurActuel, $id_partie, $action);
	}
}

// Redirection de sécurité (si aucune action ne correspond)
header("Location: index.php" . ($id_partie > 0 ? "?id=" . $id_partie : ""));
exit;
