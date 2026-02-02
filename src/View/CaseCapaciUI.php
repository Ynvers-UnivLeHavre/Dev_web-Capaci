<?php
/**
 * Classe CaseCapaciUI
 * Responsable de la génération du code HTML des composants du plateau.
 */
class CaseCapaciUI {

    /**
     * Génère le HTML d'une case vide.
     * @param int $x Position X
     * @param int $y Position Y
     * @return string Bouton HTML
     */
    public static function genererCaseVide(int $x, int $y): string {
        return sprintf(
            '<button type="submit" name="coords" value="%d,%d" class="case case-vide" title="Case vide (%d,%d)"></button>',
            $x, $y, $x, $y
        );
    }

    /**
     * Génère le HTML d'une case occupée par une pièce.
     * @param int $x Position X
     * @param int $y Position Y
     * @param string $type Type : pierre, feuille, ciseaux
     * @param string $camp Joueur : blanc ou noir
     * @param bool $active La pièce est-elle sélectionnable
     * @return string Bouton HTML
     */
    public static function genererCasePiece(
        int $x,
        int $y,
        string $type,
        string $camp,
        bool $active = true
    ): string {

        $icones = [
            'pierre'  => '🪨',
            'feuille' => '📄',
            'ciseaux' => '✂️'
        ];

        $type = strtolower($type);
        $camp = strtolower($camp);

        $visuel = $icones[$type] ?? '?';
        $classeEtat = $active ? 'is-active' : 'is-disabled';
        $disabled = $active ? '' : 'disabled';

        return sprintf(
            '<button type="submit" name="coords" value="%d,%d" class="case piece-%s %s" title="%s %s (%d,%d)" %s><span class="piece-icon">%s</span></button>',
            $x,
            $y,
            $camp,
            $classeEtat,
            ucfirst($camp),
            ucfirst($type),
            $x,
            $y,
            $disabled,
            $visuel
        );
    }
}
