# Capaci

## 🃏 Description

**Capaci** est un jeu de stratégie abstrait pour deux joueurs, créé par **Christian Roullier**.  
Il se joue sur un plateau de **6×6** et combine la réflexion positionnelle des échecs avec la logique circulaire du **Pierre–Feuille–Ciseaux**.

---

## 🎲 Matériel
Chaque joueur (Blanc et Noir) dispose de **12 pièces** :

- 4 Pierres
- 4 Feuilles
- 4 Ciseaux

---

## 🎯 But du jeu
Le but du jeu Capaci est de remporter la partie en éliminant une famille complète de pièces adverses (Pierre, Feuille ou Ciseaux) ou en mettant l’adversaire dans une situation où il ne peut plus effectuer aucun coup valide.

---

## 📊 Mise en place
- Le jeu se déroule sur une grille de **6×6 cases**.
- Chaque joueur place ses **12 pièces** sur ses **deux premières lignes** (2 rangées de 6).
- **Disposition des pièces (symétrie miroir) :**
  - **Ligne extérieure** (rangée 0 pour Blanc, 5 pour Noir) :  
    Feuille - Ciseaux - Pierre - Pierre - Ciseaux - Feuille
  - **Ligne intérieure** (rangée 1 pour Blanc, 4 pour Noir) :  
    Ciseaux - Pierre - Feuille - Feuille - Pierre - Ciseaux

---

## 📊 Déplacement des pièces
Les joueurs jouent à tour de rôle. À son tour, un joueur déplace une seule pièce.

### Règles de déplacement
Chaque pièce (Pierre, Feuille ou Ciseaux) se déplace comme une reine aux échecs :

- en avant,
- en arrière,
- sur les côtés,
- en diagonale.
- Les pièces peuvent enjamber librement des pièces alliées ou des pièces ennemies.
- La distance maximale de déplacement est égale au **nombre de pièces (amies ou ennemies) adjacentes** (haut, bas, gauche, droite) à la pièce à déplacer.
  - *Exemple* : Si une pièce est entourée de 2 pièces, elle peut se déplacer de 1 ou 2 cases. Si elle n'a aucune pièce voisine, elle est immobilisée.

---

## 📊 Captures – Système « Chi-Fou-Mi »
Les prises suivent une logique:
- une **Feuille** peut capturer une **Pierre** adverse,
- un **Ciseaux** peut capturer une **Feuille** adverse,
- une **Pierre** peut capturer un **Ciseaux** adverse.

Pour capturer une pièce adverse :
- la pièce attaquante doit arriver exactement sur la case occupée par la pièce cible ;
- La pièce capturée est retirée définitivement du jeu.

### Cas particulier
- Deux pièces de même type se bloquent mutuellement  
  (exemple : Pierre contre Pierre -> aucune capture possible).

---

## Conditions de victoire
Un joueur gagne la partie lorsque :
- L’adversaire n’a plus aucune pièce d’au moins une des trois familles
(Pierre **ou** Feuille **ou** Ciseaux),
**ou**
- L’adversaire ne peut plus effectuer de déplacement valide.
---

# Capaci – Modélisation

## Présentation

Cette partie du projet concerne la **modélisation du jeu Capaci**.  
Elle définit les classes métiers nécessaires pour représenter les éléments du jeu ainsi que la logique associée, conformément aux règles du jeu.

La modélisation vise à garantir que seules des **instances valides** puissent être créées et manipulées.

---

## Diagramme UML global

