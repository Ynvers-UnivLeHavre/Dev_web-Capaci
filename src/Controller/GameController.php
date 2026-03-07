<?php
namespace App\Controller;

use App\Model\PDOCapaci;
use App\Model\PartieCapaci;
use App\Model\ActionCapaci;
use App\View\CapaciUIGenerator;
use App\Model\Joueur;

/**
 * Contrôleur de Jeu Principal (Cœur de l'application)
 * Gère le cycle de vie complet d'une partie et la liaison complexe entre
 * la base de données (PDO), les règles du jeu (Action), et l'interface (UI).
 */
class GameController
{
	private PDOCapaci $pdo;

	public function __construct()
	{
		$this->pdo = PDOCapaci::getInstance();
	}

	// ==========================================
	// ACTIONS (Modifications d'état via action.php)
	// ==========================================

	/**
	 * Initialise une nouvelle partie vide en attente d'un adversaire.
	 */
	public function creerPartie(Joueur $joueurActuel): void
	{
		$result = $this->pdo->creerPartieEnAttente($joueurActuel);
		header("Location: index.php?id=" . $result['id']);
		exit;
	}

	/**
	 * Associe un joueur adverse à une partie existante via un code à 6 lettres.
	 */
	public function rejoindrePartie(Joueur $joueurActuel): void
	{
		$code = trim($_POST['code_join'] ?? '');
		$partieData = $this->pdo->getPartieByCode($code);

		if (!$partieData) {
			$_SESSION['erreur_join'] = "Code de partie invalide.";
			header("Location: index.php");
			exit;
		}

		if ($partieData['etat_partie'] !== 'ATTENTE') {
			$_SESSION['erreur_join'] = "Cette partie n'est plus en attente d'adversaire.";
			header("Location: index.php");
			exit;
		}

		$id_partie = (int) $partieData['id_partie'];
		$this->pdo->rejoindrePartie($id_partie, $joueurActuel);

		$_SESSION['etat_tour'] = 'CHOIX_PIECE';
		header("Location: index.php?id=" . $id_partie);
		exit;
	}

	/**
	 * Déclare forfait pour le joueur actuel et attribue la victoire à l'adversaire.
	 */
	public function abandonnerPartie(Joueur $joueurActuel, int $id_partie): void
	{
		$partieRow = $this->pdo->getPartieById($id_partie);
		if (!$partieRow) {
			header("Location: index.php");
			exit;
		}

		$partie = PartieCapaci::jsonDeSerialize(json_decode($partieRow['json_data'], true));
		$createur_id = $partieRow['createur_id'];
		$adversaire_id = $partieRow['adversaire_id'];
		$gagnant_id = ($joueurActuel->getId() == $createur_id) ? $adversaire_id : $createur_id;

		$this->pdo->sauvegarderPartie($id_partie, $partie, 'TERMINEE', $gagnant_id);
		header("Location: index.php?id=" . $id_partie);
		exit;
	}

	/**
	 * Machine à états gérant le flux d'un tour de jeu physique sur le plateau.
	 * Phase 1: CHOIX_PIECE -> Phase 2: CHOIX_DESTINATION -> Phase 3: CONFIRMATION
	 */
	public function gererTour(Joueur $joueurActuel, int $id_partie, string $action): void
	{
		$partieRow = $this->pdo->getPartieById($id_partie);
		if (!$partieRow)
			return;

		$partie = PartieCapaci::jsonDeSerialize(json_decode($partieRow['json_data'], true));
		$actionCapaci = new ActionCapaci($partie->getPlateau());
		$etatTour = $_SESSION['etat_tour'] ?? 'CHOIX_PIECE';

		switch ($etatTour) {
			case 'CHOIX_PIECE':
				if ($action === 'selection_piece' && isset($_POST['coords'])) {
					[$x, $y] = array_map('intval', explode(',', $_POST['coords']));
					$_SESSION['x_orig'] = $x;
					$_SESSION['y_orig'] = $y;
					$_SESSION['etat_tour'] = 'CHOIX_DESTINATION';
				}
				break;

			case 'CHOIX_DESTINATION':
				if ($action === 'choix_destination' && isset($_POST['coords'])) {
					[$xDest, $yDest] = array_map('intval', explode(',', $_POST['coords']));
					$pieceCliquee = $partie->getPlateau()->getPiece($yDest, $xDest);

					if ($pieceCliquee && $pieceCliquee->getCouleur() === $partie->getJoueurActif()->getCouleur()) {
						$_SESSION['x_orig'] = $xDest;
						$_SESSION['y_orig'] = $yDest;
						$_SESSION['etat_tour'] = 'CHOIX_DESTINATION';
					} else {
						$_SESSION['x_dest'] = $xDest;
						$_SESSION['y_dest'] = $yDest;
						$_SESSION['etat_tour'] = 'CONFIRMATION';
					}
				} elseif ($action === 'selection_piece' && isset($_POST['coords'])) {
					[$x, $y] = array_map('intval', explode(',', $_POST['coords']));
					$_SESSION['x_orig'] = $x;
					$_SESSION['y_orig'] = $y;
					$_SESSION['etat_tour'] = 'CHOIX_DESTINATION';
				} else {
					$_SESSION['etat_tour'] = 'CHOIX_PIECE';
				}
				break;

			case 'CONFIRMATION':
				if ($action === 'confirmer_deplacement' && isset($_POST['confirmer']) && $_POST['confirmer'] === 'oui') {
					$fromR = (int) $_SESSION['y_orig'];
					$fromC = (int) $_SESSION['x_orig'];
					$toR = (int) $_SESSION['y_dest'];
					$toC = (int) $_SESSION['x_dest'];

					if ($actionCapaci->isValideMove($fromR, $fromC, $toR, $toC)) {
						$actionCapaci->movePiece($fromR, $fromC, $toR, $toC);
						$color = $partie->getJoueurActif()->getCouleur();

						if ($actionCapaci->isTypeWin($color) || $actionCapaci->isBlockedWin($color)) {
							$gagnant_id = $joueurActuel->getId();
							$this->pdo->sauvegarderPartie($id_partie, $partie, 'TERMINEE', $gagnant_id);
						} else {
							$partie->tourSuivant();
							$_SESSION['etat_tour'] = 'CHOIX_PIECE';
							$this->pdo->sauvegarderPartie($id_partie, $partie, 'EN_COURS');
						}
					} else {
						$_SESSION['etat_tour'] = 'CHOIX_PIECE';
					}
				} else {
					$_SESSION['etat_tour'] = 'CHOIX_PIECE';
				}
				break;
		}

		header("Location: index.php?id=" . $id_partie);
		exit;
	}

