<?php

/**
 * Classe métier représentant une pièce du jeu Capaci.
 *
 * Une PieceCapaci est un objet immuable défini par :
 * - un type : Pierre, Feuille ou Ciseaux ;
 * - une couleur : Blanc ou Noir.
 *
 * La création des instances est strictement contrôlée par des
 * méthodes de fabrication statiques afin de garantir
 * l'intégrité des règles du jeu.
 *
 * Cette classe supporte la sérialisation JSON pour permettre
 * la sauvegarde et la restauration de l'état d'une partie.
 */
class PieceCapaci implements JsonSerializable
{
    /**
     * =======================
     * Constantes
     * =======================
     */

    /**
     * Couleur blanche.
     *
     * @var int
     */
    public const WHITE = 0;

    /**
     * Couleur noire.
     *
     * @var int
     */
    public const BLACK = 1;

    /**
     * Type de pièce : Pierre.
     *
     * @var int
     */
    public const PIERRE = 0;

    /**
     * Type de pièce : Feuille.
     *
     * @var int
     */
    public const FEUILLE = 1;

    /**
     * Type de pièce : Ciseaux.
     *
     * @var int
     */
    public const CISEAUX = 2;

    /**
     * =======================
     * Attributs
     * =======================
     */

    /**
     * Type de la pièce (PIERRE, FEUILLE ou CISEAUX).
     *
     * @var int
     */
    private int $type;

    /**
     * Couleur de la pièce (WHITE ou BLACK).
     *
     * @var int
     */
    private int $couleur;

    /**
     * =======================
     * Constructeur
     * =======================
     */

    /**
     * Constructeur privé empêchant toute instanciation directe.
     *
     * La validité des paramètres est vérifiée afin d'empêcher
     * la création de pièces incohérentes.
     *
     * @param int $type    Type de la pièce
     * @param int $couleur Couleur de la pièce
     *
     * @throws InvalidArgumentException si le type ou la couleur est invalide
     */
    private function __construct(int $type, int $couleur)
    {
        if (!in_array($type, [self::PIERRE, self::FEUILLE, self::CISEAUX], true)) {
            throw new InvalidArgumentException("Type de pièce invalide");
        }

        if (!in_array($couleur, [self::WHITE, self::BLACK], true)) {
            throw new InvalidArgumentException("Couleur invalide");
        }

        $this->type = $type;
        $this->couleur = $couleur;
    }

    /**
     * =======================
     * Méthodes de fabrication
     * =======================
     */

    /**
     * Crée une pierre blanche.
     *
     * @return self
     */
    public static function initWhitePierre(): self
    {
        return new self(self::PIERRE, self::WHITE);
    }

    /**
     * Crée une feuille blanche.
     *
     * @return self
     */
    public static function initWhiteFeuille(): self
    {
        return new self(self::FEUILLE, self::WHITE);
    }

    /**
     * Crée un ciseaux blanc.
     *
     * @return self
     */
    public static function initWhiteCiseaux(): self
    {
        return new self(self::CISEAUX, self::WHITE);
    }

    /**
     * Crée une pierre noire.
     *
     * @return self
     */
    public static function initBlackPierre(): self
    {
        return new self(self::PIERRE, self::BLACK);
    }

    /**
     * Crée une feuille noire.
     *
     * @return self
     */
    public static function initBlackFeuille(): self
    {
        return new self(self::FEUILLE, self::BLACK);
    }

    /**
     * Crée un ciseaux noir.
     *
     * @return self
     */
    public static function initBlackCiseaux(): self
    {
        return new self(self::CISEAUX, self::BLACK);
    }

    /**
     * =======================
     * Accesseurs
     * =======================
     */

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
     * Retourne la couleur de la pièce.
     *
     * @return int
     */
    public function getCouleur(): int
    {
        return $this->couleur;
    }

    /**
     * =======================
     * Représentation textuelle
     * =======================
     */

    /**
     * Retourne une représentation textuelle de la pièce.
     *
     * @return string
     */
    public function __toString(): string
    {
        $types = [
            self::PIERRE  => 'Pierre',
            self::FEUILLE => 'Feuille',
            self::CISEAUX => 'Ciseaux'
        ];

        $couleurs = [
            self::WHITE => 'Blanc',
            self::BLACK => 'Noir'
        ];

        return $types[$this->type] . ' ' . $couleurs[$this->couleur];
    }

    /**
     * =======================
     * Sérialisation JSON
     * =======================
     */

    /**
     * Sérialise la pièce au format JSON.
     *
     * @return array
     */
    public function jsonSerialize(): array
    {
        return [
            'type' => $this->type,
            'couleur' => $this->couleur
        ];
    }

    /**
     * Désérialise une pièce à partir de données JSON.
     *
     * La création est effectuée via les méthodes de fabrication
     * afin de respecter les règles métier.
     *
     * @param array $data Données JSON
     * @return self
     *
     * @throws InvalidArgumentException si les données sont invalides
     */
    public static function jsonDeSerialize(array $data): self
    {
        if (!isset($data['type'], $data['couleur'])) {
            throw new InvalidArgumentException("Données JSON invalides pour PieceCapaci");
        }

        if ($data['couleur'] === self::WHITE) {
            return match ($data['type']) {
                self::PIERRE  => self::initWhitePierre(),
                self::FEUILLE => self::initWhiteFeuille(),
                self::CISEAUX => self::initWhiteCiseaux(),
                default => throw new InvalidArgumentException("Type invalide")
            };
        }

        return match ($data['type']) {
            self::PIERRE  => self::initBlackPierre(),
            self::FEUILLE => self::initBlackFeuille(),
            self::CISEAUX => self::initBlackCiseaux(),
            default => throw new InvalidArgumentException("Type invalide")
        };
    }
}
