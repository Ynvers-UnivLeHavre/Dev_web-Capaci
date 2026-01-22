<?php

namespace tests;

use PHPUnit\Framework\TestCase;
use PieceCapaci;
use PlateauCapaci;
use ActionCapaci;

class ActionCapaciTest extends TestCase
{
	private $plateau;
	private ActionCapaci $action;
	private array $grid;

	protected function setUp(): void
	{
		// Mock PlateauCapaci
		$this->plateau = $this->createMock(PlateauCapaci::class);

		// Initialize empty 6x6 grid
		$this->grid = [];
		for ($r = 0; $r < 6; $r++) {
			$this->grid[$r] = array_fill(0, 6, null);
		}

		// Configure getPiece to read from local grid
		$this->plateau->method('getPiece')
			->willReturnCallback(function ($r, $c) {
				if ($r < 0 || $r >= 6 || $c < 0 || $c >= 6)
					return null;
				return $this->grid[$r][$c];
			});

		// Configure setPiece to write to local grid
		$this->plateau->method('setPiece')
			->willReturnCallback(function ($r, $c, $p) {
				if ($r >= 0 && $r < 6 && $c >= 0 && $c < 6) {
					$this->grid[$r][$c] = $p;
				}
			});

		$this->action = new ActionCapaci($this->plateau);
	}

	private function setPiece($r, $c, $p)
	{
		$this->grid[$r][$c] = $p;
	}

	public function testIsValideMove_DistanceLimit()
	{
		// Setup: White Rock at (2,2)
		$p = PieceCapaci::initWhitePierre();
		$this->setPiece(2, 2, $p);

		// Case 0 neighbors -> Distance 0 -> MaxDist = 0
		$this->assertFalse($this->action->isValideMove(2, 2, 2, 3), "Should not move with 0 neighbors");

		// Add 1 neighbor at (2,1)
		$neighbor = PieceCapaci::initWhiteFeuille();
		$this->setPiece(2, 1, $neighbor);

		// Count neighbors should be 1. Max dist = 1.
		$this->assertTrue($this->action->isValideMove(2, 2, 2, 3), "Dist 1 valid with 1 neighbor");
		$this->assertFalse($this->action->isValideMove(2, 2, 2, 4), "Dist 2 invalid with 1 neighbor");

		// Add 2nd neighbor at (1,2)
		$neighbor2 = PieceCapaci::initBlackCiseaux();
		$this->setPiece(1, 2, $neighbor2);

		// Count neighbors should be 2. Max dist = 2.
		$this->assertTrue($this->action->isValideMove(2, 2, 2, 4), "Dist 2 valid with 2 neighbors");
		$this->assertTrue($this->action->isValideMove(2, 2, 4, 4), "Dist 2 diagonal valid");
		$this->assertFalse($this->action->isValideMove(2, 2, 5, 5), "Dist 3 invalid with 2 neighbors");
	}

	public function testIsValideMove_Direction()
	{
		// Setup: White Rock at (3,3) with 4 neighbors to allow movement
		$p = PieceCapaci::initWhitePierre();
		$this->setPiece(3, 3, $p);
		$this->setPiece(3, 2, PieceCapaci::initBlackPierre());
		$this->setPiece(3, 4, PieceCapaci::initBlackPierre());
		$this->setPiece(2, 3, PieceCapaci::initBlackPierre());
		$this->setPiece(4, 3, PieceCapaci::initBlackPierre());

		// Horizontal
		$this->assertTrue($this->action->isValideMove(3, 3, 3, 5));
		// Vertical
		$this->assertTrue($this->action->isValideMove(3, 3, 1, 3));
		// Diagonal
		$this->assertTrue($this->action->isValideMove(3, 3, 5, 5));
		// Invalid (Knight move)
		$this->assertFalse($this->action->isValideMove(3, 3, 4, 5));
	}

