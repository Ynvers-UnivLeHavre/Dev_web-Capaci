<?php

namespace App\Tests;

use App\Model\ActionCapaci;
use App\Model\PlateauCapaci;
use App\Model\Joueur;
use App\Model\PieceCapaci;
use PHPUnit\Framework\TestCase;


class ActionCapaciTest extends TestCase
{
	private $plateau;
	private ActionCapaci $action;
	private array $grid;

	protected function setUp(): void
	{
		// Mocker PlateauCapaci
		$this->plateau = $this->createMock(PlateauCapaci::class);

		// Initialiser une grille vide 6x6
		$this->grid = [];
		for ($r = 0; $r < 6; $r++) {
			$this->grid[$r] = array_fill(0, 6, null);
		}

		// Configurer getPiece pour lire la grille locale
		$this->plateau->method('getPiece')
			->willReturnCallback(function ($r, $c) {
				if ($r < 0 || $r >= 6 || $c < 0 || $c >= 6)
					return null;
				return $this->grid[$r][$c];
			});

		// Configurer setPiece pour écrire dans la grille locale
		$this->plateau->method('setPiece')
			->willReturnCallback(function ($r, $c, $p) {
				if ($r >= 0 && $r < 6 && $c >= 0 && $c < 6) {
					$this->grid[$r][$c] = $p;
				}
			});

		// Configurer getPiecesByColor
		$this->plateau->method('getPiecesByColor')
			->willReturnCallback(function ($color) {
				$pieces = [];
				for ($r = 0; $r < 6; $r++) {
					for ($c = 0; $c < 6; $c++) {
						$p = $this->grid[$r][$c];
						if ($p !== null && $p->getCouleur() === $color) {
							$pieces[] = $p;
						}
					}
				}
				return $pieces;
			});

		$this->action = new ActionCapaci($this->plateau);
	}

	private function setPiece($r, $c, $p)
	{
		$this->grid[$r][$c] = $p;
	}

	public function testIsValideMove_DistanceLimit()
	{
		// Configuration : Pierre Blanche en (2,2)
		$p = PieceCapaci::initWhitePierre();
		$this->setPiece(2, 2, $p);

		// Cas 0 voisins -> Distance 0 -> MaxDist = 0
		$this->assertFalse($this->action->isValideMove(2, 2, 2, 3), "Ne devrait pas bouger sans voisins");

		// Ajouter 1 voisin en (2,1)
		$neighbor = PieceCapaci::initWhiteFeuille();
		$this->setPiece(2, 1, $neighbor);

		// Le nombre de voisins doit être 1. Dist max = 1.
		$this->assertTrue($this->action->isValideMove(2, 2, 2, 3), "Dist 1 valide avec 1 voisin");
		$this->assertFalse($this->action->isValideMove(2, 2, 2, 4), "Dist 2 invalide avec 1 voisin");

		// Ajouter 2ème voisin en (1,2)
		$neighbor2 = PieceCapaci::initBlackCiseaux();
		$this->setPiece(1, 2, $neighbor2);

		// Le nombre de voisins doit être 2. Dist max = 2.
		$this->assertTrue($this->action->isValideMove(2, 2, 2, 4), "Dist 2 valide avec 2 voisins");
		$this->assertTrue($this->action->isValideMove(2, 2, 4, 4), "Dist 2 diagonal valide");
		$this->assertFalse($this->action->isValideMove(2, 2, 5, 5), "Dist 3 invalide avec 2 voisins");
	}

	public function testIsValideMove_Direction()
	{
		// Configuration : Pierre Blanche en (3,3)
		$p = PieceCapaci::initWhitePierre();
		$this->setPiece(3, 3, $p);

		// Nous avons besoin de 2 voisins pour permettre une distance de 2.
		// Les placer stratégiquement pour ne pas bloquer les chemins que nous voulons tester.
		// Chemin vers (3,5) nécessite (3,4) vide.
		// Chemin vers (1,3) nécessite (2,3) vide. 
		// Chemin vers (5,5) nécessite (4,4) vide.

		// Placer voisins en (3,2) (Gauche) et (4,3) (Bas)
		$this->setPiece(3, 2, PieceCapaci::initBlackPierre());
		$this->setPiece(4, 3, PieceCapaci::initBlackPierre());

		// Voisins : (3,2), (4,3). Nombre = 2. DistMax=2.

		// Horizontal Droite : (3,3)->(3,5). Chemin (3,4) dégagé.
		$this->assertTrue($this->action->isValideMove(3, 3, 3, 5), "Mouvement horizontal chemin dégagé");

		// Test du Saut : Placer un obstacle en (3,4)
		$this->setPiece(3, 4, PieceCapaci::initWhiteFeuille());
		// Le mouvement (3,3)->(3,5) doit TOUJOURS être valide car le saut est autorisé
		$this->assertTrue($this->action->isValideMove(3, 3, 3, 5), "Saut par-dessus une pièce autorisé");

		// Vertical Haut : (3,3)->(1,3). Chemin (2,3) dégagé.
		$this->assertTrue($this->action->isValideMove(3, 3, 1, 3), "Mouvement vertical chemin dégagé");

		// Diagonal Bas-Droite : (3,3)->(5,5). Chemin (4,4) dégagé.
		$this->assertTrue($this->action->isValideMove(3, 3, 5, 5), "Mouvement diagonal chemin dégagé");

		// Invalide (Mouvement de Cavalier)
		$this->assertFalse($this->action->isValideMove(3, 3, 4, 5));
	}