```mermaid
classDiagram
	class PieceCapaci { 
	    + int PIERRE
		+ int FEUILLE
		+ int CISEAUX
		- int type
		- int couleur
		- __construct(int type, int couleur)
        + getType() int
        + getCouleur() int
		+ static initWhitePierre() PieceCapaci$
        + static initWhiteFeuille() PieceCapaci$
        + static initWhiteCiseaux() PieceCapaci$
        + static initBlackPierre() PieceCapaci$
        + static initBlackFeuille() PieceCapaci$
        + static initBlackCiseaux() PieceCapaci$
        + jsonSerialize() array
        + static jsonDeSerialize(array data) PieceCapaci
	}

	class Joueur {
        + int WHITE$
        + int BLACK$
	    - int couleur
		+ __construct(string pseudo, int couleur)
		+ getCouleur() int
        + getPseudo() string
        + jsonSerialize() array
        + static jsonDeSerialize(array data) Joueur
	}

	class PlateauCapaci {
		+ int NBROWS
		+ int NBCOLS
		- Joueur[2] joueurs
        - array grille
        + __construct(array joueurs)
		- initGrille() void
		+ getPiecesByColor(int color) array
        + getPiece(int row, int col) PieceCapaci|null
        + setPiece(int row, int col, PieceCapaci|null piece) void
        + jsonSerialize() array
        + static jsonDeSerialize(array data) PlateauCapaci
	}

    class ActionCapaci {
        - PlateauCapaci plateau
        + __construct(PlateauCapaci plateau)
        +isValideMove(int fromR, int fromC, int toR, int toC) bool
        +movePiece(int fromR, int fromC, int toR, int toC) void
        +isBlockedWin(int color) bool
        +isTypeWin(int color) bool
        -getCountNeighbors(int r, int c) int
        -isCaptureValide(PieceCapaci attacker, PieceCapaci target) bool 
        }

	PlateauCapaci "1" -- "2" Joueur : contient
    PlateauCapaci "1" --* "0..24" PieceCapaci : possède
    ActionCapaci "1" --> "1" PlateauCapaci : arbitre
```

## Classe `PieceCapaci`

La classe `PieceCapaci` représente **l’unité fondamentale du jeu Capaci**, c’est-à-dire un **pion individuel**.

Elle est conçue comme un **objet immuable** : une fois créée, une pièce ne peut plus être modifiée.  
L’intégrité des objets est garantie par un **processus d’instanciation strictement contrôlé**, empêchant toute création invalide.

---

### Attributs

La classe stocke :
- le **type de la pièce** : Pierre, Feuille ou Ciseaux ;
- la **couleur du joueur** : Noir ou Blanc.

Ces informations sont représentées sous forme d’entiers, définis par des **constantes internes à la classe**, afin d’assurer une cohérence globale dans l’ensemble du projet.

---

### Encapsulation stricte

Le constructeur `__construct()` est déclaré **privé**.  
Cette approche empêche toute création directe de pièces depuis l’extérieur de la classe.

Ainsi, il est impossible d’instancier une pièce avec :
- un type inexistant ;
- une couleur invalide.

Ce choix de conception garantit que **toutes les instances de `PieceCapaci` sont valides**.

---

### Méthodes de fabrication statiques

La création des pièces se fait exclusivement via des **méthodes statiques publiques**, telles que :
- `initWhitePierre()`
- `initWhiteFeuille()`
- `initWhiteCiseaux()`
- `initBlackPierre()`
- `initBlackFeuille()`
- `initBlackCiseaux()`

Ces méthodes :
- encapsulent la logique de création ;
- retournent des objets préconfigurés et cohérents avec les règles du jeu ;
- constituent les **seuls points d’entrée publics** pour obtenir une instance de `PieceCapaci`.

---

### Sérialisation et DéSérialisation JSON

La classe implémente l’interface `JsonSerializable` à l’aide des méthodes `jsonSerialize()` et `jsonDeSerialize()`.

Ces fonctionnalités permettent :
- de convertir facilement une pièce en format JSON ou de la reconvertir du JSON au format piece;
- de préparer la **sauvegarde de l’état du jeu** dans une base de données lors des étapes suivantes du projet.

---
## Classe `Joueur`

La classe `Joueur` représente un **participant** à la partie. 
Elle est simple et immuable en ce qui concerne ses propriétés identitaires.

### Responsabilités
Elle stocke principalement :
- Le **pseudo** du joueur.
- La **couleur** de ses pièces (Blanc ou Noir).

