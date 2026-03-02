<?php

namespace App\View;

use App\Model\PieceCapaci;
use App\Model\Joueur;
/**
 * Classe CaseCapaciUI
 * Responsable de la génération du code HTML des composants du plateau.
 */
class CaseCapaciUI
{

	// Constantes pour le contexte
	public const PHASE_SELECTION = 'SELECTION';
	public const PHASE_DESTINATION = 'DESTINATION';
	public const PHASE_CONFIRMATION = 'CONFIRMATION';
	public const PHASE_VICTOIRE = 'VICTOIRE';

	/**
	 * Génère le HTML d'une case (vide ou occupée).
	 *
	 * @param int $x Position X
	 * @param int $y Position Y
	 * @param PieceCapaci|null $piece La pièce sur la case (ou null si vide)
	 * @param array $context Contexte du jeu : ['phase' => string, 'joueurActif' => Joueur, 'selection' => ?array]
	 * @return string Bouton HTML
	 */
	public static function genererCase(int $x, int $y, ?PieceCapaci $piece, array $context): string
	{
		$active = self::estCliquable($x, $y, $piece, $context);

		if ($piece === null) {
			return self::genererCaseVide($x, $y, $active);
		} else {
			return self::genererCasePiece($x, $y, $piece, $active);
		}
	}

	/**
	 * Détermine si une case est cliquable selon le contexte.
	 */
	private static function estCliquable(int $x, int $y, ?PieceCapaci $piece, array $context): bool
	{
		$phase = $context['phase'] ?? null;
		$joueurActif = $context['joueurActif'] ?? null;
		$selection = $context['selection'] ?? null; // [x, y]

		if (!$joueurActif)
			return false;

		// Phase 1 : Sélection de la pièce
		if ($phase === self::PHASE_SELECTION) {
			// Cliquable si c'est une pièce à moi
			return $piece !== null && $piece->getCouleur() === $joueurActif->getCouleur();
		}

		// Phase 2 : Choix destination
		if ($phase === self::PHASE_DESTINATION) {
			if (!$selection)
				return false; // Devrait pas arriver mais bon

			// La pièce sélectionnée elle-même est cliquable (pour potentiellement annuler/changer selection si l'UI le permettait, ici on garde le comportement existant)
			if ($x == $selection['x'] && $y == $selection['y']) {
				return true;
			}

			// Case vide = destination possible
			if ($piece === null) {
				return true;
			}

			// Case occupée par ennemi = capture possible
			if ($piece->getCouleur() !== $joueurActif->getCouleur()) {
				return true;
			}

			// Sinon (pièce à moi non sélectionnée) = interdit
			return false;
		}

		// Autres phases (Confirmation, Victoire) : Rien n'est interactif sur le plateau
		return false;
	}

	/**
	 * Génère le HTML d'une case vide.
	 */
	private static function genererCaseVide(int $x, int $y, bool $active): string
	{
		// Note: Avant c'était toujours cliquable car bouton submit sans disabled.
		// Maintenant on peut contrôler.
		// Si non actif, on désactive le bouton ou on n'affiche pas de bouton submit ?
		// Pour rester fidèle au comportement HTML : disabled sur un button l'empêche d'envoyer le form.

		$disabled = $active ? '' : 'disabled';
		$style = $active ? '' : 'cursor: default;'; // Visuellement neutre si vide et inactif

		// Si c'est vide et inactif, c'est juste un trou.
		// Mais gardons la structure <button> pour la grille
		return sprintf(
			'<button type="submit" name="coords" value="%d,%d" class="case case-vide" title="Case vide (%d,%d)" %s style="%s"></button>',
			$x,
			$y,
			$x,
			$y,
			$disabled,
			$style
		);
	}

	/**
	 * Génère le HTML d'une case occupée par une pièce.
	 */
	private static function genererCasePiece(
		int $x,
		int $y,
		PieceCapaci $piece,
		bool $active
	): string {
		$icones = [
			PieceCapaci::PIERRE => '🪨',
			PieceCapaci::FEUILLE => '📄',
			PieceCapaci::CISEAUX => '✂️'
		];

		$typeInt = $piece->getType();
		$couleurInt = $piece->getCouleur();

		$visuel = $icones[$typeInt] ?? '?';

		// Classes pour le CSS existant (style.css s'attend à .piece-blanc .piece-noir)
		$campClass = ($couleurInt === Joueur::WHITE) ? 'blanc' : 'noir';
		$campNom = ($couleurInt === Joueur::WHITE) ? 'Blanc' : 'Noir';

		// Pour le type, le CSS ne semble pas l'utiliser pour le style mais peut-être pour debug ou futur.
		// On garde un mapping simple pour la classe CSS
		$mapTypeClass = [PieceCapaci::PIERRE => 'pierre', PieceCapaci::FEUILLE => 'feuille', PieceCapaci::CISEAUX => 'ciseaux'];
		$typeClass = $mapTypeClass[$typeInt] ?? 'inconnu';
		$typeNom = ucfirst($typeClass);

		$classeEtat = $active ? 'is-active' : 'is-disabled';
		$disabled = $active ? '' : 'disabled';

		return sprintf(
			'<button type="submit" name="coords" value="%d,%d" class="case piece-%s %s" title="%s %s (%d,%d)" %s><span class="piece-icon">%s</span></button>',
			$x,
			$y,
			$campClass,
			$classeEtat,
			$campNom,
			$typeNom,
			$x,
			$y,
			$disabled,
			$visuel
		);
	}
}
