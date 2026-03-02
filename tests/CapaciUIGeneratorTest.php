<?php

namespace App\Tests;

use App\View\CapaciUIGenerator;
use App\Model\PartieCapaci;
use App\Model\Joueur;
use PHPUnit\Framework\TestCase;


require_once __DIR__ . '/../vendor/autoload.php';

class CapaciUIGeneratorTest extends TestCase
{
	private PartieCapaci $partie;

	protected function setUp(): void
	{
		$this->partie = new PartieCapaci("Alice", "Bob");
	}

	public function testGenererPageDebutTour()
	{
		// Alice (Blanc) doit jouer
		$html = CapaciUIGenerator::genererPageDebutTour($this->partie);

		$this->assertStringContainsString("Tour de Alice", $html);
		$this->assertStringContainsString('<form method="POST"', $html);
		$this->assertStringContainsString('name="action" value="selection_piece"', $html);

		// Vérifier qu'il y a des pièces blanches actives (Alice est blanc)
		// piece-blanc is-active
		$this->assertStringContainsString('piece-blanc is-active', $html);

		// Vérifier que les pièces noires sont inactives (ou disabled)
		// piece-noir is-disabled
		$this->assertStringContainsString('piece-noir is-disabled', $html);
	}

	public function testGenererPageFinTour()
	{
		// Supposons qu'Alice a sélectionné sa pièce en (0,0) (qui est une de ses pièces)
		$html = CapaciUIGenerator::genererPageFinTour($this->partie, 0, 0, 1);

		$this->assertStringContainsString("Choix destination", $html);
		$this->assertStringContainsString('name="action" value="choix_destination"', $html);
		$this->assertStringContainsString('name="x_orig" value="0"', $html);

		// La pièce sélectionnée doit être "active" (pour annuler) ou marquée spécifiquement
		// Dans mon implémentation j'ai mis 'return true' pour (xOrig, yOrig).
		// Donc on cherche si la case 0,0 est active.
		// C'est dur de tester le HTML exact sans parser, mais on peut chercher des patterns.

		// On vérifie qu'une case vide est active (exemple (2,2) est vide au début)
		// Les cases vides actifs sont juste <button class="case case-vide" ...>
		// CaseCapaciUI ne met pas 'is-active' sur les cases vides, elles sont juste là.
		$this->assertStringContainsString('class="case case-vide"', $html);
	}

	public function testGenererPageConfirmation()
	{
		$html = CapaciUIGenerator::genererPageConfirmation($this->partie, 0, 0, 1, 0, 1);

		$this->assertStringContainsString("Confirmation", $html);
		$this->assertStringContainsString("De (0, 0) vers (1, 0)", $html);
		$this->assertStringContainsString('value="confirmer_deplacement"', $html);
		$this->assertStringContainsString('name="confirmer" value="oui"', $html);
	}

	public function testGenererPageVictoire()
	{
		$gagnant = $this->partie->getJoueur1();
		$html = CapaciUIGenerator::genererPageVictoire($this->partie, $gagnant);

		$this->assertStringContainsString("Victoire !", $html);
		$this->assertStringContainsString("Alice", $html);
		$this->assertStringContainsString("Retour au salon", $html);
	}
}
