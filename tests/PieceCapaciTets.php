<?php

namespace tests;

use PHPUnit\Framework\TestCase;
use PieceCapaci;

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
        echo $output;
    }
}