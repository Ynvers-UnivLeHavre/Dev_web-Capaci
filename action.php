<?php
require_once __DIR__ . '/vendor/autoload.php';

use App\Controller\AuthController;
use App\Controller\GameController;

session_start();

$action = $_POST['action'] ?? ($_GET['action'] ?? null);

// 1. Unauthenticated Actions
if ($action === 'login') {
	(new AuthController())->login();
}

if ($action === 'logout') {
	(new AuthController())->logout();
}

// Ensure Authentication
if (!isset($_SESSION['joueur'])) {
	header("Location: index.php");
	exit;
}

$joueurActuel = $_SESSION['joueur'];
$gameController = new GameController();

// 2. Game Lifecycle APIs
if ($action === 'creer_partie') {
	$gameController->creerPartie($joueurActuel);
}

if ($action === 'rejoindre_partie') {
	$gameController->rejoindrePartie($joueurActuel);
}

// 3. In-Game Actions
$id_partie = (int) ($_POST['id_partie'] ?? $_GET['id'] ?? 0);

if ($id_partie > 0) {
	if ($action === 'api_status') {
		$gameController->apiStatus($id_partie);
		exit;
	}

	if ($action === 'abandonner_partie') {
		$gameController->abandonnerPartie($joueurActuel, $id_partie);
	}

	if (in_array($action, ['selection_piece', 'choix_destination', 'confirmer_deplacement'])) {
		$gameController->gererTour($joueurActuel, $id_partie, $action);
	}
}

// Fallback
header("Location: index.php" . ($id_partie > 0 ? "?id=" . $id_partie : ""));
exit;
