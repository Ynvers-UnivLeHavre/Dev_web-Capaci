<?php

/**
 * Représente un plateau de jeu Capaci de taille NBROWS x NBCOLS.
 * Chaque case est initialisée à null.
 */
class PlateauCapaci implements JsonSerializable
{
    public const NBROWS = 6;
    public const NBCOLS = 6;

    /** @var array<int, array<int, mixed>> Plateau représenté par un tableau 2D */
    private array $cases = [];

    /**
     * Initialise un plateau vide (toutes les cases à null)
     */
    public function __construct()
{
    for ($i = 0; $i < self::NBROWS; $i++) {
        // Initialise la ligne i avec NBCOLS cases nulles
        $this->cases[$i] = array_fill(0, self::NBCOLS, null);
    }
}
    /**
     * Vérifie que la ligne et la colonne sont dans les limites du plateau.
     *
     * @param int $row
     * @param int $col
     * @throws OutOfBoundsException
     */
    private function validatePosition(int $row, int $col): void
    {
        if ($row < 0 || $row >= self::NBROWS || $col < 0 || $col >= self::NBCOLS) {
            throw new OutOfBoundsException("Position ($row, $col) hors limites du plateau.");
        }
    }

    /**
     * Retourne la pièce à une position donnée.
     *
     * @param int $row Ligne (0 à NBROWS-1)
     * @param int $col Colonne (0 à NBCOLS-1)
     * @return mixed|null
     * @throws OutOfBoundsException
     */
    public function getPiece(int $row, int $col): mixed
    {
        $this->validatePosition($row, $col);
        return $this->cases[$row][$col];
    }

    /**
     * Place une pièce à une position donnée.
     *
     * @param int $row Ligne (0 à NBROWS-1)
     * @param int $col Colonne (0 à NBCOLS-1)
     * @param mixed $piece La pièce à placer
     * @throws OutOfBoundsException
     */
    public function setPiece(int $row, int $col, mixed $piece): void
    {
        $this->validatePosition($row, $col);
        $this->cases[$row][$col] = $piece;
    }

    /**
     * Retourne toutes les cases d'une ligne.
     *
     * @param int $row Ligne (0 à NBROWS-1)
     * @return array<int, mixed>
     * @throws OutOfBoundsException
     */
    public function getRow(int $row): array
    {
        if ($row < 0 || $row >= self::NBROWS) {
            throw new OutOfBoundsException("Ligne $row hors limites du plateau.");
        }
        return $this->cases[$row];
    }

    /**
     * Retourne toutes les cases d'une colonne.
     *
     * @param int $col Colonne (0 à NBCOLS-1)
     * @return array<int, mixed>
     * @throws OutOfBoundsException
     */
    public function getCol(int $col): array
    {
        if ($col < 0 || $col >= self::NBCOLS) {
            throw new OutOfBoundsException("Colonne $col hors limites du plateau.");
        }
        $column = [];
        for ($i = 0; $i < self::NBROWS; $i++) {
            $column[] = $this->cases[$i][$col];
        }
        return $column;
    }

    /**
     * Sérialisation JSON du plateau.
     *
     * @return array<int, array<int, mixed>>
     */
    public function jsonSerialize(): array
    {
        return $this->cases;
    }
}
