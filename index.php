<?php
/**
 * Point d'entrée pour l'interface Web du jeu Capaci.
 * Run 3 : Gestion des formulaires
 */

// Activation de l'affichage des erreurs pour le développement
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Chargement automatique des classes
require_once __DIR__ . '/vendor/autoload.php';

// Démarrage de la session pour la persistance des données du jeu
if (session_status() === PHP_SESSION_NONE) {
	session_start();
}

/**
 * Fonction utilitaire pour récupérer ou initialiser la partie en session.
 * 
 * @return PartieCapaci
 */
function getPartie(): PartieCapaci
{
	// Analyse des données persistantes (Run 3) :
	// Ici, nous utilisons $_SESSION pour stocker l'objet PartieCapaci complet.
	// L'objet doit être sérialisable (ce qui est le cas via JsonSerializable ou serialize/unserialize par défaut de PHP).
	// Dans une version plus avancée, on stockerait seulement l'ID de la partie en session 
	// et on récupérerait l'état depuis une base de données.

	if (!isset($_SESSION['partie'])) {
		// Initialisation d'une nouvelle partie si aucune n'existe
		$partie = new PartieCapaci("Joueur Blanc", "Joueur Noir");
		$_SESSION['partie'] = serialize($partie);
		return $partie;
	}

	return unserialize($_SESSION['partie']);
}

/**
 * Fonction pour sauvegarder la partie en session après modification.
 * 
 * @param PartieCapaci $partie
 */
function savePartie(PartieCapaci $partie): void
{
	// Analyse (Run 3) :
	// La sauvegarde consiste à mettre à jour l'objet dans la session.
	// Plus tard, cela impliquera une requête SQL UPDATE vers la BDD.
	$_SESSION['partie'] = serialize($partie);
}

// Récupération de l'instance de la partie
$partie = getPartie();

// ----- DEBUG : Affichage des données transmises -----
echo "<div style='background:#eee; padding:10px; border-bottom:1px solid #ccc;'>";
echo "<strong>DEBUG - Données reçues (\$_POST) :</strong><pre>";
var_dump($_POST);
echo "</pre></div>";
// ----------------------------------------------------

// Gestion des actions du formulaire
$action = $_POST['action'] ?? null;
$htmlOutput = '';

switch ($action) {
	case 'selection_piece':
		// Analyse (Run 3) :
		// Le joueur a cliqué sur une pièce pour la sélectionner.
		// Informations transmises : 'action' et 'coords' (x,y).

		$coords = $_POST['coords'] ?? null;
		if ($coords) {
			list($x, $y) = explode(',', $coords);
			$x = (int) $x;
			$y = (int) $y;

			// Traitement à faire :
			// 1. Vérifier que les coordonnées sont valides.
			// 2. Vérifier que la pièce à ces coordonnées appartient bien au joueur actif.
			// 3. Vérifier que la pièce a des mouvements possibles (optionnel mais mieux pour UX).

			echo "<div class='message debug'>Action: Sélection de pièce en ($x, $y)</div>";

			// Affichage de la page suivante (Choix destination)
			$htmlOutput = CapaciUIGenerator::genererPageFinTour($partie, $x, $y);
		} else {
			// Pas de coordonnées reçues ? On réaffiche le début du tour.
			$htmlOutput = CapaciUIGenerator::genererPageDebutTour($partie);
		}
		break;

	case 'choix_destination':
		// Analyse (Run 3) :
		// Le joueur a cliqué sur une case cible après avoir sélectionné une pièce.
		// Informations transmises : 'action', 'x_orig', 'y_orig', et 'coords' (destination).

		$xOrig = (int) ($_POST['x_orig'] ?? -1);
		$yOrig = (int) ($_POST['y_orig'] ?? -1);
		$coordsDest = $_POST['coords'] ?? null;

		if ($coordsDest) {
			list($xDest, $yDest) = explode(',', $coordsDest);
			$xDest = (int) $xDest;
			$yDest = (int) $yDest;

			// Traitement à faire :
			// 1. Vérifier que la case sélectionnée est bien la pièce source (cas de changement de sélection) 
			//    OU une case vide (destination).
			//    -> Si clic sur la même pièce ou une autre pièce du joueur : changer la sélection (retour étape 1 ou update étape 2).
			//    -> Si clic sur case vide : proposer la validation.

			if ($xOrig == $xDest && $yOrig == $yDest) {
				// Clic sur la même pièce -> Désélection ? Ou rester pareil.
				echo "<div class='message debug'>Action: Clic sur la même pièce ($xDest, $yDest)</div>";
				$htmlOutput = CapaciUIGenerator::genererPageFinTour($partie, $xOrig, $yOrig);
			} else {
				// Clic sur une destination (supposée valide pour l'UI, vérif métier à faire plus tard)
				echo "<div class='message debug'>Action: Choix destination de ($xOrig, $yOrig) vers ($xDest, $yDest)</div>";
				$htmlOutput = CapaciUIGenerator::genererPageConfirmation($partie, $xOrig, $yOrig, $xDest, $yDest);
			}
		} else {
			$htmlOutput = CapaciUIGenerator::genererPageDebutTour($partie);
		}
		break;

	case 'confirmer_deplacement':
		// Analyse (Run 3) :
		// Le joueur a validé ou annulé le déplacement.
		// Informations transmises : 'confirmer' (oui/non), coordonnées orig et dest.

		$confirmer = $_POST['confirmer'] ?? 'non';
		$xOrig = (int) ($_POST['x_orig'] ?? -1);
		$yOrig = (int) ($_POST['y_orig'] ?? -1);
		$xDest = (int) ($_POST['x_dest'] ?? -1);
		$yDest = (int) ($_POST['y_dest'] ?? -1);

		if ($confirmer === 'oui') {
			echo "<div class='message debug'>Action: Confirmation OUI du déplacement ($xOrig, $yOrig) -> ($xDest, $yDest)</div>";

			// Traitement à faire (Logique métier) :
			// $partie->getPlateau()->deplacerPiece($xOrig, $yOrig, $xDest, $yDest);
			// $partie->tourSuivant();
			// savePartie($partie);

			// Note: Pour le Run 3, on affiche juste l'info.
			// Pour simuler la progression, on pourrait appeler tourSuivant() ici si on voulait.
			// Mais restons sur l'affichage simple pour respecter la consigne "se contentera d'afficher".

			// On retourne au début du tour (du joueur suivant idéalement)
			$htmlOutput = CapaciUIGenerator::genererPageDebutTour($partie);

		} else {
			echo "<div class='message debug'>Action: Annulation du déplacement</div>";
			// Annulation -> Retour au début du tour (sélection pièce)
			$htmlOutput = CapaciUIGenerator::genererPageDebutTour($partie);
		}
		break;

	case 'reset':
		// Action utilitaire pour redémarrer
		session_destroy();
		header("Location: " . $_SERVER['PHP_SELF']);
		exit;
		break;

	default:
		// Aucun formulaire soumis -> Affichage initial (Début de tour)
		// Analyse (Run 3) :
		// C'est l'entrée standard dans la page. On affiche l'état actuel de la partie.
		$htmlOutput = CapaciUIGenerator::genererPageDebutTour($partie);
		break;
}

// Affichage du code HTML généré
echo $htmlOutput;

// Petit lien de debug pour reset la session
echo "<div style='margin-top:20px; text-align:center;'><form method='POST' action=''><input type='hidden' name='action' value='reset'><button>Réinitialiser la partie (Debug)</button></form></div>";
