<?php

namespace App\Tests;

use App\Model\PieceCapaci;
use App\Model\Joueur;
use PHPUnit\Framework\TestCase;


class PieceCapaciTest extends TestCase
{
	public function testInitWhitePierre()
	{
		$p = PieceCapaci::initWhitePierre();
		$this->assertSame(PieceCapaci::PIERRE, $p->getType());
		$this->assertSame(Joueur::WHITE, $p->getCouleur());
	}

	public function testInitWhiteFeuille()
	{
		$p = PieceCapaci::initWhiteFeuille();
		$this->assertSame(PieceCapaci::FEUILLE, $p->getType());
		$this->assertSame(Joueur::WHITE, $p->getCouleur());
	}

	public function testInitWhiteCiseaux()
	{
		$p = PieceCapaci::initWhiteCiseaux();
		$this->assertSame(PieceCapaci::CISEAUX, $p->getType());
		$this->assertSame(Joueur::WHITE, $p->getCouleur());
	}

	public function testInitBlackPierre()
	{
		$p = PieceCapaci::initBlackPierre();
		$this->assertSame(PieceCapaci::PIERRE, $p->getType());
		$this->assertSame(Joueur::BLACK, $p->getCouleur());
	}

	public function testInitBlackFeuille()
	{
		$p = PieceCapaci::initBlackFeuille();
		$this->assertSame(PieceCapaci::FEUILLE, $p->getType());
		$this->assertSame(Joueur::BLACK, $p->getCouleur());
	}

	public function testInitBlackCiseaux()
	{
		$p = PieceCapaci::initBlackCiseaux();
		$this->assertSame(PieceCapaci::CISEAUX, $p->getType());
		$this->assertSame(Joueur::BLACK, $p->getCouleur());
	}

	public function testJsonSerialize()
	{
		$p = PieceCapaci::initWhitePierre();
		$json = json_encode($p);
		// On attend type 0 (PIERRE) et couleur 0 (BLANC)
		$this->assertJsonStringEqualsJsonString(
			'{"type": 0, "couleur": 0}',
			$json
		);
	}

	public function testJsonDeSerialize()
	{
		$data = ['type' => PieceCapaci::FEUILLE, 'couleur' => Joueur::BLACK];
		$p = PieceCapaci::jsonDeSerialize($data);

		$this->assertInstanceOf(PieceCapaci::class, $p);
		$this->assertSame(PieceCapaci::FEUILLE, $p->getType());
		$this->assertSame(Joueur::BLACK, $p->getCouleur());
	}
}
