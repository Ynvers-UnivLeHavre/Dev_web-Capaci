<?php

/**
 * Class ActionCapaci
 *
 * Implémente les règles du jeu Capaci : déplacements, captures et conditions de victoire.
 * @method static serialise(ActionCapaci $param)
 */
class ActionCapaci implements JsonSerializable
{
	/**
	 * @var PlateauCapaci 
	 * */
	private PlateauCapaci $plateau;

	/**
	 * @param PlateauCapaci $plateau
	 */
	public function __construct(PlateauCapaci $plateau)
	{
		$this->plateau = $plateau;
	}

	/**
	 * Vérifie si un déplacement est valide selon les règles du jeu.
	 *
	 * @param int $fromR
	 * @param int $fromC
	 * @param int $toR
	 * @param int $toC
	 * @return bool
	 */
	public function isValideMove(int $fromR, int $fromC, int $toR, int $toC): bool
	{
		// 1. Vérification des limites du plateau
		if (
			$fromR < 0 || $fromR >= 6 || $fromC < 0 || $fromC >= 6 ||
			$toR < 0 || $toR >= 6 || $toC < 0 || $toC >= 6
		) {
			return false;
		}

		// 2. Vérification de l'existence de la pièce
		$piece = $this->plateau->getPiece($fromR, $fromC);
		if (!$piece) {
			return false;
		}

		// 3. Déplacement Reine (Ligne, Colonne, Diagonale)
		$dRow = $toR - $fromR;
		$dCol = $toC - $fromC;

		// Doit bouger
		if ($dRow === 0 && $dCol === 0) {
			return false;
		}

		// Vérifie si mouvement valide (diagonale, horizontal ou vertical)
		// Diagonale: |dRow| == |dCol|
		// Horizontal: dRow == 0
		// Vertical: dCol == 0
		if (!($dRow === 0 || $dCol === 0 || abs($dRow) === abs($dCol))) {
			return false;
		}

		// 4. Vérification de la distance max (Nombre de voisins de la case de départ)
		$distance = max(abs($dRow), abs($dCol));
		$maxDist = $this->getCountNeighbors($fromR, $fromC);

		if ($distance > $maxDist) {
			return false;
		}

		// 5. Gestion de la destination (Case vide ou capture)
		$target = $this->plateau->getPiece($toR, $toC);
		if ($target !== null) {
			// Empêcher de manger ses propres pièces
			if ($target->getCouleur() === $piece->getCouleur()) {
				return false;
			}
			// Vérifier si la capture est valide
			if (!$this->isCaptureValide($piece, $target)) {
				return false;
			}
		}

		return true;
	}

	/**
	 * Compte le nombre de voisins (pièces adjacentes) autour d'une case (H, B, G, D).
	 */
	private function getCountNeighbors(int $r, int $c): int
	{
		$count = 0;
		$directions = [
			[-1, 0], // Haut
			[1, 0],  // Bas
			[0, -1], // Gauche
			[0, 1]   // Droite
		];

		foreach ($directions as $dir) {
			$nR = $r + $dir[0];
			$nC = $c + $dir[1];

			if ($nR >= 0 && $nR < 6 && $nC >= 0 && $nC < 6) {
				if ($this->plateau->getPiece($nR, $nC) !== null) {
					$count++;
				}
			}
		}
		return $count;
	}

	/**
	 * Effectue un déplacement si celui-ci est valide.
	 */
	public function movePiece(int $fromR, int $fromC, int $toR, int $toC): void
	{
		if (!$this->isValideMove($fromR, $fromC, $toR, $toC)) {
			return;
		}
		$piece = $this->plateau->getPiece($fromR, $fromC);
		$this->plateau->setPiece($toR, $toC, $piece);
		$this->plateau->setPiece($fromR, $fromC, null);
	}

