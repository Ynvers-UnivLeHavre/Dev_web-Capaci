<?php

namespace App\Model;

use JsonSerializable;
use InvalidArgumentException;

/**
 * Entité représentant la Grille de jeu (6x6).
 * Gère le positionnement matrice des pièces, le placement initial symétrique,
 * et s'occupe de la sérialisation / désérialisation JSON stricte pour la BDD.
 */
class PlateauCapaci implements JsonSerializable
{

	/** @var int Nombre de lignes du plateau */
	public int $NBROWS = 6;

	/** @var int Nombre de colonnes du plateau */
	public int $NBCOLS = 6;

	/** @var Joueur[] Tableau des deux joueurs */
	private array $joueurs = [];

	/** @var array Tableau 2D représentant la grille du plateau */
	private array $grille = [];

	/**
	 * Constructeur
	 *
	 * @param array $joueurs Tableau contenant exactement deux instances de Joueur.
	 * @throws InvalidArgumentException Si le nombre de joueurs est différent de 2.
	 */
	public function __construct(array $joueurs, bool $initGrille = true)
	{
		if (count($joueurs) !== 2) {
			throw new InvalidArgumentException('Il doit y avoir exactement 2 joueurs.');
		}
		foreach ($joueurs as $j) {
			if (!$j instanceof Joueur) {
				throw new InvalidArgumentException("Tous les éléments doivent être des instances de Joueur.");
			}
		}
		$this->joueurs = $joueurs;

		// Initialise une grille 6x6 vide par défaut
		for ($r = 0; $r < $this->NBROWS; $r++) {
			$this->grille[$r] = array_fill(0, $this->NBCOLS, null);
		}

		if ($initGrille) {
			$this->initGrille();
		}
	}

	/**
	 * Initialise la grille et place les pièces.
	 */
	private function initGrille(): void
	{
		// 1. Initialisation de la grille 6x6 avec des valeurs nulles
		for ($r = 0; $r < $this->NBROWS; $r++) {
			$this->grille[$r] = array_fill(0, $this->NBCOLS, null);
		}

		// 2. Définition des motifs symétriques (Pattern A: Extérieur, Pattern B: Intérieur)
		$patterns = [
			'ext' => [PieceCapaci::FEUILLE, PieceCapaci::CISEAUX, PieceCapaci::PIERRE, PieceCapaci::PIERRE, PieceCapaci::CISEAUX, PieceCapaci::FEUILLE],
			'int' => [PieceCapaci::CISEAUX, PieceCapaci::PIERRE, PieceCapaci::FEUILLE, PieceCapaci::FEUILLE, PieceCapaci::PIERRE, PieceCapaci::CISEAUX]
		];

		// 3. Placement unique pour les deux joueurs
		foreach ($this->joueurs as $joueur) {
			$color = $joueur->getCouleur();

			// Détermination dynamique des lignes (Blanc: 0,1 / Noir: 5,4)
			$rowExt = ($color === Joueur::WHITE) ? 0 : 5;
			$rowInt = ($color === Joueur::WHITE) ? 1 : 4;

			for ($c = 0; $c < $this->NBCOLS; $c++) {
				// On traite la ligne extérieure et intérieure simultanément
				foreach (['ext' => $rowExt, 'int' => $rowInt] as $key => $row) {
					$type = $patterns[$key][$c];

					// Instanciation directe via les Factory Methods selon la couleur
					$this->grille[$row][$c] = ($color === Joueur::WHITE)
						? match ($type) {
							PieceCapaci::PIERRE => PieceCapaci::initWhitePierre(),
							PieceCapaci::FEUILLE => PieceCapaci::initWhiteFeuille(),
							default => PieceCapaci::initWhiteCiseaux(),
						}
						: match ($type) {
							PieceCapaci::PIERRE => PieceCapaci::initBlackPierre(),
							PieceCapaci::FEUILLE => PieceCapaci::initBlackFeuille(),
							default => PieceCapaci::initBlackCiseaux(),
						};
				}
			}
		}
	}

