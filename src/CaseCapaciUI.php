<?php

class CaseCapaciUI
{
    /**
     * Génère le code HTML d'un bouton pour une case vide
     * @param int $x Coordonnée X
     * @param int $y Coordonnée Y
     * @return string Code HTML du bouton
     */
    public static function genererCaseVide(int $x, int $y): string
    {
        return "<button class='case-vide' data-x='{$x}' data-y='{$y}'></button>";
    }

    /**
     * Génère le code HTML d'un bouton pour une case avec une pièce
     * @param int $x Coordonnée X
     * @param int $y Coordonnée Y
     * @param string $piece Symbole ou nom de la pièce à afficher
     * @return string Code HTML du bouton
     */
    public static function genererCaseAvecPiece(int $x, int $y, string $piece): string
    {
        return "<button class='case-piece' data-x='{$x}' data-y='{$y}'>{$piece}</button>";
    }
}