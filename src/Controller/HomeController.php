<?php
namespace App\Controller;

use App\Model\PDOCapaci;
use App\View\CapaciUIGenerator;
use App\Model\Joueur;

class HomeController
{
	public function index(Joueur $joueurActuel): void
	{
		$pdoCapaci = PDOCapaci::getInstance();
		$erreur_join = $_SESSION['erreur_join'] ?? '';
		unset($_SESSION['erreur_join']);

		$enCours = $pdoCapaci->getPartiesEnCours($joueurActuel);
		$terminees = $pdoCapaci->getPartiesTerminees($joueurActuel);

		echo CapaciUIGenerator::genererPageHome($erreur_join, $enCours, $terminees, $joueurActuel->getPseudo());
	}
}
