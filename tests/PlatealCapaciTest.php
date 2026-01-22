<?php

namespace tests;

use PHPUnit\Framework\TestCase;
use PieceCapaci;
use PlateauCapaci;
class PlatealCapaci extends TestCase
{

	private PlateauCapaci $plateauCapaci;

	protected function setUp(): void
	{
		$this->plateauCapaci = new PlateauCapaci();
	}

	public function testPieceCapaci() : void
	{
		$this->assertSame(1, PieceCapaci::FEUILLE);
	}

	public function testGetPiece() : void
	{
		$this->plateauCapaci->getPiece(0, 0);

	}
	public function testSetPiece() : void
	{

	}
}