<?php

namespace App\Tests;

use App\View\CaseCapaciUI;
use App\Model\Joueur;
use App\Model\PieceCapaci;
use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../vendor/autoload.php';

class CaseCapaciUITest extends TestCase
{
	public function testGenererCaseVideActive()
	{
		$html = CaseCapaciUI::genererCase(0, 0, null, [
			'joueurActif' => new Joueur('Test', Joueur::WHITE),
			'phase' => CaseCapaciUI::PHASE_DESTINATION,
			'selection' => ['x' => 1, 'y' => 1],
			'possibleMoves' => ['0,0']
		]);
		// Case vide en phase destination = active (car pas de pièce dessus et on a une sélection ailleurs)
		$this->assertStringContainsString('class="case case-vide', $html);
		$this->assertStringNotContainsString('disabled', $html);
	}

	public function testGenererCaseVideInactive()
	{
		$html = CaseCapaciUI::genererCase(0, 0, null, ['joueurActif' => new Joueur('Test', Joueur::WHITE), 'phase' => CaseCapaciUI::PHASE_SELECTION]);
		// Case vide en phase sélection = inactive
		$this->assertStringContainsString('disabled', $html);
	}

	public function testGenererCasePieceActive()
	{
		// Joueur Blanc, Piece Blanche, Phase Selection => Active
		$joueur = new Joueur('Test', Joueur::WHITE);
		$piece = PieceCapaci::initWhitePierre();
		$context = ['joueurActif' => $joueur, 'phase' => CaseCapaciUI::PHASE_SELECTION];

		$html = CaseCapaciUI::genererCase(0, 0, $piece, $context);

		$this->assertStringContainsString('class="case piece-blanc is-active"', $html);
		$this->assertStringContainsString('piece-icon', $html);
		$this->assertStringNotContainsString('disabled', $html);
	}

	public function testGenererCasePieceInactive()
	{
		// Joueur Blanc, Piece Noire, Phase Selection => Inactive
		$joueur = new Joueur('Test', Joueur::WHITE);
		$piece = PieceCapaci::initBlackPierre();
		$context = ['joueurActif' => $joueur, 'phase' => CaseCapaciUI::PHASE_SELECTION];

		$html = CaseCapaciUI::genererCase(0, 0, $piece, $context);

		$this->assertStringContainsString('class="case piece-noir is-disabled"', $html);
		$this->assertStringContainsString('disabled', $html);
	}
}