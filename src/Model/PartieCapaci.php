<?php

namespace App\Model;

use JsonSerializable;
use InvalidArgumentException;

/**
 * Conteneur Global d'une Partie.
 * Agroupe le Plateau, les Joueurs inscrits et gère l'état d'avancement (DEBUT, EN_COURS, TERMINEE).
 * Cet objet est le pivot central stocké en DB (en JSON).
 */
class PartieCapaci implements JsonSerializable
{
	/** @var string État de la partie : Début */
	public const DEBUT = 'DEBUT';

	/** @var string État de la partie : En cours */
	public const EN_COURS = 'EN_COURS';

	/** @var string État de la partie : Terminée */
	public const TERMINEE = 'TERMINEE';

	/** @var PlateauCapaci Le plateau de jeu */
	private PlateauCapaci $plateau;

	/** @var Joueur Le joueur 1 (Blanc) */
	private Joueur $joueur1;

	/** @var Joueur Le joueur 2 (Noir) */
	private Joueur $joueur2;

	/** @var Joueur Le joueur dont c'est le tour */
	private Joueur $joueurActif;

	/** @var string État actuel de la partie (DEBUT, EN_COURS, TERMINEE) */
	private string $etatPartie;

	/**
	 * Constructeur
	 *
	 * @param string $nom1 Nom du joueur 1 (Blanc)
	 * @param string $nom2 Nom du joueur 2 (Noir)
	 */
	public function __construct(string $nom1, string $nom2)
	{
		$this->joueur1 = new Joueur($nom1, Joueur::WHITE);
		$this->joueur2 = new Joueur($nom2, Joueur::BLACK);

		// Le joueur Blanc commence toujours (ou arbitraire, mais souvent Blanc)
		$this->joueurActif = $this->joueur1;

		$this->plateau = new PlateauCapaci([$this->joueur1, $this->joueur2]);
		$this->etatPartie = self::DEBUT;
	}

	/**
	 * Retourne le plateau de jeu.
	 *
	 * @return PlateauCapaci
	 */
	public function getPlateau(): PlateauCapaci
	{
		return $this->plateau;
	}

	/**
	 * Retourne le joueur actif.
	 *
	 * @return Joueur
	 */
	public function getJoueurActif(): Joueur
	{
		return $this->joueurActif;
	}

	/**
	 * Retourne le joueur 1.
	 *
	 * @return Joueur
	 */
	public function getJoueur1(): Joueur
	{
		return $this->joueur1;
	}

	/**
	 * Retourne le joueur 2.
	 *
	 * @return Joueur
	 */
	public function getJoueur2(): Joueur
	{
		return $this->joueur2;
	}

	/**
	 * Remplace le joueur 2 (utile lorsqu'un adversaire rejoint une partie en attente).
	 */
	public function setJoueur2(Joueur $joueur2): void
	{
		$this->joueur2 = $joueur2;
	}

	/**
	 * Retourne l'état de la partie.
	 *
	 * @return string
	 */
	public function getEtatPartie(): string
	{
		return $this->etatPartie;
	}

	/**
	 * Modifie l'état de la partie.
	 *
	 * @param string $etat Nouvel état
	 */
	public function setEtatPartie(string $etat): void
	{
		if (!in_array($etat, [self::DEBUT, self::EN_COURS, self::TERMINEE])) {
			throw new InvalidArgumentException("État invalide");
		}
		$this->etatPartie = $etat;
	}

	/**
	 * Passe au tour suivant.
	 * Change le joueur actif.
	 */
	public function tourSuivant(): void
	{
		if ($this->etatPartie === self::DEBUT) {
			$this->etatPartie = self::EN_COURS;
		}

		$this->joueurActif = ($this->joueurActif === $this->joueur1) ? $this->joueur2 : $this->joueur1;
	}

	/**
	 * Vérifie si la partie est terminée.
	 * (Logique simplifiée pour l'instant, pourrait déléguer à des règles plus complexes)
	 *
	 * @return bool
	 */
	public function estTerminee(): bool
	{
		return $this->etatPartie === self::TERMINEE;
	}

	/**
	 * Sérialise la partie en JSON.
	 *
	 * @return array
	 */
	public function jsonSerialize(): array
	{
		return [
			'joueur1' => $this->joueur1,
			'joueur2' => $this->joueur2,
			'joueurActif' => ($this->joueurActif === $this->joueur1) ? '1' : '2',
			'etatPartie' => $this->etatPartie,
			'plateau' => $this->plateau
		];
	}

	/**
	 * Désérialise un JSON en instance de PartieCapaci.
	 *
	 * @param array $data
	 * @return PartieCapaci
	 */
	public static function jsonDeSerialize(array $data): self
	{
		// On reconstruit d'abord les joueurs pour les passer au constructeur du plateau si besoin
		// Mais ici le constructeur de PartieCapaci recrée tout.
		// Pour la désérialisation, on doit probablement contruire l'objet vide ou partiellement
		// puis injecter les valeurs.
		// Comme le constructeur demande des noms, on peut les extraire des objets Joueur sérialisés.

		$j1Data = $data['joueur1'];
		$j2Data = $data['joueur2'];

		$j1 = Joueur::jsonDeSerialize($j1Data);
		$j2 = Joueur::jsonDeSerialize($j2Data);

		$partie = new PartieCapaci($j1->getPseudo(), $j2->getPseudo());

		// On force les objets joueurs recréés (au cas où les couleurs changent, même si peu probable)
		// Mais surtout on doit restaurer l'état exact

		$partie->plateau = PlateauCapaci::jsonDeSerialize($data['plateau']);
		$partie->etatPartie = $data['etatPartie'];

		// Restauration correcte du joueur actif par référence
		if ($data['joueurActif'] === '1') {
			$partie->joueurActif = $partie->joueur1;
		} else {
			$partie->joueurActif = $partie->joueur2;
		}

		return $partie;
	}
}
