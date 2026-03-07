<?php

namespace App\Model;

/**
 * Moteur de règles du jeu Capaci
 * Centralise toute la logique métier pure du jeu :
 * - Validation mathématique des déplacements (Reine)
 * - Validation des règles de capture (Chi-Fou-Mi)
 * - Conditions dynamiques de victoire (Blocage total ou Extinction)
 */
class ActionCapaci
{
	/** @var PlateauCapaci */
	private PlateauCapaci $plateau;

	/**
	 * @param PlateauCapaci $plateau
	 */
	public function __construct(PlateauCapaci $plateau)
	{
		$this->plateau = $plateau;
	}

	/**
	 * Vérifie si un déplacement est valide.
	 *
	 * @param int $fromR
	 * @param int $fromC
	 * @param int $toR
	 * @param int $toC
	 * @return bool
	 */
	public function isValideMove(int $fromR, int $fromC, int $toR, int $toC): bool
	{
		// 1. Limites du plateau
		if (
			$fromR < 0 || $fromR >= $this->plateau->NBROWS ||
			$fromC < 0 || $fromC >= $this->plateau->NBCOLS ||
			$toR < 0 || $toR >= $this->plateau->NBROWS ||
			$toC < 0 || $toC >= $this->plateau->NBCOLS
		) {
			return false;
		}

		// 2. Existence de la pièce
		$piece = $this->plateau->getPiece($fromR, $fromC);
		if ($piece === null) {
			return false;
		}

		// 3. Mouvement sur place
		if ($fromR === $toR && $fromC === $toC) {
			return false;
		}

		// 4. Mouvement de Reine (Ligne, Colonne, Diagonale)
		$dRow = $toR - $fromR;
		$dCol = $toC - $fromC;

		if (!($dRow === 0 || $dCol === 0 || abs($dRow) === abs($dCol))) {
			return false;
		}

		// 5. Distance maximale (Nombre de voisins de la case de départ)
		$maxDist = $this->getCountNeighbors($fromR, $fromC);
		$dist = max(abs($dRow), abs($dCol));

		if ($dist > $maxDist) {
			return false;
		}

		// 6. Gestion de la destination (Capture ou Case vide)
		$target = $this->plateau->getPiece($toR, $toC);
		if ($target !== null) {
			// Cannot capture own piece
			if ($target->getCouleur() === $piece->getCouleur()) {
				return false;
			}
			// Check capture validity
			if (!$this->isCaptureValide($piece, $target)) {
				return false;
			}
		}

		return true;
	}

	/**
	 * Effectue le déplacement (et la capture éventuelle).
	 *
	 * @param int $fromR
	 * @param int $fromC
	 * @param int $toR
	 * @param int $toC
	 */
	public function movePiece(int $fromR, int $fromC, int $toR, int $toC): void
	{
		if ($this->isValideMove($fromR, $fromC, $toR, $toC)) {
			$piece = $this->plateau->getPiece($fromR, $fromC);
			// Si une pièce est capturée, elle est simplement écrasée par setPiece
			$this->plateau->setPiece($toR, $toC, $piece);
			$this->plateau->setPiece($fromR, $fromC, null);
		}
	}

	/**
	 * Retourne la liste des destinations possibles pour une pièce donnée.
	 *
	 * @param int $fromR
	 * @param int $fromC
	 * @return array Tableau de coordonnées sous la forme [['r' => r, 'c' => c], ...]
	 */
	public function getPossibleMoves(int $fromR, int $fromC): array
	{
		$moves = [];
		$maxDist = $this->getCountNeighbors($fromR, $fromC);

		if ($maxDist === 0) {
			return $moves;
		}

		$directions = [
			[-1, -1],
			[-1, 0],
			[-1, 1],
			[0, -1],
			[0, 1],
			[1, -1],
			[1, 0],
			[1, 1]
		];

		foreach ($directions as [$dr, $dc]) {
			for ($k = 1; $k <= $maxDist; $k++) {
				$toR = $fromR + $dr * $k;
				$toC = $fromC + $dc * $k;

				if ($this->isValideMove($fromR, $fromC, $toR, $toC)) {
					$moves[] = ['r' => $toR, 'c' => $toC];
				}
			}
		}

		return $moves;
	}

