<?php

namespace tests;

use PHPUnit\Framework\TestCase;
use ActionCapaci;
use PlateauCapaci;

class ActionCapaciTest extends TestCase
{
    private $action;
    private $plateauMock;

    /**
     * Cette méthode s'exécute avant le test
     */
    protected function setUp(): void
    {
        // 1. On crée un double (mock) du plateau
        $this->plateauMock = $this->createMock(PlateauCapaci::class);

        // 2. On initialise l'objet ActionCapaci avec ce plateau
        $this->action = new ActionCapaci($this->plateauMock);
    }
    public function testMoveHorsPlateauEstInvalide()
    {
        $result = $this->action->isValideMove(0, 0, 7, 0);
        $this->assertFalse($result, "Un mouvement hors plateau doit être invalide.");
    }
}