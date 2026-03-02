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
		$phase = $context['phase'] ?? null;

		$isBlocked = false;
		$isPossibleMove = false;
		$isSelection = false;

		if ($phase === self::PHASE_SELECTION) {
			if ($piece !== null && isset($context['joueurActif']) && $piece->getCouleur() === $context['joueurActif']->getCouleur()) {
				if (!$active) {
					$isBlocked = true;
				}
			}
		}

		if ($phase === self::PHASE_DESTINATION) {
			$possibleMoves = $context['possibleMoves'] ?? [];
			$coordStr = "{$x},{$y}";
			if (in_array($coordStr, $possibleMoves)) {
				$isPossibleMove = true;
			}

			$selection = $context['selection'] ?? null;
			if ($selection && $x == $selection['x'] && $y == $selection['y']) {
				$isSelection = true;
			}
		}

		if ($piece === null) {
			return self::genererCaseVide($x, $y, $active, $isPossibleMove);
		} else {
			return self::genererCasePiece($x, $y, $piece, $active, $isBlocked, $isPossibleMove, $isSelection);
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
		$actionCapaci = $context['actionCapaci'] ?? null;
		$possibleMoves = $context['possibleMoves'] ?? [];

		if (!$joueurActif)
			return false;

		// Phase 1 : Sélection de la pièce
		if ($phase === self::PHASE_SELECTION) {
			// Cliquable si c'est une pièce à moi
			if ($piece !== null && $piece->getCouleur() === $joueurActif->getCouleur()) {
				if ($actionCapaci) {
					return $actionCapaci->hasPossibleMoves($y, $x);
				}
				return true;
			}
			return false;
		}

		// Phase 2 : Choix destination
		if ($phase === self::PHASE_DESTINATION) {
			if (!$selection)
				return false;

			// La pièce sélectionnée elle-même est cliquable (pour annuler par exemple)
			if ($x == $selection['x'] && $y == $selection['y']) {
				return true;
			}

			// N'autoriser que les destinations valides
			$coordStr = "{$x},{$y}";
			if (in_array($coordStr, $possibleMoves)) {
				return true;
			}

			// NOUVEAUTÉ : rendre cliquables AUSSI les autres pièces du joueur qui peuvent bouger, pour changer d'avis
			if ($piece !== null && $piece->getCouleur() === $joueurActif->getCouleur()) {
				if ($actionCapaci) {
					return $actionCapaci->hasPossibleMoves($y, $x);
				}
				return true;
			}

			return false;
		}

		// Autres phases (Confirmation, Victoire) : Rien n'est interactif sur le plateau
		return false;
	}

	/**
	 * Génère le HTML d'une case vide.
	 */
	private static function genererCaseVide(int $x, int $y, bool $active, bool $isPossibleMove = false): string
	{
		$disabled = $active ? '' : 'disabled';
		$style = $active ? '' : 'cursor: default;';

		$extras = [];
		if ($isPossibleMove) {
			$extras[] = 'is-possible-move';
		}
		$extraClass = implode(' ', $extras);

		$classAttr = "case case-vide" . ($extraClass !== '' ? " $extraClass" : "");

		return sprintf(
			'<button type="submit" name="coords" value="%d,%d" class="%s" title="Case vide (%d,%d)" %s style="%s"></button>',
			$x,
			$y,
			$classAttr,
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
		bool $active,
		bool $isBlocked = false,
		bool $isPossibleMove = false,
		bool $isSelection = false
	): string {
		$icones = [
			PieceCapaci::PIERRE => '🪨',
			PieceCapaci::FEUILLE => '📄',
			PieceCapaci::CISEAUX => '✂️'
		];

		$typeInt = $piece->getType();
		$couleurInt = $piece->getCouleur();

		$visuel = $icones[$typeInt] ?? '?';

		$campClass = ($couleurInt === Joueur::WHITE) ? 'blanc' : 'noir';
		$campNom = ($couleurInt === Joueur::WHITE) ? 'Blanc' : 'Noir';

		$mapTypeClass = [PieceCapaci::PIERRE => 'pierre', PieceCapaci::FEUILLE => 'feuille', PieceCapaci::CISEAUX => 'ciseaux'];
		$typeClass = $mapTypeClass[$typeInt] ?? 'inconnu';
		$typeNom = ucfirst($typeClass);

		$classeEtat = $active ? 'is-active' : 'is-disabled';
		if ($isBlocked)
			$classeEtat .= ' is-blocked';
		if ($isPossibleMove)
			$classeEtat .= ' is-possible-move';
		if ($isSelection)
			$classeEtat .= ' is-selected';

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
