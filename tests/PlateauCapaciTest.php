<?php

namespace App\Tests;

use App\Model\PlateauCapaci;
use App\Model\Joueur;
use App\Model\PieceCapaci;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;


class PlateauCapaciTest extends TestCase
{
	public function testConstructorValid()
	{
		$j1 = new Joueur("White", Joueur::WHITE);
		$j2 = new Joueur("Black", Joueur::BLACK);
		$p = new PlateauCapaci([$j1, $j2]);

		$this->assertInstanceOf(PlateauCapaci::class, $p);
		$this->assertEquals(6, $p->NBROWS);
		$this->assertEquals(6, $p->NBCOLS);
	}

	public function testConstructorInvalidCount()
	{
		$this->expectException(InvalidArgumentException::class);
		new PlateauCapaci([new Joueur("A", Joueur::WHITE)]);
	}

	public function testConstructorInvalidType()
	{
		$this->expectException(InvalidArgumentException::class);
		new PlateauCapaci([new Joueur("A", Joueur::WHITE), "NotAJoueur"]);
	}

	public function testInitGrille()
	{
		$j1 = new Joueur("White", Joueur::WHITE);
		$j2 = new Joueur("Black", Joueur::BLACK);
		$plateau = new PlateauCapaci([$j1, $j2]);

		// Vérifier les pièces initiales
		// Pièces blanches aux rangées 0 et 1
		for ($r = 0; $r <= 1; $r++) {
			for ($c = 0; $c < 6; $c++) {
				$p = $plateau->getPiece($r, $c);
				$this->assertNotNull($p, "Piece at $r,$c should not be null");
				$this->assertSame(Joueur::WHITE, $p->getCouleur());
			}
		}

		// Pièces noires aux rangées 4 et 5
		for ($r = 4; $r <= 5; $r++) {
			for ($c = 0; $c < 6; $c++) {
				$p = $plateau->getPiece($r, $c);
				$this->assertNotNull($p, "Piece at $r,$c should not be null");
				$this->assertSame(Joueur::BLACK, $p->getCouleur());
			}
		}

		// Rangées du milieu vides
		for ($r = 2; $r <= 3; $r++) {
			for ($c = 0; $c < 6; $c++) {
				$this->assertNull($plateau->getPiece($r, $c));
			}
		}
	}

	public function testGetSetPiece()
	{
		$j1 = new Joueur("White", Joueur::WHITE);
		$j2 = new Joueur("Black", Joueur::BLACK);
		$plateau = new PlateauCapaci([$j1, $j2]);

		// Placer une pièce manuellement
		$p = PieceCapaci::initWhitePierre();
		$plateau->setPiece(2, 2, $p);
		$this->assertSame($p, $plateau->getPiece(2, 2));

		// La retirer
		$plateau->setPiece(2, 2, null);
		$this->assertNull($plateau->getPiece(2, 2));
	}

	public function testGetPiecesByColor()
	{
		$j1 = new Joueur("White", Joueur::WHITE);
		$j2 = new Joueur("Black", Joueur::BLACK);
		$plateau = new PlateauCapaci([$j1, $j2]);

		// Configuration initiale : 12 pièces blanches
		$whites = $plateau->getPiecesByColor(Joueur::WHITE);
		$this->assertCount(12, $whites);

		// En retirer une
		$plateau->setPiece(0, 0, null);
		$whites = $plateau->getPiecesByColor(Joueur::WHITE);
		$this->assertCount(11, $whites);
	}

	public function testJsonSerialize()
	{
		$j1 = new Joueur("White", Joueur::WHITE);
		$j2 = new Joueur("Black", Joueur::BLACK);
		$plateau = new PlateauCapaci([$j1, $j2]);

		$json = json_encode($plateau);
		$this->assertStringContainsString('"NBROWS":6', $json);
		$this->assertStringContainsString('"joueurs":', $json);
		$this->assertStringContainsString('"grille":', $json);
	}

	public function testJsonDeSerialize()
	{
		$j1 = new Joueur("White", Joueur::WHITE);
		$j2 = new Joueur("Black", Joueur::BLACK);
		$plateau = new PlateauCapaci([$j1, $j2]);

		$json = json_encode($plateau);
		$data = json_decode($json, true);

		$plateau2 = PlateauCapaci::jsonDeSerialize($data);
		$this->assertInstanceOf(PlateauCapaci::class, $plateau2);
		$this->assertEquals(6, $plateau2->NBROWS);
		// Vérifier que les pièces existent
		$this->assertNotNull($plateau2->getPiece(0, 0));
	}
}
