<?php

/**
 * Class PlateauCapaci
 *
 * Modélise le plateau de jeu Capaci (6 lignes × 6 colonnes)
 * et l'état courant des pièces.
 */
class PlateauCapaci implements JsonSerializable
{
    public const NBROWS = 6;
    public const NBCOLS = 6;

    /** @var ArrayPieceCapaci[] */
    private array $cases = [];

    /**
     * Initialise un plateau vide.
     */
    public function __construct()
    {
        // TODO : initialiser chaque ligne avec 6 positions nulles
        for ($i = 0; $i < self::NBROWS; $i++) {
            $this->cases[$i] = new ArrayPieceCapaci();
        }
    }

    /**
     * @param int $row
     * @param int $col
     * @return PieceCapaci|null
     */
    public function getPiece(int $row, int $col): ?PieceCapaci
    {
        // TODO : vérifier les bornes du plateau
        return $this->cases[$row]->getPieceCapaci($col);
    }

    /**
     * @param int $row
     * @param int $col
     * @param PieceCapaci|null $piece
     */
    public function setPiece(int $row, int $col, ?PieceCapaci $piece): void
    {
        // TODO : vérifier les bornes du plateau
        $this->cases[$row]->setPieceCapaci($col, $piece);
    }

    /**
     * @param int $row
     * @return ArrayPieceCapaci
     */
    public function getRow(int $row): ArrayPieceCapaci
    {
        return $this->cases[$row];
    }

    /**
     * @param int $col
     * @return ArrayPieceCapaci
     */
    public function getCol(int $col): ArrayPieceCapaci
    {
        $column = new ArrayPieceCapaci();
        for ($i = 0; $i < self::NBROWS; $i++) {
            $piece = $this->getPiece($i, $col);
            if ($piece !== null) {
                $column->addPieceCapaci($piece);
            }
        }
        return $column;
    }

    /**
     * @return array
     */
    public function jsonSerialize(): array
    {
        return $this->cases;
    }
}
