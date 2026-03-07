<?php
namespace App\Model;

use PDO;
use PDOException;
use Exception;

/**
 * Singleton gérant l'accès à la base de données PostgreSQL
 */
class PDOCapaci
{
	private static ?PDOCapaci $instance = null;
	private PDO $pdo;

	private function __construct()
	{
		// Connexion dynamique via les variables d'environnement
		$host = $_ENV['DB_HOST'] ?? 'localhost';
		$port = $_ENV['DB_PORT'] ?? '5432';
		$dbname = $_ENV['DB_DATABASE'] ?? 'capaci';
		$user = $_ENV['DB_USERNAME'] ?? 'postgres';
		$password = $_ENV['DB_PASSWORD'] ?? 'postgres';

		$dsn = "pgsql:host={$host};port={$port};dbname={$dbname}";

		try {
			$this->pdo = new PDO($dsn, $user, $password, [
				PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
				PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
			]);
		} catch (PDOException $e) {
			// Affichage simple pour le debug
			die("Erreur de connexion a la BDD: " . $e->getMessage() . "\nAssurez-vous que la base PostgreSQL 'capaci' existe.");
		}
	}

	public static function getInstance(): self
	{
		if (self::$instance === null) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Authentifie un joueur ou le crée s'il n'existe pas.
	 * Retourne le Joueur si succès, null si mot de passe incorrect.
	 */
	public function authenticateOrCreateJoueur(string $pseudo, string $password): ?Joueur
	{
		$stmt = $this->pdo->prepare("SELECT id_joueur, password_hash FROM JoueurCapaci WHERE pseudo = :pseudo");
		$stmt->execute(['pseudo' => $pseudo]);
		$row = $stmt->fetch();

		$joueur = new Joueur($pseudo, Joueur::WHITE);

		if ($row) {
			// Le joueur existe, on vérifie le mot de passe
			if (password_verify($password, $row['password_hash'])) {
				$joueur->setId((int) $row['id_joueur']);
			} else {
				return null; // Mot de passe incorrect
			}
		} else {
			// Le joueur n'existe pas, on le crée avec son mot de passe hashé
			$hash = password_hash($password, PASSWORD_DEFAULT);
			$stmtInsert = $this->pdo->prepare("INSERT INTO JoueurCapaci (pseudo, password_hash) VALUES (:pseudo, :hash) RETURNING id_joueur");
			$stmtInsert->execute(['pseudo' => $pseudo, 'hash' => $hash]);
			$newId = $stmtInsert->fetchColumn();
			$joueur->setId((int) $newId);
		}

		return $joueur;
	}

	/**
	 * Crée une nouvelle partie en attente.
	 * Le créateur est toujours Blanc.
	 */
	public function creerPartieEnAttente(Joueur $createur): array
	{
		$partie = new PartieCapaci($createur->getPseudo(), "En attente"); // Noms temporaires
		$json = json_encode($partie);

		// Générer un code aléatoire de 6 caractères alphanumériques
		$code = substr(str_shuffle(str_repeat($x = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ', ceil(6 / strlen($x)))), 1, 6);

		$stmt = $this->pdo->prepare("
            INSERT INTO PartieCapaci (createur_id, etat_partie, json_data, code_join) 
            VALUES (:createur, 'ATTENTE', :json, :code) 
            RETURNING id_partie
        ");
		$stmt->execute([
			'createur' => $createur->getId(),
			'json' => $json,
			'code' => $code
		]);

		$id = (int) $stmt->fetchColumn();
		return ['id' => $id, 'code' => $code];
	}

	/**
	 * Un second joueur rejoint une partie en attente.
	 */
	public function rejoindrePartie(int $id_partie, Joueur $adversaire): void
	{
		// 1. Récupérer la partie
		$stmt = $this->pdo->prepare("SELECT json_data FROM PartieCapaci WHERE id_partie = :id AND etat_partie = 'ATTENTE'");
		$stmt->execute(['id' => $id_partie]);
		$row = $stmt->fetch();

		if (!$row)
			return;

		// 2. Mettre à jour l'objet JSON
		$partie = PartieCapaci::jsonDeSerialize(json_decode($row['json_data'], true));
		// L'adversaire prend la couleur Noire
		$joueurNoir = new Joueur($adversaire->getPseudo(), Joueur::BLACK);
		$joueurNoir->setId($adversaire->getId());

		// Remplacer le joueur noir (qui était "En attente") par le vrai joueur
		$partie->setJoueur2($joueurNoir);

		$json = json_encode($partie);

		// 3. Sauvegarder en BDD
		$update = $this->pdo->prepare("
            UPDATE PartieCapaci 
            SET adversaire_id = :adv, etat_partie = 'EN_COURS', json_data = :json 
            WHERE id_partie = :id
        ");
		$update->execute([
			'adv' => $adversaire->getId(),
			'json' => $json,
			'id' => $id_partie
		]);
	}

	/**
	 * Sauvegarde l'état d'un affrontement
	 */
	public function sauvegarderPartie(int $id_partie, PartieCapaci $partie, string $etat = 'EN_COURS', ?int $gagnant_id = null): void
	{
		$json = json_encode($partie);
		$update = $this->pdo->prepare("
            UPDATE PartieCapaci 
            SET etat_partie = :etat, json_data = :json, gagnant_id = :gagnant 
            WHERE id_partie = :id
        ");
		$update->execute([
			'etat' => $etat,
			'json' => $json,
			'gagnant' => $gagnant_id,
			'id' => $id_partie
		]);
	}

	public function getPartiesEnAttente(): array
	{
		$stmt = $this->pdo->query("
            SELECT p.id_partie, j.pseudo as createur 
            FROM PartieCapaci p 
            JOIN JoueurCapaci j ON p.createur_id = j.id_joueur 
            WHERE p.etat_partie = 'ATTENTE'
        ");
		return $stmt->fetchAll();
	}

	public function getPartiesEnCours(Joueur $joueur): array
	{
		$stmt = $this->pdo->prepare("
            SELECT p.id_partie, j1.pseudo as createur, j2.pseudo as adversaire 
            FROM PartieCapaci p 
            JOIN JoueurCapaci j1 ON p.createur_id = j1.id_joueur 
            LEFT JOIN JoueurCapaci j2 ON p.adversaire_id = j2.id_joueur 
            WHERE p.etat_partie = 'EN_COURS' 
            AND (p.createur_id = :id OR p.adversaire_id = :id)
        ");
		$stmt->execute(['id' => $joueur->getId()]);
		return $stmt->fetchAll();
	}

	public function getPartiesTerminees(Joueur $joueur): array
	{
		$stmt = $this->pdo->prepare("
            SELECT p.id_partie, j1.pseudo as createur, j2.pseudo as adversaire, j_gagnant.pseudo as gagnant
            FROM PartieCapaci p 
            JOIN JoueurCapaci j1 ON p.createur_id = j1.id_joueur 
            LEFT JOIN JoueurCapaci j2 ON p.adversaire_id = j2.id_joueur 
            LEFT JOIN JoueurCapaci j_gagnant ON p.gagnant_id = j_gagnant.id_joueur
            WHERE p.etat_partie = 'TERMINEE' 
            AND (p.createur_id = :id OR p.adversaire_id = :id)
        ");
		$stmt->execute(['id' => $joueur->getId()]);
		return $stmt->fetchAll();
	}

	public function getPartieById(int $id_partie): ?array
	{
		$stmt = $this->pdo->prepare("
			SELECT p.*, j.pseudo as gagnant_pseudo
			FROM PartieCapaci p 
			LEFT JOIN JoueurCapaci j ON p.gagnant_id = j.id_joueur
			WHERE p.id_partie = :id
		");
		$stmt->execute(['id' => $id_partie]);
		$row = $stmt->fetch();
		return $row ?: null;
	}

	public function getPartieByCode(string $code): ?array
	{
		$stmt = $this->pdo->prepare("
			SELECT p.id_partie, p.etat_partie 
			FROM PartieCapaci p 
			WHERE p.code_join = :code
		");
		$stmt->execute(['code' => $code]);
		$row = $stmt->fetch();
		return $row ?: null;
	}
}
