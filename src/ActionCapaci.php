<?php

/**
 * Class ActionCapaci
 *
 * Implémente les règles du jeu Capaci : déplacements, captures et conditions de victoire.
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
        // TODO :
        // - distance = 1
        // - directions autorisées
        // - interdiction du recul
        // - gestion des captures
        return true;
    }

    /**
     * Effectue un déplacement si celui-ci est valide.
     */
    public function movePiece(int $fromR, int $fromC, int $toR, int $toC): void
    {
        // TODO : vérifier isValideMove avant modification du plateau
        $piece = $this->plateau->getPiece($fromR, $fromC);
        $this->plateau->setPiece($toR, $toC, $piece);
        $this->plateau->setPiece($fromR, $fromC, null);
    }

    /**
     * Vérifie la victoire par atteinte de la ligne adverse.
     */
    public function isRowWin(int $row): bool
    {
        // TODO : distinguer joueur Blanc / Noir
        return false;
    }

    /**
     * Vérifie la victoire par élimination d'un type de pièce.
     */
    public function isTypeWin(int $color): bool
    {
        // TODO : compter les pièces restantes par type chez l'adversaire
        return false;
    }

    /**
     * Vérifie si une capture est valide selon le système Chi-Fou-Mi.
     */
    private function isCaptureValide(PieceCapaci $attacker, PieceCapaci $target): bool
    {
        // TODO : Pierre > Ciseaux, Ciseaux > Feuille, Feuille > Pierre
        return false;
    }
}
