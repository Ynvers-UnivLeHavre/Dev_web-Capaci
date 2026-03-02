<?php

namespace App\View;

use App\Model\PartieCapaci;
use App\Model\Joueur;
use App\Model\ActionCapaci;

/**
 * Classe CapaciUIGenerator
 * Responsable de la génération des pages HTML complètes du jeu.
 */
class CapaciUIGenerator
{
	/**
	 * Génère l'en-tête HTML commun.
	 * @param string $titre Titre de la page
	 * @return string
	 */
	private static function genererEnTete(string $titre): string
	{
		return <<<HTML
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>{$titre}</title>
    <link rel="stylesheet" href="public/css/style.css">
</head>
<body>
    <div class="game-container">
        <h1>Capaci</h1>
HTML;
	}

	/**
	 * Génère le pied de page HTML commun.
	 * @return string
	 */
	private static function genererPiedDePage(): string
	{
		return <<<HTML
    </div>
</body>
</html>
HTML;
	}

	/**
	 * Génère le code HTML du plateau en fonction de l'état demandé.
	 * 
	 * @param PartieCapaci $partie La partie en cours.
	 * @param array $context Contexte pour déterminer l'état des cases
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
	 * Le joueur actif doit cliquer sur une de SES pièces.
	 */
	public static function genererPageDebutTour(PartieCapaci $partie): string
	{
		$joueurActif = $partie->getJoueurActif();
		$nomJoueur = htmlspecialchars($joueurActif->getPseudo());
		$couleurJoueur = ($joueurActif->getCouleur() === Joueur::WHITE) ? "Blanc" : "Noir";

		$html = self::genererEnTete("Tour de $nomJoueur");
		$html .= "<div class='message'>C'est à $nomJoueur ($couleurJoueur) de jouer.</div>";
		$html .= "<div class='instructions'>Sélectionnez une de vos pièces à déplacer.</div>";

		$html .= '<form method="POST" action="action.php">';
		$html .= '<input type="hidden" name="action" value="selection_piece">';

		$actionCapaci = new ActionCapaci($partie->getPlateau());

		$context = [
			'phase' => CaseCapaciUI::PHASE_SELECTION,
			'joueurActif' => $joueurActif,
			'actionCapaci' => $actionCapaci
		];
		$html .= self::genererPlateauHTML($partie, $context);

		$html .= '</form>';
		$html .= self::genererPiedDePage();
		return $html;
	}

	/**
	 * Page 2: Fin du tour - Sélection de la destination.
	 * La pièce sélectionnée est en (xOrig, yOrig).
	 */
	public static function genererPageFinTour(PartieCapaci $partie, int $xOrig, int $yOrig): string
	{
		$html = self::genererEnTete("Choix destination");
		$html .= "<div class='message'>Choisissez la case de destination.</div>";

		$html .= '<form method="POST" action="action.php">';
		$html .= '<input type="hidden" name="action" value="choix_destination">';
		$html .= '<input type="hidden" name="x_orig" value="' . $xOrig . '">';
		$html .= '<input type="hidden" name="y_orig" value="' . $yOrig . '">';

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
			'possibleMoves' => $possibleMoves
		];

		$html .= self::genererPlateauHTML($partie, $context);

		$html .= '</form>';
		$html .= self::genererPiedDePage();
		return $html;
	}

	/**
	 * Page 3: Confirmation du déplacement.
	 */
	public static function genererPageConfirmation(PartieCapaci $partie, int $xOrig, int $yOrig, int $xDest, int $yDest): string
	{
		$html = self::genererEnTete("Confirmation");
		$html .= "<div class='message'>Confirmez-vous ce déplacement ?</div>";
		$html .= "<p>De ($xOrig, $yOrig) vers ($xDest, $yDest)</p>";

		$html .= '<form method="POST" action="action.php">';
		$html .= '<input type="hidden" name="action" value="confirmer_deplacement">';
		$html .= '<input type="hidden" name="x_orig" value="' . $xOrig . '">';
		$html .= '<input type="hidden" name="y_orig" value="' . $yOrig . '">';
		$html .= '<input type="hidden" name="x_dest" value="' . $xDest . '">';
		$html .= '<input type="hidden" name="y_dest" value="' . $yDest . '">';

		$html .= '<button type="submit" name="confirmer" value="oui">OUI, Confirmer</button> ';
		$html .= '<button type="submit" name="confirmer" value="non">NON, Annuler</button>';

		$html .= '</form>';

		// On affiche le plateau en lecture seule pour contexte
		$html .= "<div style='opacity:0.7; pointer-events:none;'>"; // Désactivé visuellement
		// Phase Confirmation : rien n'est actif
		$context = ['phase' => CaseCapaciUI::PHASE_CONFIRMATION, 'joueurActif' => $partie->getJoueurActif()];
		$html .= self::genererPlateauHTML($partie, $context);
		$html .= "</div>";

		$html .= self::genererPiedDePage();
		return $html;
	}

	/**
	 * Page 4: Victoire.
	 */
	public static function genererPageVictoire(PartieCapaci $partie, Joueur $gagnant): string
	{
		$html = self::genererEnTete("Victoire !");
		$nomGagnant = htmlspecialchars($gagnant->getPseudo());

		$html .= "<div class='message' style='color: green; font-size: 2em;'>VICTOIRE de $nomGagnant !</div>";
		$html .= "<p><a href='?restart=1'>Rejouer une partie</a></p>";

		$html .= "<div style='pointer-events:none;'>";
		// Phase Victoire : rien n'est actif
		$context = ['phase' => CaseCapaciUI::PHASE_VICTOIRE, 'joueurActif' => $partie->getJoueurActif()];
		$html .= self::genererPlateauHTML($partie, $context);
		$html .= "</div>";

		$html .= self::genererPiedDePage();
		return $html;
	}
}
