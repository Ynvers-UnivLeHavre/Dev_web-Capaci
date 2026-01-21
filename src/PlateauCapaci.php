<?php

/**
 * Classe PlateauCapaci
 * 
 * Représente le plateau de jeu Capaci pour deux joueurs.
 * Gère l'initialisation des pièces, les mouvements, les captures Chi-Fou-Mi,
 * le suivi du tour du joueur actif, et les conditions de victoire.
 * Implémente JsonSerializable pour la sérialisation et désérialisation JSON.
 *
 * @package Capaci
 */
class PlateauCapaci implements JsonSerializable {

    /** @var int Nombre de lignes du plateau */
    private int $NBROWS = 6;

    /** @var int Nombre de colonnes du plateau */
    private int $NBCOLS = 6;

    /** @var array Tableau des deux joueurs */
    private array $joueurs = [];

    /** @var array Tableau 2D représentant la grille du plateau */
    private array $grille = [];

    /** @var int Indice du joueur actif (0 ou 1) */
    private int $joueurActif = 0;

    /**
     * Constructeur
     *
     * @param array $joueurs Tableau contenant exactement deux instances de Joueur.
     * @throws InvalidArgumentException Si le nombre de joueurs est différent de 2.
     */
    public function __construct(array $joueurs) {
        if(count($joueurs) !== 2) {
            throw new InvalidArgumentException('Il doit y avoir exactement 2 joueurs.');
        }
        $this->joueurs = $joueurs;
        $this->initGrille();
    }

    /**
     * Initialise la grille et place les pièces des joueurs sur leurs deux premières lignes.
     *
     * @throws InvalidArgumentException Si le joueur n'a pas exactement 4 pierres, 4 feuilles et 4 ciseaux.
     */
    private function initGrille(): void {
        for($r = 0; $r < $this->NBROWS; $r++) {
            $this->grille[$r] = array_fill(0, $this->NBCOLS, null);
        }

        foreach($this->joueurs as $index => $joueur) {
            $pieces = $joueur->getPieces();
            $counts = ['Pierre' => 0, 'Feuille' => 0, 'Ciseaux' => 0];
            foreach($pieces as $piece) $counts[$piece->type]++;
            foreach($counts as $type => $count) {
                if($count !== 4) {
                    throw new InvalidArgumentException("Chaque joueur doit avoir exactement 4 $type");
                }
            }

            $startRow = $index === 0 ? 0 : $this->NBROWS - 2;
            $rowOffset = 0;
            $col = 0;
            foreach($pieces as $piece) {
                $this->grille[$startRow + $rowOffset][$col] = $piece;
                $col++;
                if($col >= $this->NBCOLS) {
                    $col = 0;
                    $rowOffset++;
                }
            }
        }
    }

    /**
     * Récupère la pièce à la position donnée.
     *
     * @param int $row Ligne de la pièce.
     * @param int $col Colonne de la pièce.
     * @return object|null La pièce à la position ou null si vide.
     * @throws OutOfBoundsException Si la position est invalide.
     */
    public function getPiece(int $row, int $col) {
        if(!$this->isValidPosition($row, $col)) throw new OutOfBoundsException('Position invalide.');
        return $this->grille[$row][$col];
    }

    /**
     * Place ou déplace une pièce à la position donnée.
     *
     * @param int $row Ligne cible.
     * @param int $col Colonne cible.
     * @param object|null $piece La pièce à placer, ou null pour vider la case.
     * @throws OutOfBoundsException Si la position est invalide.
     */
    public function setPiece(int $row, int $col, $piece): void {
        if(!$this->isValidPosition($row, $col)) throw new OutOfBoundsException('Position invalide.');
        $this->grille[$row][$col] = $piece;
    }

    /**
     * Vérifie si une position est valide sur le plateau.
     *
     * @param int $row Ligne.
     * @param int $col Colonne.
     * @return bool True si la position est valide.
     */
    private function isValidPosition(int $row, int $col): bool {
        return $row >= 0 && $row < $this->NBROWS && $col >= 0 && $col < $this->NBCOLS;
    }

