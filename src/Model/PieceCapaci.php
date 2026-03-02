<?php

namespace App\Model;

use JsonSerializable;

/**
 * Classe PieceCapaci
 *
 * Représente une pièce du jeu Capaci.
 * Cette classe est immuable et utilise un constructeur privé pour garantir l'intégrité des données.
 * L'instanciation se fait via des méthodes de fabrication statiques (Factory methods).
 */
class PieceCapaci implements JsonSerializable
{
	/**
	 * Identifiant pour le type de pièce "Pierre".
	 */
	public const PIERRE = 0;

	/**
	 * Identifiant pour le type de pièce "Feuille".
	 */
	public const FEUILLE = 1;

	/**
	 * Identifiant pour le type de pièce "Ciseaux".
	 */
	public const CISEAUX = 2;

	/*
	 * Les constantes de couleurs sont définies dans la classe Joueur.
	 */

	/**
	 * Le type de la pièce (PIERRE, FEUILLE ou CISEAUX).
	 */
	private int $type;

	/**
	 * La couleur de la pièce (WHITE ou BLACK).
	 */
	private int $couleur;

	/**
	 * Constructeur privé.
	 * Utiliser les méthodes statiques init* pour créer une instance.
	 *
	 * @param int $type Le type de la pièce.
	 * @param int $couleur La couleur de la pièce.
	 */
	private function __construct(int $type, int $couleur)
	{
		$this->type = $type;
		$this->couleur = $couleur;
	}

	/**
	 * Retourne le type de la pièce.
	 *
	 * @return int La constante correspondant au type de la pièce.
	 */
	public function getType(): int
	{
		return $this->type;
	}

	/**
	 * Retourne la couleur de la pièce.
	 *
	 * @return int La constante correspondant à la couleur de la pièce.
	 */
	public function getCouleur(): int
	{
		return $this->couleur;
	}

	/**
	 * Sérialise la pièce en tableau associatif pour conversion JSON.
	 *
	 * @return array Tableau contenant 'type' et 'couleur'.
	 */
	public function jsonSerialize(): array
	{
		return [
			'type' => $this->type,
			'couleur' => $this->couleur
		];
	}

	/**
	 * Désérialise un tableau de données pour créer une instance de PieceCapaci.
	 *
	 * @param array $data Tableau associatif contenant les clés 'type' et 'couleur'.
	 * @return PieceCapaci Une nouvelle instance de PieceCapaci.
	 */
	public static function jsonDeSerialize(array $data): PieceCapaci
	{
		return new self($data['type'], $data['couleur']);
	}

	// --- Méthodes de Fabrication (Factory Methods) ---

	/**
	 * Crée une pièce 'Pierre' de couleur Blanche.
	 * @return self
	 */
	public static function initWhitePierre(): self
	{
		return new self(self::PIERRE, Joueur::WHITE);
	}

	/**
	 * Crée une pièce 'Feuille' de couleur Blanche.
	 * @return self
	 */
	public static function initWhiteFeuille(): self
	{
		return new self(self::FEUILLE, Joueur::WHITE);
	}

	/**
	 * Crée une pièce 'Ciseaux' de couleur Blanche.
	 * @return self
	 */
	public static function initWhiteCiseaux(): self
	{
		return new self(self::CISEAUX, Joueur::WHITE);
	}

	/**
	 * Crée une pièce 'Pierre' de couleur Noire.
	 * @return self
	 */
	public static function initBlackPierre(): self
	{
		return new self(self::PIERRE, Joueur::BLACK);
	}

	/**
	 * Crée une pièce 'Feuille' de couleur Noire.
	 * @return self
	 */
	public static function initBlackFeuille(): self
	{
		return new self(self::FEUILLE, Joueur::BLACK);
	}

	/**
	 * Crée une pièce 'Ciseaux' de couleur Noire.
	 * @return self
	 */
	public static function initBlackCiseaux(): self
	{
		return new self(self::CISEAUX, Joueur::BLACK);
	}
}
