<?php

/**
 * Classe Joueur
 *
 * Conteneur spécialisé pour gérer les pièces Capaci d'un joueur.
 * Chaque joueur peut posséder au maximum 12 pièces (4 Pierre, 4 Feuille, 4 Ciseaux).
 *
 * Implémente :
 * - ArrayAccess pour accès aux pièces par indice
 * - Countable pour compter le nombre de pièces
 * - JsonSerializable pour sérialisation / sauvegarde
 */
class Joueur implements ArrayAccess, Countable, JsonSerializable
{
    /** @var PieceCapaci[] Contient les pièces du joueur */
    private array $piecesCapacis = [];

    /** @var int Couleur du joueur (PieceCapaci::WHITE ou PieceCapaci::BLACK) */
    private int $couleur;

    /**
     * Constructeur privé pour forcer l'utilisation des méthodes d'initialisation
     * @param int $couleur
     */
    private function __construct(int $couleur)
    {
        $this->couleur = $couleur;
    }

    /**
     * Récupère la pièce à l'indice donné
     *
     * @param int $pos
     * @return PieceCapaci|null
     */
    public function getPieceCapaci(int $pos): ?PieceCapaci
    {
        return $this->piecesCapacis[$pos] ?? null;
    }

    /**
     * Place ou remplace une pièce à la position $pos.
     * Si $piece === null, supprime la pièce existante.
     *
     * @param int $pos
     * @param PieceCapaci|null $piece
     */
    public function setPieceCapaci(int $pos, ?PieceCapaci $piece): void
    {
        if ($piece === null) {
            unset($this->piecesCapacis[$pos]);
        } else {
            if (count($this->piecesCapacis) >= 12 && !isset($this->piecesCapacis[$pos])) {
                throw new InvalidArgumentException("Impossible d'ajouter plus de 12 pièces");
            }
            $this->piecesCapacis[$pos] = $piece;
        }
    }

    /**
     * Ajoute une pièce à la collection
     *
     * @param PieceCapaci $piece
     * @throws InvalidArgumentException si le nombre maximal de pièces est dépassé
     */
    public function addPieceCapaci(PieceCapaci $piece): void
    {
        if (count($this->piecesCapacis) >= 12) {
            throw new InvalidArgumentException("Impossible d'ajouter plus de 12 pièces");
        }
        $this->piecesCapacis[] = $piece;
    }

    /**
     * Supprime la pièce à la position $pos
     *
     * @param int $pos
     */
    public function removePieceCapaci(int $pos): void
    {
        unset($this->piecesCapacis[$pos]);
    }

    /**
     * Initialise les 12 pièces noires
     *
     * @return self
     */
    public static function initPiecesNoires(): self
    {
        $joueur = new self(PieceCapaci::BLACK);
        for ($i = 0; $i < 4; $i++) {
            $joueur->addPieceCapaci(PieceCapaci::initBlackPierre());
            $joueur->addPieceCapaci(PieceCapaci::initBlackFeuille());
            $joueur->addPieceCapaci(PieceCapaci::initBlackCiseaux());
        }
        return $joueur;
    }

    /**
     * Initialise les 12 pièces blanches
     *
     * @return self
     */
    public static function initPiecesBlanches(): self
    {
        $joueur = new self(PieceCapaci::WHITE);
        for ($i = 0; $i < 4; $i++) {
            $joueur->addPieceCapaci(PieceCapaci::initWhitePierre());
            $joueur->addPieceCapaci(PieceCapaci::initWhiteFeuille());
            $joueur->addPieceCapaci(PieceCapaci::initWhiteCiseaux());
        }
        return $joueur;
    }

    /* ===== Interfaces ===== */

    public function offsetExists(mixed $offset): bool
    {
        return isset($this->piecesCapacis[$offset]);
    }

    public function offsetGet(mixed $offset): ?PieceCapaci
    {
        return $this->getPieceCapaci($offset);
    }

    public function offsetSet(mixed $offset, mixed $value): void
    {
        if (!$value instanceof PieceCapaci) {
            throw new InvalidArgumentException("Doit être une instance de PieceCapaci");
        }
        if (count($this->piecesCapacis) >= 12 && $offset === null) {
            throw new InvalidArgumentException("Impossible d'ajouter plus de 12 pièces");
        }
        if ($offset === null) {
            $this->piecesCapacis[] = $value;
        } else {
            $this->piecesCapacis[$offset] = $value;
        }
    }

    public function offsetUnset(mixed $offset): void
    {
        $this->removePieceCapaci($offset);
    }

    public function count(): int
    {
        return count($this->piecesCapacis);
    }

    public function jsonSerialize(): array
    {
        return $this->piecesCapacis;
    }

    /**
     * Reconstruction d'un joueur à partir d'un tableau JSON
     *
     * @param array $data
     * @return self
     */
    public static function jsonDeSerialize(array $data): self
    {
        if (empty($data)) {
            throw new InvalidArgumentException("Données JSON invalides pour Joueur");
        }
        // On prend la couleur de la première pièce pour définir le joueur
        $couleur = $data[0]['couleur'] ?? PieceCapaci::WHITE;
        $joueur = new self($couleur);
        foreach ($data as $pieceData) {
            $joueur->addPieceCapaci(PieceCapaci::jsonDeSerialize($pieceData));
        }
        return $joueur;
    }
}

