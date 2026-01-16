# Capaci

## Description

**Capaci** est un jeu de stratégie abstrait pour deux joueurs, créé par **Christian Roullier**.  
Il se joue sur un plateau de **6×6** et combine la réflexion positionnelle des échecs avec la logique circulaire du **Pierre–Feuille–Ciseaux**.

---

## Matériel

Chaque joueur (Blanc et Noir) dispose de **12 pièces** :

- 4 Pierres
- 4 Feuilles
- 4 Ciseaux

---

## But du jeu

Un joueur gagne la partie de l’une des deux façons suivantes :

1. **Atteindre la ligne adverse**  
   Amener l’une de ses pièces sur une case de la dernière ligne du camp adverse.

2. **Élimination**  
   Capturer toutes les pièces d’un même type chez l’adversaire  
   (exemple : ses 4 Ciseaux).

---

## Mise en place

- Le jeu se déroule sur une grille de **6×6 cases**.
- Chaque joueur place ses **12 pièces** sur ses **deux premières lignes** (2 rangées de 6).
- L’ordre de placement est libre, tant que toutes les cases de départ sont occupées.

---

## Déplacement des pièces

Les joueurs jouent à tour de rôle. À son tour, un joueur déplace une seule pièce.

### Règles de déplacement

- **Distance** : 1 case
- **Directions autorisées** :
  - horizontale
  - verticale
  - diagonale  
  (8 directions possibles)
- **Interdiction du recul** :
  - Une pièce ne peut jamais revenir vers sa ligne de départ.
  - Elle peut avancer ou rester sur la même ligne latérale.
- **Obstacles** :
  - Impossible de sauter par-dessus une pièce
  - Impossible d’occuper une case contenant une pièce alliée

---

## Captures – Système « Chi-Fou-Mi »

Une capture se fait en se déplaçant sur une case occupée par une pièce adverse, selon la hiérarchie suivante :

- Pierre capture Ciseaux
- Ciseaux capturent Feuille
- Feuille capture Pierre

### Cas particulier

- Deux pièces de même type se bloquent mutuellement  
  (exemple : Pierre contre Pierre → aucune capture possible).

---

## Conditions de victoire (implémentation)

- **Grille** : 6×6, coordonnées de `(0,0)` à `(5,5)`
- **Mouvement** :
  - Distance = 1
  - Variation de ligne ≥ 0 (par rapport au camp du joueur)
- **Victoire par avancée** :
  - Joueur Blanc : `Y = 5` (si départ à `Y = 0`)
  - Joueur Noir : `Y = 0`
- **Victoire par élimination** :
  - Nombre de pièces restantes d’un type chez l’adversaire = `0`

---

## Auteur

- ADOHO Nathan
- SENE Mamadou
- DJITUE Brinda
- BANGOURA Djibril