	/**
	 * Récupère la pièce à la position donnée.
	 *
	 * @param int $row Ligne de la pièce.
	 * @param int $col Colonne de la pièce.
	 * @return PieceCapaci|null La pièce à la position ou null si vide.
	 */
	public function getPiece(int $row, int $col): ?PieceCapaci
	{
		if ($row < 0 || $row >= $this->NBROWS || $col < 0 || $col >= $this->NBCOLS) {
			return null; // Ou throw Exception, mais null est souvent plus safe pour les checks
			// Le UML dit PieceCapaci|null, et ne mentionne pas d'exception explicite, 
			// mais l'implémentation précédente levait OutOfBounds.
			// Pour être robuste je peux retourner null si hors limites, ou garder l'exception.
			// Je vais garder l'exception si hors limites pour débogage strict, ou null?
			// "getPiece(int row, int col) PieceCapaci|null"
			// Je vais mettre un check strict.
		}
		return $this->grille[$row][$col];
	}

	/**
	 * Place ou déplace une pièce à la position donnée.
	 *
	 * @param int $row Ligne cible.
	 * @param int $col Colonne cible.
	 * @param PieceCapaci|null $piece La pièce à placer, ou null pour vider la case.
	 */
	public function setPiece(int $row, int $col, ?PieceCapaci $piece): void
	{
		if ($row >= 0 && $row < $this->NBROWS && $col >= 0 && $col < $this->NBCOLS) {
			$this->grille[$row][$col] = $piece;
		}
	}

	/**
	 * Récupère les pièces d'une certaine couleur.
	 *
	 * @param int $color
	 * @return array
	 */
	public function getPiecesByColor(int $color): array
	{
		$pieces = [];
		for ($r = 0; $r < $this->NBROWS; $r++) {
			for ($c = 0; $c < $this->NBCOLS; $c++) {
				$p = $this->grille[$r][$c];
				if ($p !== null && $p->getCouleur() === $color) {
					$pieces[] = $p;
				}
			}
		}
		return $pieces;
	}

	/**
	 * Sérialise l'objet PlateauCapaci en tableau pour JSON.
	 *
	 * @return array Tableau sérialisé.
	 */
	public function jsonSerialize(): array
	{
		return [
			'NBROWS' => $this->NBROWS,
			'NBCOLS' => $this->NBCOLS,
			'joueurs' => $this->joueurs,
			'grille' => $this->grille
		];
	}

	/**
	 * Désérialise un JSON en instance de PlateauCapaci.
	 *
	 * @param array $data Données décodées ou à décoder.
	 * @return PlateauCapaci Instance du plateau.
	 */
	public static function jsonDeSerialize(array $data): PlateauCapaci
	{
		$joueurs = [];
		if (isset($data['joueurs']) && is_array($data['joueurs'])) {
			foreach ($data['joueurs'] as $jData) {
				$joueurs[] = Joueur::jsonDeSerialize($jData);
			}
		}

		$plateau = new PlateauCapaci($joueurs, false);

		if (isset($data['grille']) && is_array($data['grille'])) {
			for ($r = 0; $r < $plateau->NBROWS; $r++) {
				for ($c = 0; $c < $plateau->NBCOLS; $c++) {
					if (isset($data['grille'][$r][$c])) {
						$pData = $data['grille'][$r][$c];
						if ($pData !== null) {
							// Reconstruct piece properly based on type and color
							// because PieceCapaci class has private constructor
							$color = $pData['couleur'];
							$type = $pData['type'];

							if ($color === Joueur::WHITE) {
								$piece = match ($type) {
									PieceCapaci::PIERRE => PieceCapaci::initWhitePierre(),
									PieceCapaci::FEUILLE => PieceCapaci::initWhiteFeuille(),
									default => PieceCapaci::initWhiteCiseaux(),
								};
							} else {
								$piece = match ($type) {
									PieceCapaci::PIERRE => PieceCapaci::initBlackPierre(),
									PieceCapaci::FEUILLE => PieceCapaci::initBlackFeuille(),
									default => PieceCapaci::initBlackCiseaux(),
								};
							}

							$plateau->setPiece($r, $c, $piece);
						} else {
							$plateau->setPiece($r, $c, null);
						}
					}
				}
			}
		}

		return $plateau;
	}
}
