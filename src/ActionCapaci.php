<?php

/**
 * Class ActionCapaci
 *
 * Implémente les règles du jeu Capaci : déplacements, captures et conditions de victoire.
 */
class ActionCapaci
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
		if ($toR < 0 || $toR >= 6 || $toC < 0 || $toC >= 6)
			return false;

		// 2. Vérification de la distance
		$distR = abs($fromR - $toR);
		$distC = abs($fromC - $toC);
		if ($distR > 1 || $distC > 1 || ($distR == 0 && $distC == 0))
			return false;

		// 3. Vérification de l'existence de la pièce
		$piece = $this->plateau->getPiece($fromR, $fromC);
		if (!$piece)
			return false;

		// 4. Vérification du recul
		$piece = $this->plateau->getPiece($fromR, $fromC);
		$direction = $toR - $fromR;
		if ($piece->getCouleur() === PieceCapaci::WHITE && $direction > 0) return false;
		if ($piece->getCouleur() === PieceCapaci::BLACK && $direction < 0) return false;

		// 5. Gestion de la destination
		$target = $this->plateau->getPiece($toR, $toC);
		if ($target != null)
		{
			if ($target->getCouleur() == $piece->getCouleur())
				return false;
			return $this->isCaptureValide($piece, $target);
		}
		return true;
	}


    /**
     * Effectue un déplacement si celui-ci est valide.
     */
    public function movePiece(int $fromR, int $fromC, int $toR, int $toC): void
    {
		if (!$this->isValideMove($fromR, $fromC, $toR, $toC))
			return ;
        $piece = $this->plateau->getPiece($fromR, $fromC);
        $this->plateau->setPiece($toR, $toC, $piece);
        $this->plateau->setPiece($fromR, $fromC, null);
    }

    /**
     * Vérifie la victoire par atteinte de la ligne adverse.
     */
    public function isRowWin(int $color): bool
    {
		$targetRow = ($color === PieceCapaci::WHITE) ? 0 : 5;

		for ($col = 0; $col < 6; $col++)
		{
			$piece = $this->plateau->getPiece($targetRow, $col);
			if ($piece && $piece->getCouleur() == $targetRow)
				return true;
		}
        return false;
    }

    /**
     * Vérifie la victoire par élimination d'un type de pièce.
     */
    public function isTypeWin(int $color): bool
    {
        // TODO : compter les pièces restantes par type chez l'adversaire
		$foundTypes = [
			PieceCapaci::PIERRE => false,
			PieceCapaci::CISEAUX =>false,
			PieceCapaci::FEUILLE => false
		];

		for ($col = 0; $col < 6; $col++)
		{
			for ($row = 0; $row < 6; $row++)
				$piece = $this->plateau->getPiece($row, $col);
				if ($piece && $piece->getCouleur() === $color)
					$foundTypes[$piece->getType()] = true;
		}
        return in_array(false, $foundTypes);
    }

    /**
     * Vérifie si une capture est valide selon le système Chi-Fou-Mi.
     */
    private function isCaptureValide(PieceCapaci $attacker, PieceCapaci $target): bool
    {
		$a = $attacker->getType();
		$t = $target->getType();

		// Logique : Pierre (P) > Ciseaux (C), Ciseaux (C) > Feuille (F), Feuille (F) > Pierre (P)
		return (
				$a === PieceCapaci::PIERRE && $t === PieceCapaci::CISEAUX ||
				$a === PieceCapaci::CISEAUX && $t === PieceCapaci::FEUILLE ||
				$a === PieceCapaci::FEUILLE && $t === PieceCapaci::PIERRE
		);
    }
}