    /**
     * Calcule la distance maximale qu'une pièce peut se déplacer selon le nombre de pièces adjacentes.
     *
     * @param int $row Ligne de la pièce.
     * @param int $col Colonne de la pièce.
     * @return int Distance maximale.
     */
    public function maxDistance(int $row, int $col): int {
        $adjacentOffsets = [[-1,0],[1,0],[0,-1],[0,1]];
        $count = 0;
        foreach($adjacentOffsets as [$dr, $dc]) {
            $r = $row + $dr;
            $c = $col + $dc;
            if($this->isValidPosition($r, $c) && $this->grille[$r][$c] !== null) $count++;
        }
        return $count;
    }

    /**
     * Vérifie si un mouvement est valide pour une pièce (comme une reine aux échecs).
     *
     * @param int $fromRow Ligne de départ.
     * @param int $fromCol Colonne de départ.
     * @param int $toRow Ligne cible.
     * @param int $toCol Colonne cible.
     * @return bool True si le mouvement est valide.
     */
    public function canMove(int $fromRow, int $fromCol, int $toRow, int $toCol): bool {
        $piece = $this->getPiece($fromRow, $fromCol);
        if(!$piece) return false;
        $dr = $toRow - $fromRow;
        $dc = $toCol - $fromCol;
        if($dr !== 0 && $dc !== 0 && abs($dr) !== abs($dc)) return false;
        $distance = max(abs($dr), abs($dc));
        return $distance <= $this->maxDistance($fromRow, $fromCol);
    }

    /**
     * Applique une capture Chi-Fou-Mi si valide.
     *
     * @param int $fromRow Ligne de départ de l'attaquant.
     * @param int $fromCol Colonne de départ de l'attaquant.
     * @param int $toRow Ligne cible de la pièce à capturer.
     * @param int $toCol Colonne cible de la pièce à capturer.
     */
    public function capture(int $fromRow, int $fromCol, int $toRow, int $toCol): void {
        $att = $this->getPiece($fromRow, $fromCol);
        $def = $this->getPiece($toRow, $toCol);
        if(!$att || !$def) return;
        if($att->joueur === $def->joueur) return;
        $rules = ['Feuille' => 'Pierre', 'Pierre' => 'Ciseaux', 'Ciseaux' => 'Feuille'];
        if($rules[$att->type] === $def->type) {
            $this->setPiece($toRow, $toCol, $att);
            $this->setPiece($fromRow, $fromCol, null);
        }
    }

    /**
     * Change le joueur actif.
     */
    public function switchTurn(): void {
        $this->joueurActif = 1 - $this->joueurActif;
    }

    /**
     * Vérifie si un joueur a gagné.
     *
     * @return int|null Indice du joueur gagnant, ou null si aucune victoire.
     */
    public function checkVictory(): ?int {
        foreach($this->joueurs as $i => $joueur) {
            $pieces = ['Pierre'=>0,'Feuille'=>0,'Ciseaux'=>0];
            foreach($this->grille as $row) {
                foreach($row as $piece) {
                    if($piece && $piece->joueur === $joueur) $pieces[$piece->type]++;
                }
            }
            if(in_array(0,$pieces)) return 1 - $i;
        }
        return null;
    }

    /**
     * Sérialise l'objet PlateauCapaci en tableau pour JSON.
     *
     * @return array Tableau sérialisé.
     */
    public function jsonSerialize(): array {
        return [
            'NBROWS' => $this->NBROWS,
            'NBCOLS' => $this->NBCOLS,
            'joueurs' => $this->joueurs,
            'grille' => $this->grille,
            'joueurActif' => $this->joueurActif
        ];
    }

    /**
     * Désérialise un JSON en instance de PlateauCapaci.
     *
     * @param string $json Chaîne JSON.
     * @return PlateauCapaci Instance du plateau.
     * @throws InvalidArgumentException Si le JSON est invalide.
     */
    public static function jsonDeSerialize(string $json): PlateauCapaci {
        $data = json_decode($json, true);
        if(!$data) throw new InvalidArgumentException('JSON invalide.');
        $plateau = new PlateauCapaci($data['joueurs']);
        $plateau->grille = $data['grille'];
        $plateau->joueurActif = $data['joueurActif'] ?? 0;
        return $plateau;
    }
}
