<?php

namespace App\Model;

use JsonSerializable;
use InvalidArgumentException;

/**
 * Entité Joueur
 * Définit l'identité d'un participant (Pseudo, Couleur Blanc/Noir)
 * et permet de lier la session utilisateur à la base de données via son ID.
 */
class Joueur implements JsonSerializable
{
	/** @var int Identifiant pour la couleur Blanc */
	public const WHITE = 0;

	/** @var int Identifiant pour la couleur Noir */
	public const BLACK = 1;

	/** @var string Pseudo du joueur */
	private string $pseudo;

	/** @var int Couleur du joueur (self::WHITE ou self::BLACK) */
	private int $couleur;

	/** @var int|null Identifiant en base de données */
	private ?int $id = null;

	/**
	 * Constructeur
	 *
	 * @param string $pseudo Pseudo du joueur
	 * @param int $couleur Couleur du joueur (Joueur::WHITE ou Joueur::BLACK)
	 */
	public function __construct(string $pseudo, int $couleur)
	{
		$this->pseudo = $pseudo;
		$this->couleur = $couleur;
	}

	public function getId(): ?int
	{
		return $this->id;
	}

	public function setId(int $id): self
	{
		$this->id = $id;
		return $this;
	}

	/**
	 * Retourne le pseudo du joueur.
	 *
	 * @return string
	 */
	public function getPseudo(): string
	{
		return $this->pseudo;
	}

	/**
	 * Retourne la couleur du joueur.
	 *
	 * @return int
	 */
	public function getCouleur(): int
	{
		return $this->couleur;
	}

	/**
	 * Sérialise le joueur en tableau pour JSON.
	 *
	 * @return array
	 */
	public function jsonSerialize(): array
	{
		return [
			'pseudo' => $this->pseudo,
			'couleur' => $this->couleur
		];
	}

	/**
	 * Reconstruction d'un joueur à partir d'un tableau JSON.
	 *
	 * @param array $data
	 * @return self
	 */
	public static function jsonDeSerialize(array $data): self
	{
		if (!isset($data['pseudo']) || !isset($data['couleur'])) {
			throw new InvalidArgumentException("Données JSON invalides pour Joueur");
		}
		return new self($data['pseudo'], $data['couleur']);
	}
}
