<?php

/**
 * Class PieceCapaci
 *
 * Représente une pièce immuable du jeu Capaci.
 * Une pièce est définie par un type (Pierre, Feuille, Ciseaux)
 * et une couleur (Blanc ou Noir).
 */
class PieceCapaci implements JsonSerializable
{
    /** Couleurs */
    public const WHITE = 0;
    public const BLACK = 1;

    /** Types */
    public const PIERRE  = 0;
    public const FEUILLE = 1;
    public const CISEAUX = 2;

    /** @var int */
    private int $type;

    /** @var int */
    private int $couleur;

    /**
     * Constructeur privé afin de garantir la validité des pièces.
     *
     * @param int $type
     * @param int $couleur
     */
    private function __construct(int $type, int $couleur)
    {
        // TODO : vérifier que $type et $couleur correspondent aux constantes autorisées
        $this->type = $type;
        $this->couleur = $couleur;
    }

    /* ===== Méthodes de fabrication ===== */

    public static function initWhitePierre(): self { return new self(self::PIERRE, self::WHITE); }
    public static function initWhiteFeuille(): self { return new self(self::FEUILLE, self::WHITE); }
    public static function initWhiteCiseaux(): self { return new self(self::CISEAUX, self::WHITE); }

    public static function initBlackPierre(): self { return new self(self::PIERRE, self::BLACK); }
    public static function initBlackFeuille(): self { return new self(self::FEUILLE, self::BLACK); }
    public static function initBlackCiseaux(): self { return new self(self::CISEAUX, self::BLACK); }

    /** @return int */
    public function getType(): int { return $this->type; }

    /** @return int */
    public function getCouleur(): int { return $this->couleur; }

    /** @return string */
    public function __toString(): string
    {
        // TODO : format plus lisible (ex : WP, BC, etc.)
        return $this->couleur . ':' . $this->type;
    }

    /** @return array */
    public function jsonSerialize(): array
    {
        return [
            'type' => $this->type,
            'couleur' => $this->couleur
        ];
    }
}
