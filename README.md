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
        +int WHITE
        +int BLACK
        +int PIERRE
        +int FEUILLE
        +int CISEAUX
        -int type
        -int couleur
        -__construct(type, couleur)
        +getType()
        +getCouleur()
        +toString()
        +jsonSerialize()
    }

    class ArrayPieceCapaci {
        -PieceCapaci[] piecesCapacis
        +getPieceCapaci(pos)
        +setPieceCapaci(pos, piece)
        +addPieceCapaci(piece)
        +removePieceCapaci(pos)
        +initPiecesNoires()
        +initPiecesBlanches()
        +jsonSerialize()
    }

    class PlateauCapaci {
        +int NBROWS
        +int NBCOLS
        -ArrayPieceCapaci[] cases
        +getPiece(row, col)
        +setPiece(row, col, piece)
        +getRow(row)
        +getCol(col)
        +jsonSerialize()
    }

    class ActionCapaci {
        -PlateauCapaci plateau
        +isValideMove(fromR, fromC, toR, toC)
        +movePiece(fromR, fromC, toR, toC)
        +isRowWin(row)
        +isTypeWin(color)
        -isCaptureValide(attacker, target)
    }

    PlateauCapaci "1" --> "2" ArrayPieceCapaci
    ArrayPieceCapaci "1" --> "0..12" PieceCapaci
    ActionCapaci "1" --> "1" PlateauCapaci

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

### Sérialisation JSON

La classe implémente l’interface `JsonSerializable` à l’aide de la méthode `jsonSerialize()`.

Cette fonctionnalité permet :
- de convertir facilement une pièce en format JSON ;
- de préparer la **sauvegarde de l’état du jeu** dans une base de données lors des étapes suivantes du projet.

---
## Classe `ArrayPieceCapaci`

Cette classe est un conteneur spécialisé, conçu pour manipuler efficacement des collections de pièces.  
Elle sert à représenter des ensembles de pièces, tels que l’inventaire complet d’un joueur ou les pièces situées sur une ligne du plateau.

**Implémentation d’Interfaces :**  
En implémentant ArrayAccess et Countable, cette classe permet d'être manipulée de manière similaire à un tableau PHP natif (accès par indice, comptage des éléments), tout en conservant les avantages de la programmation orientée objet.

**Initialisation des Joueurs :**  
Elle propose des méthodes statiques comme initPiecesNoires() et initPiecesBlanches().  
Ces méthodes sont responsables de la génération automatique des 12 pièces de départ pour chaque joueur (4 Pierres, 4 Feuilles, 4 Ciseaux), assurant ainsi une configuration initiale correcte et conforme aux règles.

**Rôle Fonctionnel :**  
Ce conteneur facilite les opérations telles que l’ajout, le retrait ou la récupération de pièces par leur position.  
Il est également essentiel pour le comptage des pièces restantes par type, une fonctionnalité cruciale pour la vérification de l’une des conditions de victoire du jeu Capaci.

**Sérialisation JSON :**  
Similaire à PieceCapaci, elle inclut jsonSerialize() pour permettre la persistance de l'état des collections de pièces.

---

# Classe PlateauCapaci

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
- Attribut interne : `#cases`  
- Type : tableau d’objets **`ArrayPieceCapaci`**  
- Chaque élément du tableau représente **une ligne** du plateau contenant des **`PieceCapaci`**.  
- Permet une gestion flexible du plateau et des vérifications ligne par ligne.

### Accès et manipulation des cases
- Méthodes principales :  
  - `getPiece(rowNum, colNum)` : récupère la pièce à la position spécifiée.  
  - `setPiece(rowNum, colNum, piece)` : place ou retire une pièce à la position spécifiée.  
- Ces méthodes effectuent **des vérifications des limites du plateau** pour éviter les accès hors tableau.

### Accès par ligne ou colonne
- Méthodes :  
  - `getRow(rowNum)` : retourne toutes les pièces d’une ligne spécifique.  
  - `getCol(colNum)` : retourne toutes les pièces d’une colonne spécifique.  
- Utile pour :  
  - les vérifications des règles  
  - l’affichage du plateau

### Sérialisation JSON
- Méthode `jsonSerialize()` : convertit l’état complet du plateau en **JSON** pour la sauvegarde et le chargement d’une partie.

---
# Description de la Classe ActionCapaci

Cette classe est le **”moteur métier”** du jeu Capaci. Elle encapsule toutes les règles du jeu et la logique de progression de la partie.  
Contrairement aux autres classes, elle ne stocke pas directement l'état du jeu, mais opère sur une instance de **PlateauCapaci** qui lui est passée.

--- 
## Dépendance au Plateau
Le constructeur de `ActionCapaci` prend en paramètre une instance de **PlateauCapaci**.  
C’est sur ce plateau que toutes les opérations de validation et de mouvement seront effectuées.

---

## Validation des mouvements (`isValideMove`)
C’est la méthode centrale pour la phase de jeu. Elle est chargée de vérifier toutes les contraintes d’un coup proposé :  
- Si le déplacement est bien d’une **seule case** (horizontalement, verticalement ou diagonalement).  
- Si la pièce **ne recule pas vers son camp d’origine**.  
- Si la case d’arrivée est vide, ou si elle est occupée par une **pièce adverse capturable** selon les règles du Chi-Fou-Mi.  

La méthode interne **`isCaptureValide()`** est utilisée pour la logique **Pierre-Feuille-Ciseaux**.

---

## Exécution des mouvements (`movePiece`)
Si un mouvement est validé, cette méthode met à jour l'état du **PlateauCapaci** en :  
- déplaçant la pièce de la position de départ à la position d'arrivée  
- gérant la capture si nécessaire.

---
## Conditions de Victoire (`isRowWin`, `isTypeWin`)
Cette classe contient les méthodes pour vérifier les deux conditions de victoire de Capaci :  
- **`isRowWin()`** : Détecte si une pièce a atteint la **ligne de fond adverse**.  
- **`isTypeWin()`** : Vérifie si un joueur a réussi à capturer toutes les pièces **d’un même type** (toutes les Pierres, toutes les Feuilles, ou tous les Ciseaux) chez son adversaire.
---



## Auteur

- ADOHO Nathan
- SENE Mamadou
- DJITUE Brinda
- BANGOURA Djibril