	/**
	 * Vérifie la victoire par blocage des mouvements.
	 * Retourne true si le joueur de la couleur $color a GAGNÉ (donc si l'ADVERSAIRE est bloqué).
	 */
	public function isBlockedWin(int $color): bool
	{
		$opponentColor = ($color === PieceCapaci::WHITE) ? PieceCapaci::BLACK : PieceCapaci::WHITE;

		// Parcourir toutes les pièces de l'adversaire
		for ($r = 0; $r < 6; $r++) {
			for ($c = 0; $c < 6; $c++) {
				$piece = $this->plateau->getPiece($r, $c);

				// Si c'est une pièce adverse
				if ($piece !== null && $piece->getCouleur() === $opponentColor) {
					// Vérifier si elle a au moins UN mouvement valide
					// On teste toutes les cases du plateau comme destination potentielle
					// (Optimisation possible: tester seulement dans les 8 directions jusqu'à NB_VOISINS)

					// Pour rester simple et robuste : on teste les destinations possibles selon les règles
					$maxDist = $this->getCountNeighbors($r, $c);
					if ($maxDist > 0) {
						// Directions: N, NE, E, SE, S, SW, W, NW
						$dirs = [
							[-1, -1],
							[-1, 0],
							[-1, 1],
							[0, -1],
							[0, 1],
							[1, -1],
							[1, 0],
							[1, 1]
						];

						foreach ($dirs as $d) {
							for ($k = 1; $k <= $maxDist; $k++) {
								$nR = $r + $d[0] * $k;
								$nC = $c + $d[1] * $k;

								// Si on sort du plateau, inutile de continuer dans cette direction
								if ($nR < 0 || $nR >= 6 || $nC < 0 || $nC >= 6) {
									break;
								}

								if ($this->isValideMove($r, $c, $nR, $nC)) {
									return false; // L'adversaire peut bouger, donc pas de victoire par blocage
								}
							}
						}
					}
				}
			}
		}

		// Si aucune pièce adverse n'a de mouvement valide
		return true;
	}

	/**
	 * Vérifie la victoire par élimination d'un type de pièce.
	 * Retourne true si le joueur de la couleur $color a GAGNÉ (donc si l'adversaire n'a plus de Pierre OU plus de Feuille OU plus de Ciseaux).
	 */
	public function isTypeWin(int $color): bool
	{
		$opponentColor = ($color === PieceCapaci::WHITE) ? PieceCapaci::BLACK : PieceCapaci::WHITE;

		$hasPierre = false;
		$hasFeuille = false;
		$hasCiseaux = false;

		for ($r = 0; $r < 6; $r++) {
			for ($c = 0; $c < 6; $c++) {
				$piece = $this->plateau->getPiece($r, $c);
				if ($piece !== null && $piece->getCouleur() === $opponentColor) {
					if ($piece->getType() === PieceCapaci::PIERRE)
						$hasPierre = true;
					if ($piece->getType() === PieceCapaci::FEUILLE)
						$hasFeuille = true;
					if ($piece->getType() === PieceCapaci::CISEAUX)
						$hasCiseaux = true;
				}
			}
		}

		// Si l'une des familles est complètement éliminée, c'est une victoire
		if (!$hasPierre || !$hasFeuille || !$hasCiseaux) {
			return true;
		}

		return false;
	}

	/**
	 * Vérifie si une capture est valide selon le système Chi-Fou-Mi.
	 */
	private function isCaptureValide(PieceCapaci $attacker, PieceCapaci $target): bool
	{
		$a = $attacker->getType();
		$t = $target->getType();

		// Pierre (0) > Ciseaux (2)
		// Ciseaux (2) > Feuille (1)
		// Feuille (1) > Pierre (0)

		if ($a === PieceCapaci::PIERRE && $t === PieceCapaci::CISEAUX)
			return true;
		if ($a === PieceCapaci::CISEAUX && $t === PieceCapaci::FEUILLE)
			return true;
		if ($a === PieceCapaci::FEUILLE && $t === PieceCapaci::PIERRE)
			return true;

		return false;
	}

	public function jsonSerialize(): array
	{
		return [
			// ActionCapaci est stateless (sauf dépendance plateau), 
			// mais on peut vouloir sérialiser le plateau s'il est considéré comme état interne
			// Habituellement on sérialise le plateau à part.
			'plateau' => $this->plateau
		];
	}

	public function jsonDeserialize(array $data): void
	{
		// Logique de désérialisation si nécessaire
	}
}
