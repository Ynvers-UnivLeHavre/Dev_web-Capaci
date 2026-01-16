<?php

/**
 * Class ArrayPieceCapaci
 *
 * Conteneur spécialisé pour manipuler des collections de pièces Capaci.
 * Implémente ArrayAccess et Countable pour un usage proche d'un tableau natif.
 */
class ArrayPieceCapaci implements ArrayAccess, Countable, JsonSerializable
{
    /** @var PieceCapaci[] */
    private array $piecesCapacis = [];

    /**
     * @param int $pos
     * @return PieceCapaci|null
     */
    public function getPieceCapaci(int $pos): ?PieceCapaci
    {
        return $this->piecesCapacis[$pos] ?? null;
    }

    /**
     * @param int $pos
     * @param PieceCapaci|null $piece
     */
    public function setPieceCapaci(int $pos, ?PieceCapaci $piece): void
    {
        // TODO : gérer explicitement la suppression si $piece === null
        $this->piecesCapacis[$pos] = $piece;
    }

    /**
     * @param PieceCapaci $piece
     */
    public function addPieceCapaci(PieceCapaci $piece): void
    {
        $this->piecesCapacis[] = $piece;
    }

    /**
     * @param int $pos
     */
    public function removePieceCapaci(int $pos): void
    {
        unset($this->piecesCapacis[$pos]);
    }

    /**
     * Initialise les 12 pièces noires.
     *
     * @return self
     */
    public static function initPiecesNoires(): self
    {
        $array = new self();
        for ($i = 0; $i < 4; $i++) {
            $array->addPieceCapaci(PieceCapaci::initBlackPierre());
            $array->addPieceCapaci(PieceCapaci::initBlackFeuille());
            $array->addPieceCapaci(PieceCapaci::initBlackCiseaux());
        }
        return $array;
    }

    /**
     * Initialise les 12 pièces blanches.
     *
     * @return self
     */
    public static function initPiecesBlanches(): self
    {
        $array = new self();
        for ($i = 0; $i < 4; $i++) {
            $array->addPieceCapaci(PieceCapaci::initWhitePierre());
            $array->addPieceCapaci(PieceCapaci::initWhiteFeuille());
            $array->addPieceCapaci(PieceCapaci::initWhiteCiseaux());
        }
        return $array;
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
        // TODO : vérifier que $value est une instance de PieceCapaci
        $this->piecesCapacis[$offset] = $value;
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
}
