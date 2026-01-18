<?php

namespace tests;

use PHPUnit\Framework\TestCase;
use PieceCapaci;
use function PHPUnit\Framework\assertStringEndsWith;

class PieceCapaciTets extends TestCase
{
    private PieceCapaci $pieceCapaci;

    public function setUp() : void
    {
        $this->pieceCapaci = PieceCapaci::initBlackCiseaux();
    }

    public function testEcho(): void
    {
        $output = $this->pieceCapaci->__toString();
        $this->assertNotEmpty($output);
        assertStringEndsWith("Ciseaux Black", $output);
        echo $output;
    }

    public function testFactoryMethodsCreateCorrectState(): void
    {
        $whitePierre = PieceCapaci::initWhitePierre();
        $this->assertEquals(PieceCapaci::PIERRE, $whitePierre->getType());
        $this->assertEquals(PieceCapaci::WHITE, $whitePierre->getCouleur());

        $blackFeuille = PieceCapaci::initBlackFeuille();
        $this->assertEquals(PieceCapaci::FEUILLE, $blackFeuille->getType());
        $this->assertEquals(PieceCapaci::BLACK, $blackFeuille->getCouleur());
    }

    public function testAccessorsAreConsistent(): void
    {
        $piece = PieceCapaci::initWhiteCiseaux();
        $type = $piece->getType();
        $color = $piece->getCouleur();

        $this->assertSame($type, $piece->getType());
        $this->assertSame($color, $piece->getCouleur());
    }

    public function testJsonSerialization(): void
    {
        $piece = PieceCapaci::initBlackPierre();
        $expected = json_encode(['type' => 0, 'color' => 1]);
        $this->assertJsonStringEqualsJsonString($expected, json_encode($piece));
    }

    public function testConstantsValues(): void
    {
        $this->assertSame(0, PieceCapaci::PIERRE);
        $this->assertSame(1, PieceCapaci::FEUILLE);
        $this->assertSame(2, PieceCapaci::CISEAUX);
    }
}