	public function testCaptureLogic()
	{
		// Attacker: White Rock at (0,0)
		$this->setPiece(0, 0, PieceCapaci::initWhitePierre());
		// Neighbor to allow move
		$this->setPiece(0, 1, PieceCapaci::initWhitePierre());

		// Target: Black Scissors at (1,1). Rock vs Scissors -> Win
		$this->setPiece(1, 1, PieceCapaci::initBlackCiseaux());
		$this->assertTrue($this->action->isValideMove(0, 0, 1, 1), "Rock captures Scissors");

		// Target: Black Paper at (1,0). Rock vs Paper -> Lose/Invalid
		$this->setPiece(1, 0, PieceCapaci::initBlackFeuille()); // Also is a neighbor!
		// Moves: (0,0) to (1,0). Neighbors of (0,0): (0,1), (1,0). Count=2. MaxDist=2.
		// Target is (1,0).
		$this->assertFalse($this->action->isValideMove(0, 0, 1, 0), "Rock cannot capture Paper");

		// Target: Black Rock at (0,2). Rock vs Rock -> Invalid
		$this->setPiece(0, 2, PieceCapaci::initBlackPierre());
		$this->assertFalse($this->action->isValideMove(0, 0, 0, 2), "Rock cannot capture Rock");
	}

	public function testIsTypeWin()
	{
		// Empty board
		// Add only White pieces. Opponent (Black) has nothing.

		$this->setPiece(0, 0, PieceCapaci::initWhitePierre());
		$this->assertTrue($this->action->isTypeWin(PieceCapaci::WHITE));

		// Add one BLACK PIERRE.
		$this->setPiece(1, 1, PieceCapaci::initBlackPierre());
		// Black has Pierre via (1,1). But no Feuille and no Ciseaux.
		// Still a win for White because Black misses Feuille/Ciseaux.
		$this->assertTrue($this->action->isTypeWin(PieceCapaci::WHITE));

		// Add BLACK FEUILLE and BLACK CISEAUX.
		$this->setPiece(1, 2, PieceCapaci::initBlackFeuille());
		$this->setPiece(1, 3, PieceCapaci::initBlackCiseaux());

		// Now Black has all 3 types. Not a win yet.
		$this->assertFalse($this->action->isTypeWin(PieceCapaci::WHITE));

		// Remove the Ciseaux (simulate capture)
		$this->setPiece(1, 3, null);

		// Now Black misses Ciseaux. Win for White.
		$this->assertTrue($this->action->isTypeWin(PieceCapaci::WHITE));
	}

	public function testIsBlockedWin()
	{
		// Black Piece at (0,0). No neighbors around it at all.
		// Distance allowed = 0. Can't move.
		$this->setPiece(0, 0, PieceCapaci::initBlackPierre());

		// Verify isBlockedWin(WHITE) -> true because Black cannot move.
		$this->assertTrue($this->action->isBlockedWin(PieceCapaci::WHITE));

		// Add a neighbor for Black piece -> White piece at (0,1).
		$this->setPiece(0, 1, PieceCapaci::initWhiteFeuille());
		// Now Black Pierre at (0,0) has 1 neighbor. Max dist = 1.

		// Possible move check:
		// (0,0) -> (0,1)? Target White Feuille. Rock vs Feuille -> Cannot capture.
		// (0,0) -> (1,0)? Empty? Yes.
		// So Black can move to (1,0). Not Blocked.
		$this->assertFalse($this->action->isBlockedWin(PieceCapaci::WHITE));

		// Block (1,0)
		$this->setPiece(1, 0, PieceCapaci::initWhiteFeuille());
		// Block (1,1) (Diagonal, dist 1)
		$this->setPiece(1, 1, PieceCapaci::initWhiteFeuille());

		// Neighbors of (0,0): (0,1), (1,0). Count = 2. Max dist = 2.

		// Can jump to (0,2)? Empty. Yes.
		$this->assertFalse($this->action->isBlockedWin(PieceCapaci::WHITE));

		// Fill (0,2), (2,0), (2,2) with White Feuilles.
		$this->setPiece(0, 2, PieceCapaci::initWhiteFeuille());
		$this->setPiece(2, 0, PieceCapaci::initWhiteFeuille());
		$this->setPiece(2, 2, PieceCapaci::initWhiteFeuille());

		// Now strictly blocked?
		// (0,0) max dist 2.
		// Neighbors: (0,1), (1,0).
		// Moves:
		// (0,1) Blocked/Lose
		// (0,2) Blocked/Lose
		// (1,0) Blocked/Lose
		// (2,0) Blocked/Lose
		// (1,1) Blocked/Lose
		// (2,2) Blocked/Lose
		// All blocked.
		$this->assertTrue($this->action->isBlockedWin(PieceCapaci::WHITE));
	}
}