<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../src/PartieCapaci.php';
require_once __DIR__ . '/../src/Joueur.php';
require_once __DIR__ . '/../src/PlateauCapaci.php';
require_once __DIR__ . '/../src/PieceCapaci.php';

class PartieCapaciTest extends TestCase
{
	public function testConstructeur()
	{
		$partie = new PartieCapaci("Alice", "Bob");

		$this->assertInstanceOf(PartieCapaci::class, $partie);
		$this->assertEquals("Alice", $partie->getJoueur1()->getPseudo());
		$this->assertEquals("Bob", $partie->getJoueur2()->getPseudo());

		// Le joueur 1 (Blanc) commence
		$this->assertEquals($partie->getJoueur1(), $partie->getJoueurActif());
		$this->assertEquals(Joueur::WHITE, $partie->getJoueurActif()->getCouleur());

		$this->assertEquals(PartieCapaci::DEBUT, $partie->getEtatPartie());
		$this->assertInstanceOf(PlateauCapaci::class, $partie->getPlateau());
	}

	public function testTourSuivant()
	{
		$partie = new PartieCapaci("Alice", "Bob");

		// Alice commence
		$this->assertEquals("Alice", $partie->getJoueurActif()->getPseudo());

		// Tour suivant -> Bob
		$partie->tourSuivant();
		$this->assertEquals("Bob", $partie->getJoueurActif()->getPseudo());
		$this->assertEquals(PartieCapaci::EN_COURS, $partie->getEtatPartie());

		// Tour suivant -> Retour Alice
		$partie->tourSuivant();
		$this->assertEquals("Alice", $partie->getJoueurActif()->getPseudo());
	}

	public function testSetEtat()
	{
		$partie = new PartieCapaci("Alice", "Bob");
		$partie->setEtatPartie(PartieCapaci::TERMINEE);

		$this->assertTrue($partie->estTerminee());
		$this->assertEquals(PartieCapaci::TERMINEE, $partie->getEtatPartie());
	}

	public function testSerialization()
	{
		$partie = new PartieCapaci("Alice", "Bob");
		$partie->tourSuivant(); // C'est à Bob

		$json = json_encode($partie);
		$data = json_decode($json, true);

		$partieRestored = PartieCapaci::jsonDeSerialize($data);

		$this->assertEquals("Alice", $partieRestored->getJoueur1()->getPseudo());
		$this->assertEquals("Bob", $partieRestored->getJoueur2()->getPseudo());
		$this->assertEquals("Bob", $partieRestored->getJoueurActif()->getPseudo()); // Bob était actif
		$this->assertEquals(PartieCapaci::EN_COURS, $partieRestored->getEtatPartie());
	}
}
