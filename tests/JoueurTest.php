<?php

namespace App\Tests;

use App\Model\Joueur;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;


class JoueurTest extends TestCase
{
	public function testConstructorAndGetters()
	{
		$joueur = new Joueur('Alice', Joueur::WHITE);
		$this->assertSame('Alice', $joueur->getPseudo());
		$this->assertSame(Joueur::WHITE, $joueur->getCouleur());

		$joueur2 = new Joueur('Bob', Joueur::BLACK);
		$this->assertSame('Bob', $joueur2->getPseudo());
		$this->assertSame(Joueur::BLACK, $joueur2->getCouleur());
	}

	public function testJsonSerialize()
	{
		$joueur = new Joueur('Charlie', Joueur::WHITE);
		$json = json_encode($joueur);
		$this->assertJsonStringEqualsJsonString(
			'{"pseudo": "Charlie", "couleur": 0}',
			$json
		);
	}

	public function testJsonDeSerialize()
	{
		$data = ['pseudo' => 'Dave', 'couleur' => Joueur::BLACK];
		$joueur = Joueur::jsonDeSerialize($data);

		$this->assertInstanceOf(Joueur::class, $joueur);
		$this->assertSame('Dave', $joueur->getPseudo());
		$this->assertSame(Joueur::BLACK, $joueur->getCouleur());
	}

	public function testJsonDeSerializeInvalidData()
	{
		$this->expectException(InvalidArgumentException::class);
		Joueur::jsonDeSerialize(['pseudo' => 'Evan']); // Couleur manquante
	}
}
