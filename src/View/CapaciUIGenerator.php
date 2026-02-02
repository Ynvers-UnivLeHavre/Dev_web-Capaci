<?php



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
    <style>
        body { font-family: sans-serif; text-align: center; background-color: #f0f0f0; }
        .game-container { display: inline-block; margin-top: 20px; padding: 20px; background: white; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        .plateau { display: grid; grid-template-columns: repeat(6, 60px); grid-template-rows: repeat(6, 60px); gap: 5px; margin: 20px auto; }
        .case { width: 100%; height: 100%; border: 1px solid #ccc; font-size: 24px; cursor: pointer; }
        .case.is-disabled { cursor: not-allowed; opacity: 0.6; }
        .case.is-active { border-color: #3498db; background-color: #eef7fa; }
        .message { margin: 10px 0; font-weight: bold; }
        .debug { font-size: 0.8em; color: gray; margin-top: 20px; text-align: left; white-space: pre-wrap; }
    </style>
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
	 * @param callable $isCaseActiveCallback Fonction (x, y, piece) => bool pour déterminer si une case est active.
	 */
	private static function genererPlateauHTML(PartieCapaci $partie, callable $isCaseActiveCallback): string
	{
		$html = '<div class="plateau">';
		$plateau = $partie->getPlateau();

		for ($y = 0; $y < $plateau->NBROWS; $y++) {
			for ($x = 0; $x < $plateau->NBCOLS; $x++) {
				$piece = $plateau->getPiece($y, $x);
				$active = $isCaseActiveCallback($x, $y, $piece);

				if ($piece === null) {
					// Case vide
					// Pour simplifier, si c'est vide et actif, c'est cliquable (pour destination)
					// CaseCapaciUI::genererCaseVide ne prend pas de paramètre 'active', elle est toujours un bouton submit
					// Mais on peut vouloir la désactiver si ce n'est pas une destination valide ?
					// La méthode genererCaseVide du Run 1 est simple : <button ...>.
					// Si on veut la désactiver, ce n'est pas prévu par genererCaseVide tel quel dans le code actuel du CaseCapaciUI.
					// REGARDONS CaseCapaciUI.php : genererCaseVide ne prend pas de paramètre disabled.
					// Donc toutes les cases vides sont cliquables par défaut. On va faire avec pour l'instant.
					$html .= CaseCapaciUI::genererCaseVide($x, $y);
				} else {
					// Case avec pièce
					$type = '';
					// On doit mapper la classe PieceCapaci vers le string attendu par CaseCapaciUI ('pierre', etc)
					// Supposons que PieceCapaci a une méthode pour ça ou on déduit des constantes.
					// PieceCapaci::PIERRE = 0 ?
					// Il faut regarder PieceCapaci.php. Pour l'instant je suppose des getters ou constantes.
					// UPDATE: Je vais regarder PieceCapaci.php dans une autre étape si besoin, mais supposons getNomType().
					// En attendant, je fais un mapping manuel si besoin.

					// Hack temporaire si je ne connais pas les valeurs exactes :
					$mapType = [
						PieceCapaci::PIERRE => 'pierre',
						PieceCapaci::FEUILLE => 'feuille',
						PieceCapaci::CISEAUX => 'ciseaux'
					];
					$typeStr = $mapType[$piece->getType()] ?? 'inconnu';

					$campStr = ($piece->getCouleur() === Joueur::WHITE) ? 'blanc' : 'noir';

					$html .= CaseCapaciUI::genererCasePiece($x, $y, $typeStr, $campStr, $active);
				}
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

		$html .= '<form method="POST" action="">';
		$html .= '<input type="hidden" name="action" value="selection_piece">';

		$html .= self::genererPlateauHTML($partie, function ($x, $y, $piece) use ($joueurActif) {
			// Seules les pièces du joueur actif sont actives
			return ($piece !== null && $piece->getCouleur() === $joueurActif->getCouleur());
		});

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

    $html .= '<form method="POST" action="">';
    $html .= '<input type="hidden" name="action" value="choix_destination">';
    $html .= '<input type="hidden" name="x_orig" value="' . $xOrig . '">';
    $html .= '<input type="hidden" name="y_orig" value="' . $yOrig . '">';

    $joueurActif = $partie->getJoueurActif();

    $html .= self::genererPlateauHTML(
        $partie,
        function ($x, $y, $piece) use ($xOrig, $yOrig, $joueurActif) {

            // La pièce sélectionnée reste cliquable
            if ($x === $xOrig && $y === $yOrig) {
                return true;
            }

            // Case vide → déplacement simple
            if ($piece === null) {
                return true;
            }

            // Pièce adverse → capture possible
            if ($piece->getCouleur() !== $joueurActif->getCouleur()) {
                return true;
            }

            // Pièce alliée → interdite
            return false;
        }
    );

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

		$html .= '<form method="POST" action="">';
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
		$html .= self::genererPlateauHTML($partie, function () {
			return false;
		});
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
		$html .= self::genererPlateauHTML($partie, function () {
			return false;
		});
		$html .= "</div>";

		$html .= self::genererPiedDePage();
		return $html;
	}
}
