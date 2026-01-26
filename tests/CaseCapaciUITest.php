<?php

require_once __DIR__ . '/../src/CaseCapaciUI.php';

use PHPUnit\Framework\TestCase;

/**
 * Classe de test pour CaseCapaciUI
 *
 * Vérifie que la génération des boutons HTML pour les cases vides et avec pièce
 * retourne exactement le code HTML attendu, selon les paramètres fournis.
 */
class CaseCapaciUITest extends TestCase
{

    /**
     * Teste la génération d'une case vide
     */
    public function testGenererCaseVide()
    {
        $x = 2;
        $y = 3;
        $html = CaseCapaciUI::genererCaseVide($x, $y);
        $this->assertEquals("<button class='case-vide' data-x='2' data-y='3'></button>", $html);
    }
    /**
     * Teste la génération d'une case avec piece
     */

    public function testGenererCaseAvecPiece()
    {
        $x = 4;
        $y = 1;
        $piece = 'Pion';
        $html = CaseCapaciUI::genererCaseAvecPiece($x, $y, $piece);
        $this->assertEquals("<button class='case-piece' data-x='4' data-y='1'>Pion</button>", $html);

        $piece = 'Pion';
        $html = CaseCapaciUI::genererCaseAvecPiece($x, $y, $piece);
        $this->assertEquals("<button class='case-piece' data-x='4' data-y='1'>Pion</button>", $html);
    }
}