	public function testCaptureLogic()
	{
		// Attaquant : Pierre Blanche en (0,0)
		$this->setPiece(0, 0, PieceCapaci::initWhitePierre());
		// Voisin pour permettre le mouvement
		$this->setPiece(0, 1, PieceCapaci::initWhitePierre());

		// Cible : Ciseaux Noir en (1,1). Pierre vs Ciseaux -> Gagne
		$this->setPiece(1, 1, PieceCapaci::initBlackCiseaux());
		$this->assertTrue($this->action->isValideMove(0, 0, 1, 1), "Pierre capture Ciseaux");

		// Cible : Feuille Noire en (1,0). Pierre vs Feuille -> Perd/Invalide
		$this->setPiece(1, 0, PieceCapaci::initBlackFeuille()); // Est aussi un voisin !
		// Mouvements : (0,0) vers (1,0). Voisins de (0,0) : (0,1), (1,0). Nombre=2. MaxDist=2.
		// Cible est (1,0).
		$this->assertFalse($this->action->isValideMove(0, 0, 1, 0), "Pierre ne peut pas capturer Feuille");

		// Cible : Pierre Noire en (0,2). Pierre vs Pierre -> Invalide
		$this->setPiece(0, 2, PieceCapaci::initBlackPierre());
		$this->assertFalse($this->action->isValideMove(0, 0, 0, 2), "Pierre ne peut pas capturer Pierre");
	}

	public function testIsTypeWin()
	{
		// Plateau vide
		// Ajouter uniquement des pièces blanches. L'adversaire (Noir) n'a rien.

		$this->setPiece(0, 0, PieceCapaci::initWhitePierre());
		$this->assertTrue($this->action->isTypeWin(Joueur::WHITE));

		// Ajouter une PIERRE NOIRE.
		$this->setPiece(1, 1, PieceCapaci::initBlackPierre());
		// Noir a une Pierre via (1,1). Mais pas de Feuille ni de Ciseaux.
		// Toujours une victoire pour Blanc car Noir manque Feuille/Ciseaux.
		$this->assertTrue($this->action->isTypeWin(Joueur::WHITE));

		// Ajouter FEUILLE NOIRE et CISEAUX NOIR.
		$this->setPiece(1, 2, PieceCapaci::initBlackFeuille());
		$this->setPiece(1, 3, PieceCapaci::initBlackCiseaux());

		// Maintenant Noir a les 3 types. Pas encore de victoire.
		$this->assertFalse($this->action->isTypeWin(Joueur::WHITE));

		// Retirer les Ciseaux (simuler capture)
		$this->setPiece(1, 3, null);

		// Maintenant Noir manque Ciseaux. Victoire pour Blanc.
		$this->assertTrue($this->action->isTypeWin(Joueur::WHITE));
	}

	public function testIsBlockedWin()
	{
		// Pièce Noire en (0,0). Pas de voisins autour.
		// Distance permise = 0. Ne peut pas bouger.
		$this->setPiece(0, 0, PieceCapaci::initBlackPierre());

		// Vérifier isBlockedWin(WHITE) -> true car Noir ne peut pas bouger.
		$this->assertTrue($this->action->isBlockedWin(Joueur::WHITE));

		// Ajouter un voisin pour la pièce Noire -> Pièce Blanche en (0,1).
		$this->setPiece(0, 1, PieceCapaci::initWhiteFeuille());
		// Maintenant Pierre Noire en (0,0) a 1 voisin. Dist max = 1.
		// Peut bouger vers (1,0) (vide).
		$this->assertFalse($this->action->isBlockedWin(Joueur::WHITE));

		// Bloquer (1,0)
		$this->setPiece(1, 0, PieceCapaci::initWhiteFeuille());
		// Maintenant nombre de voisins = 2. Dist max = 2.

		// Nous avons (0,1) et (1,0) occupés.
		// (0,0)->(0,2) bloqué par (0,1).
		// (0,0)->(2,0) bloqué par (1,0).
		// (0,0)->(1,1) (Diagonal, dist 1). Vide ?
		// S'assurer que (1,1) est vide.

		// NE DEVRAIT PAS être bloqué car (1,1) est disponible.
		$this->assertFalse($this->action->isBlockedWin(Joueur::WHITE));

		// Maintenant bloquer (1,1)
		$this->setPiece(1, 1, PieceCapaci::initWhiteFeuille());

		// Avec la règle du saut, (0,0) peut sauter par-dessus (0,1), (1,0) et (1,1)
		// pour atteindre (0,2), (2,0) et (2,2).
		// Il faut donc aussi bloquer ces destinations.
		$this->setPiece(0, 2, PieceCapaci::initWhiteFeuille());
		$this->setPiece(2, 0, PieceCapaci::initWhiteFeuille());
		$this->setPiece(2, 2, PieceCapaci::initWhiteFeuille());

		// (0,0)->(2,2) (Dist 2 diagonale). Chemin (1,1) occupé mais SAUTABLE. Destination (2,2) PERDANTE.
		// Donc maintenant (0,0) est totalement bloqué pour de vrai.

		$this->assertTrue($this->action->isBlockedWin(Joueur::WHITE));
	}
}