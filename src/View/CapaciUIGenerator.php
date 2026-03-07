<?php

namespace App\View;

use App\Model\PartieCapaci;
use App\Model\Joueur;
use App\Model\ActionCapaci;

/**
 * Moteur de Rendu des Vues (View Generator)
 * Construit dynamiquement l'interface HTML du jeu en s'appuyant sur les templates.
 * Agit comme la couche "Vue" du pattern MVC, transformant l'état PHP en interface visuelle interactive.
 */
class CapaciUIGenerator
{
	/**
	 * Fonction générique pour rendre un template HTML.
	 */
	private static function renderTemplate(string $templateName, array $vars = []): string
	{
		extract($vars);
		ob_start();
		require __DIR__ . '/../../templates/html/' . $templateName . '.php';
		return ob_get_clean();
	}

	/**
	 * Page des règles du jeu (Landing Page)
	 */
	public static function genererPageRules(): string
	{
		return self::renderTemplate('rules', [
			'titre' => 'Règles du jeu - Capaci'
		]);
	}

	/**
	 * Page d'authentification (login)
	 */
	public static function genererPageLogin(string $erreur = ""): string
	{
		return self::renderTemplate('login', [
			'titre' => 'Connexion',
			'erreur' => $erreur
		]);
	}

	/**
	 * Page du salon de jeu (Home)
	 */
	public static function genererPageHome(string $erreurJoin, array $enCours, array $terminees, string $pseudoJoueur): string
	{
		return self::renderTemplate('home', [
			'titre' => 'Salon de jeu - ' . htmlspecialchars($pseudoJoueur),
			'erreurJoin' => $erreurJoin,
			'enCours' => $enCours,
			'terminees' => $terminees,
			'pseudoJoueur' => $pseudoJoueur
		]);
	}

	/**
	 * Génère le code HTML du plateau.
	 */
	private static function genererPlateauHTML(PartieCapaci $partie, array $context): string
	{
		$html = '<div class="plateau">';
		$plateau = $partie->getPlateau();

		for ($y = 0; $y < $plateau->NBROWS; $y++) {
			for ($x = 0; $x < $plateau->NBCOLS; $x++) {
				$piece = $plateau->getPiece($y, $x);
				$html .= CaseCapaciUI::genererCase($x, $y, $piece, $context);
			}
		}
		$html .= '</div>';
		return $html;
	}

	/**
	 * Page 1: Début du tour - Sélection de la pièce.
	 */
	public static function genererPageDebutTour(PartieCapaci $partie, int $autoRefresh = 0, string $pseudoJoueur = ""): string
	{
		$joueurActif = $partie->getJoueurActif();
		$nomJoueur = htmlspecialchars($joueurActif->getPseudo());
		$couleurJoueur = ($joueurActif->getCouleur() === Joueur::WHITE) ? "Rouge" : "Bleu";

		$actionCapaci = new ActionCapaci($partie->getPlateau());
		$context = [
			'phase' => CaseCapaciUI::PHASE_SELECTION,
			'joueurActif' => $joueurActif,
			'actionCapaci' => $actionCapaci
		];

		$plateauHtml = self::genererPlateauHTML($partie, $context);

		return self::renderTemplate('debut_tour', [
			'titre' => 'Tour de ' . $nomJoueur,
			'nomJoueur' => $nomJoueur,
			'couleurJoueur' => $couleurJoueur,
			'id_partie' => $_GET['id'] ?? 0,
			'plateauHtml' => $plateauHtml,
			'autoRefresh' => $autoRefresh,
			'pseudoJoueur' => $pseudoJoueur
		]);
	}

	/**
	 * Page 2: Fin du tour - Sélection de la destination.
	 */
	public static function genererPageFinTour(PartieCapaci $partie, int $xOrig, int $yOrig, int $id_partie): string
	{
		$joueurActif = $partie->getJoueurActif();
		$actionCapaci = new ActionCapaci($partie->getPlateau());

		$possibleMovesData = $actionCapaci->getPossibleMoves($yOrig, $xOrig);
		$possibleMoves = [];
		foreach ($possibleMovesData as $m) {
			$possibleMoves[] = "{$m['c']},{$m['r']}";
		}

		$context = [
			'phase' => CaseCapaciUI::PHASE_DESTINATION,
			'joueurActif' => $joueurActif,
			'selection' => ['x' => $xOrig, 'y' => $yOrig],
			'possibleMoves' => $possibleMoves,
			// NOUVEAUTÉ POUR LE CHANGEMENT DE PIÈCE
			'actionCapaci' => $actionCapaci
		];

		$plateauHtml = self::genererPlateauHTML($partie, $context);

		return self::renderTemplate('fin_tour', [
			'titre' => 'Choix destination',
			'id_partie' => $id_partie,
			'xOrig' => $xOrig,
			'yOrig' => $yOrig,
			'plateauHtml' => $plateauHtml
		]);
	}

	/**
	 * Page 3: Confirmation du déplacement.
	 */
	public static function genererPageConfirmation(PartieCapaci $partie, int $xOrig, int $yOrig, int $xDest, int $yDest, int $id_partie): string
	{
		$context = ['phase' => CaseCapaciUI::PHASE_CONFIRMATION, 'joueurActif' => $partie->getJoueurActif()];
		$plateauHtml = self::genererPlateauHTML($partie, $context);

		return self::renderTemplate('confirmation', [
			'titre' => 'Confirmation',
			'id_partie' => $id_partie,
			'xOrig' => $xOrig,
			'yOrig' => $yOrig,
			'xDest' => $xDest,
			'yDest' => $yDest,
			'plateauHtml' => $plateauHtml
		]);
	}

	/**
	 * Page 4: Victoire.
	 */
	public static function genererPageVictoire(PartieCapaci $partie, Joueur $gagnant, bool $isWinner): string
	{
		$context = ['phase' => CaseCapaciUI::PHASE_VICTOIRE, 'joueurActif' => $partie->getJoueurActif()];
		$plateauHtml = self::genererPlateauHTML($partie, $context);

		return self::renderTemplate('victoire', [
			'titre' => $isWinner ? 'Victoire !' : 'Défaite...',
			'nomGagnant' => $gagnant->getPseudo(),
			'plateauHtml' => $plateauHtml,
			'isWinner' => $isWinner
		]);
	}
}
