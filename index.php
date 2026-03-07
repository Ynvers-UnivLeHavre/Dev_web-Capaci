<?php
require_once __DIR__ . '/vendor/autoload.php';

use App\Controller\AuthController;
use App\Controller\HomeController;
use App\Controller\GameController;

session_start();

if (isset($_GET['restart'])) {
	$auth = new AuthController();
	$auth->logout();
}

if (!isset($_SESSION['joueur'])) {
	$erreur = $_SESSION['erreur_login'] ?? '';
	unset($_SESSION['erreur_login']);
	echo \App\View\CapaciUIGenerator::genererPageLogin($erreur);
	exit;
}

$joueurActuel = $_SESSION['joueur'];

if (!isset($_GET['id'])) {
	$homeController = new HomeController();
	$homeController->index($joueurActuel);
	exit;
}

$id_partie = (int) $_GET['id'];
$gameController = new GameController();
$gameController->voirPartie($joueurActuel, $id_partie);
exit;
