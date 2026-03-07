<?php
namespace App\Controller;

use App\Model\PDOCapaci;

/**
 * Contrôleur d'Authentification
 * Gère la connexion, la création de compte à la volée, et la déconnexion des joueurs.
 */
class AuthController
{
	public function login(): void
	{
		$pseudo = trim($_POST['pseudo'] ?? '');
		$password = $_POST['password'] ?? '';

		if (empty($pseudo) || empty($password)) {
			$_SESSION['erreur_login'] = "Pseudo ou mot de passe invalide.";
		} else {
			$pdo = PDOCapaci::getInstance();
			$joueur = $pdo->authenticateOrCreateJoueur($pseudo, $password);

			if ($joueur) {
				$_SESSION['joueur'] = $joueur;
			} else {
				$_SESSION['erreur_login'] = "Mot de passe incorrect.";
			}
		}
		header("Location: index.php?page=login");
		exit;
	}

	public function logout(): void
	{
		session_unset();
		session_destroy();
		header("Location: index.php");
		exit;
	}
}
