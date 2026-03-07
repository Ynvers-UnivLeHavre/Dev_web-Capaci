<?php
/**
 * Routeur Frontal (Point d'entrée principal)
 * Gère l'affichage des vues (GET) et la redirection vers les bons contrôleurs.
 */
require_once __DIR__ . '/vendor/autoload.php';

// Charger les variables d'environnement
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->safeLoad();

use App\Controller\AuthController;
use App\Controller\HomeController;
use App\Controller\GameController;

session_start();

// Déconnexion d'urgence via l'URL (?restart=true)
if (isset($_GET['restart'])) {
	$auth = new AuthController();
	$auth->logout();
}

// Vérification de l'authentification : si non connecté, on vérifie quelle page afficher
if (!isset($_SESSION['joueur'])) {
	$page = $_GET['page'] ?? 'rules';

	if ($page === 'login') {
		$erreur = $_SESSION['erreur_login'] ?? '';
		unset($_SESSION['erreur_login']);
		echo \App\View\CapaciUIGenerator::genererPageLogin($erreur);
	} else {
		echo \App\View\CapaciUIGenerator::genererPageRules();
	}
	exit;
}

$joueurActuel = $_SESSION['joueur'];

// Si aucun ID de partie n'est fourni, on affiche le Salon (Home)
if (!isset($_GET['id'])) {
	$homeController = new HomeController();
	$homeController->index($joueurActuel);
	exit;
}

// Si un ID de partie est fourni, on délègue l'affichage au contrôleur de jeu
$id_partie = (int) $_GET['id'];
$gameController = new GameController();
$gameController->voirPartie($joueurActuel, $id_partie);
exit;