	public function apiStatus(int $id_partie): void
	{
		header('Content-Type: application/json');
		$partieRow = $this->pdo->getPartieById($id_partie);

		if (!$partieRow) {
			echo json_encode(['error' => 'Game not found']);
			exit;
		}

		$etatPartieBDD = $partieRow['etat_partie'];
		$joueur_actif = null;

		if ($etatPartieBDD === 'EN_COURS' || $etatPartieBDD === 'ATTENTE') {
			$partie = PartieCapaci::jsonDeSerialize(json_decode($partieRow['json_data'], true));
			if ($etatPartieBDD === 'EN_COURS') {
				$joueur_actif = $partie->getJoueurActif()->getPseudo();
			}
		}

		echo json_encode([
			'etat_partie' => $etatPartieBDD,
			'joueur_actif' => $joueur_actif
		]);
		exit;
	}

	// ==========================================
	// VUES (Affichage via index.php)
	// ==========================================

	/**
	 * Point de distribution de l'interface graphique selon l'état actuel
	 * de la partie en base de données ou de l'étape du tour en session.
	 */
	public function voirPartie(Joueur $joueurActuel, int $id_partie): void
	{
		$partieRow = $this->pdo->getPartieById($id_partie);

		if (!$partieRow) {
			echo "<p>Partie introuvable. <a href='index.php'>Retour au salon</a></p>";
			return;
		}

		$partie = PartieCapaci::jsonDeSerialize(json_decode($partieRow['json_data'], true));
		$etatPartieBDD = $partieRow['etat_partie'];
		$codeJoin = $partieRow['code_join'];

		if ($etatPartieBDD === 'ATTENTE') {
			echo "<p>En attente d'un adversaire... Code de la partie: <strong>{$codeJoin}</strong> <a href='index.php'>Retour au salon</a></p>";
			echo CapaciUIGenerator::genererPageDebutTour($partie, 1, $joueurActuel->getPseudo());
			return;
		}

		if ($etatPartieBDD === 'TERMINEE') {
			$gagnantPseudo = $partieRow['gagnant_pseudo'] ?? 'Inconnu';
			$gagnant = new Joueur($gagnantPseudo, 0);
			$isWinner = ($joueurActuel->getPseudo() === $gagnantPseudo);
			echo CapaciUIGenerator::genererPageVictoire($partie, $gagnant, $isWinner);
			return;
		}

		$estJoueurActif = ($joueurActuel->getPseudo() === $partie->getJoueurActif()->getPseudo());
		if (!$estJoueurActif) {
			echo "<p>Au tour de l'adversaire de jouer... <a href='index.php'>Retour au salon</a></p>";
			echo CapaciUIGenerator::genererPageDebutTour($partie, 1, $joueurActuel->getPseudo());
			return;
		}

		$etatTour = $_SESSION['etat_tour'] ?? 'CHOIX_PIECE';

		switch ($etatTour) {
			case 'CHOIX_PIECE':
				echo CapaciUIGenerator::genererPageDebutTour($partie);
				break;
			case 'CHOIX_DESTINATION':
				echo CapaciUIGenerator::genererPageFinTour($partie, $_SESSION['x_orig'] ?? 0, $_SESSION['y_orig'] ?? 0, $id_partie);
				break;
			case 'CONFIRMATION':
				echo CapaciUIGenerator::genererPageConfirmation($partie, $_SESSION['x_orig'] ?? 0, $_SESSION['y_orig'] ?? 0, $_SESSION['x_dest'] ?? 0, $_SESSION['y_dest'] ?? 0, $id_partie);
				break;
			default:
				echo CapaciUIGenerator::genererPageDebutTour($partie);
		}
	}
}
