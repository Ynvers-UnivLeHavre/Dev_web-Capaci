<?php

/**
 * Class PieceCapaci
 *
 * Représente l’unité fondamentale du jeu Capaci.
 * Une pièce correspond à un pion individuel caractérisé par :
 *  - un type (Pierre, Feuille ou Ciseaux),
 *  - une couleur (White ou Black).
 *
 * La classe est conçue comme IMMUTABLE :
 * une fois créée, une instance de PieceCapaci ne peut plus être modifiée.
 *
 * La création des objets est strictement contrôlée via des méthodes
 * de fabrication statiques afin de garantir l’intégrité des données.
 */
class PieceCapaci implements JsonSerializable
{
    // ==================== CONSTANTES ===================== 

    /**
     * Type de pièce : Pierre
     * @var int
     */
    public const PIERRE = 0;

    /**
     * Type de pièce : Feuille
     * @var int
     */
    public const FEUILLE = 1;

    /**
     * Type de pièce : Ciseaux
     * @var int
     */
    public const CISEAUX = 2;

    /**
     * Couleur du joueur : White
     * @var int
     */
    public const WHITE = 0;

    /**
     * Couleur du joueur : Black
     * @var int
     */
    public const BLACK = 1;

    // ==================== ATTRIBUTS ====================== 

    /**
     * Type de la pièce (PIERRE, FEUILLE ou CISEAUX)
     *
     * @var int
     */
    private int $type;

    /**
     * Couleur du joueur propriétaire de la pièce (WHITE ou BLACK)
     *
     * @var int
     */
    private int $couleur;

    // ================= CONSTRUCTEUR ====================== 

    /**
     * Constructeur privé de la classe PieceCapaci.
     *
     * Le constructeur est volontairement inaccessible depuis l’extérieur
     * afin d’empêcher toute instanciation directe.
     * Cela garantit que seules des pièces valides, respectant les règles
     * du jeu Capaci, peuvent être créées.
     *
     * @param int $type    Type de la pièce
     * @param int $couleur Couleur du joueur
     *
     * @throws InvalidArgumentException si le type ou la couleur est invalide
     */
    private function __construct(int $type, int $couleur)
    {
        if (!in_array($type, [self::PIERRE, self::FEUILLE, self::CISEAUX], true)) {
            throw new InvalidArgumentException("Invalid piece type");
        }

        if (!in_array($couleur, [self::WHITE, self::BLACK], true)) {
            throw new InvalidArgumentException("Invalid color");
        }

        $this->type = $type;
        $this->couleur = $couleur;
    }

    // ========== MÉTHODES DE FABRICATION (FACTORY) ========= 

    /**
     * Crée une pièce de type Pierre pour le joueur Blanc.
     *
     * @return PieceCapaci
     */
    public static function initWhitePierre(): PieceCapaci
    {
        return new self(self::PIERRE, self::WHITE);
    }

    /**
     * Crée une pièce de type Feuille pour le joueur Blanc.
     *
     * @return PieceCapaci
     */
    public static function initWhiteFeuille(): PieceCapaci
    {
        return new self(self::FEUILLE, self::WHITE);
    }

    /**
     * Crée une pièce de type Ciseaux pour le joueur Blanc.
     *
     * @return PieceCapaci
     */
    public static function initWhiteCiseaux(): PieceCapaci
    {
        return new self(self::CISEAUX, self::WHITE);
    }

    /**
     * Crée une pièce de type Pierre pour le joueur Noir.
     *
     * @return PieceCapaci
     */
    public static function initBlackPierre(): PieceCapaci
    {
        return new self(self::PIERRE, self::BLACK);
    }

    /**
     * Crée une pièce de type Feuille pour le joueur Noir.
     *
     * @return PieceCapaci
     */
    public static function initBlackFeuille(): PieceCapaci
    {
        return new self(self::FEUILLE, self::BLACK);
    }

    /**
     * Crée une pièce de type Ciseaux pour le joueur Noir.
     *
     * @return PieceCapaci
     */
    public static function initBlackCiseaux(): PieceCapaci
    {
        return new self(self::CISEAUX, self::BLACK);
    }

    // ===================== ACCESSEURS ==================== 

    /**
     * Retourne le type de la pièce.
     *
     * @return int
     */
    public function getType(): int
    {
        return $this->type;
    }

    /**
     * Retourne la couleur du joueur
     *
     * @return int
     */
    public function getCouleur(): int
    {
        return $this->couleur;
    }

    // ===================== TOSTRING ====================== 

    /**
     * Retourne une représentation textuelle lisible de la pièce
     *
     * Exemple: "Pierre White", "Ciseaux Black"
     *
     * @return string
     */
    public function __toString(): string
    {
        $typeLabel = match ($this->type) {
            self::PIERRE  => 'Pierre',
            self::FEUILLE => 'Feuille',
            self::CISEAUX => 'Ciseaux',
        };

        $colorLabel = match ($this->couleur) {
            self::WHITE => 'White',
            self::BLACK => 'Black',
        };

        return $typeLabel . ' ' . $colorLabel;
    }

    // ================= SÉRIALISATION JSON ================ 

    /**
     * Sérialise la pièce en format JSON.
     *
     * @return array
     */
    public function jsonSerialize(): array
    {
        return [
            'type'   => $this->type,
            'color'  => $this->couleur
        ];
    }
}