	/**
	 * Indique si la pièce aux coordonnées données peut effectuer au moins un mouvement.
	 *
	 * @param int $r
	 * @param int $c
	 * @return bool
	 */
	public function hasPossibleMoves(int $r, int $c): bool
	{
		return count($this->getPossibleMoves($r, $c)) > 0;
	}

	/**
	 * Vérifie la victoire par blocage.
	 *
	 * @param int $color Couleur du joueur qui POTENTIELLEMENT GAGNE (donc on vérifie si l'ADVERSAIRE est bloqué).
	 * @return bool
	 */
	public function isBlockedWin(int $color): bool
	{
		$opponentColor = ($color === Joueur::WHITE) ? Joueur::BLACK : Joueur::WHITE;

		// On cherche SI l'adversaire a au moins UN mouvement valide.
		for ($r = 0; $r < $this->plateau->NBROWS; $r++) {
			for ($c = 0; $c < $this->plateau->NBCOLS; $c++) {
				$p = $this->plateau->getPiece($r, $c);
				if ($p !== null && $p->getCouleur() === $opponentColor) {
					if ($this->hasPossibleMoves($r, $c)) {
						return false;
					}
				}
			}
		}
		return true; // Adversaire bloqué
	}

	/**
	 * Vérifie la victoire par type (extinction d'une espèce).
	 *
	 * @param int $color
	 * @return bool
	 */
	public function isTypeWin(int $color): bool
	{
		$opponentColor = ($color === Joueur::WHITE) ? Joueur::BLACK : Joueur::WHITE;
		$pieces = $this->plateau->getPiecesByColor($opponentColor);

		$hasPierre = false;
		$hasFeuille = false;
		$hasCiseaux = false;

		foreach ($pieces as $p) {
			if ($p->getType() === PieceCapaci::PIERRE)
				$hasPierre = true;
			if ($p->getType() === PieceCapaci::FEUILLE)
				$hasFeuille = true;
			if ($p->getType() === PieceCapaci::CISEAUX)
				$hasCiseaux = true;
		}

		return !($hasPierre && $hasFeuille && $hasCiseaux);
	}

	/**
	 * Compte le nombre de voisins (adjacents orthogonaux).
	 *
	 * @param int $r
	 * @param int $c
	 * @return int
	 */
	private function getCountNeighbors(int $r, int $c): int
	{
		$count = 0;
		$offsets = [[-1, 0], [1, 0], [0, -1], [0, 1]];

		foreach ($offsets as [$dr, $dc]) {
			$nr = $r + $dr;
			$nc = $c + $dc;
			// On vérifie les bornes manuellement ou via getPiece safe
			// Ici getPiece retourne PieceCapaci|null, et null si hors bornes (si on a mis le check)
			// Mon getPiece refactorisé retourne null si hors bornes.
			if ($this->plateau->getPiece($nr, $nc) !== null) {
				$count++;
			}
		}
		return $count;
	}

	/**
	 * Vérifie si la capture est valide (Chi-Fou-Mi).
	 *
	 * @param PieceCapaci $attacker
	 * @param PieceCapaci $target
	 * @return bool
	 */
	private function isCaptureValide(PieceCapaci $attacker, PieceCapaci $target): bool
	{
		$a = $attacker->getType();
		$t = $target->getType();

		if ($a === PieceCapaci::PIERRE && $t === PieceCapaci::CISEAUX)
			return true;
		if ($a === PieceCapaci::CISEAUX && $t === PieceCapaci::FEUILLE)
			return true;
		if ($a === PieceCapaci::FEUILLE && $t === PieceCapaci::PIERRE)
			return true;

		return false;
	}
}