### Sérialisation JSON
Comme les autres classes métiers, elle implémente `JsonSerializable` via `jsonSerialize()` et `jsonDeSerialize()` pour faciliter la sauvegarde et la transmission des données du joueur.

---

# Classe `PlateauCapaci`

## Description
La classe **`PlateauCapaci`** modélise l’espace de jeu physique et l’état actuel de la grille du jeu **Capaci**.  
Elle représente le plateau sur lequel les pièces sont placées et déplacées.

---

## Caractéristiques

### Dimensions du plateau
- **Nombre de lignes :** 6 (constante `NBROWS`)
- **Nombre de colonnes :** 6 (constante `NBCOLS`)
- Ces dimensions sont fixes et respectent les règles du jeu Capaci.

### Structure de stockage
- Attribut interne : `joueurs` (privé)
- Type : tableau d’objets **`Joueur`**
- Attribut interne : `grille` (privé)
- Structure : tableau 2D (6x6) contenant des objets `PieceCapaci` ou `null`.

### Initialisation
Le plateau est responsable de l'initialisation de la grille via la méthode privée `initGrille()`. C'est cette méthode qui instancie et place les pièces (Pierre, Feuille, Ciseaux) aux positions de départ selon les nouveaux motifs "Cheops".

### Accès et manipulation des cases
- Méthodes principales :  
  - `getPiece(rowNum, colNum)` : récupère la pièce à la position spécifiée.  
  - `setPiece(rowNum, colNum, piece)` : place ou retire une pièce à la position spécifiée.  
- Ces méthodes effectuent **des vérifications des limites du plateau** pour éviter les accès hors tableau.


### Sérialisation JSON
- Méthode `jsonSerialize()` : convertit l’état complet du plateau en **JSON** pour la sauvegarde et le chargement d’une partie.

---
#  Classe `ActionCapaci`

Cette classe est le **”moteur métier”** du jeu Capaci. Elle encapsule toutes les règles du jeu et la logique de progression de la partie.  
Contrairement aux autres classes, elle ne stocke pas directement l'état du jeu, mais opère sur une instance de **PlateauCapaci** qui lui est passée.

--- 
## Dépendance au Plateau
Le constructeur de `ActionCapaci` prend en paramètre une instance de **PlateauCapaci**.  
C’est sur ce plateau que toutes les opérations de validation et de mouvement seront effectuées.

---

## Validation des mouvements (`isValideMove`)
C’est la méthode centrale pour la phase de jeu. Elle est chargée de vérifier toutes les contraintes d’un coup proposé :  
- Si le déplacement respecte la direction (Reine : horizontal, vertical, diagonal).
- Si la distance ne dépasse pas le **nombre de voisins** de la pièce.  
- Si la case d’arrivée est vide, ou si elle est occupée par une **pièce adverse capturable** selon les règles du Chi-Fou-Mi.  

La méthode interne **`isCaptureValide()`** est utilisée pour la logique **Pierre-Feuille-Ciseaux**.

---

## Exécution des mouvements (`movePiece`)
Si un mouvement est validé, cette méthode met à jour l'état du **PlateauCapaci** en :  
- déplaçant la pièce de la position de départ à la position d'arrivée  
- gérant la capture si nécessaire.

---
## Conditions de Victoire (`isBlockedWin`, `isTypeWin`)
Cette classe contient les méthodes pour vérifier les deux conditions de victoire de Capaci :  
- **`isBlockedWin()`** : Vérifie si l'adversaire est bloqué et ne peut plus effectuer **aucun mouvement valide**.
- **`isTypeWin()`** : Vérifie si un joueur a réussi à capturer toutes les pièces **d’un même type** (toutes les Pierres, toutes les Feuilles, ou tous les Ciseaux) chez son adversaire.
---



## Auteur

- ADOHO Nathan
- SENE Mamadou
- DJITUE Brinda
- BANGOURA Djibril
