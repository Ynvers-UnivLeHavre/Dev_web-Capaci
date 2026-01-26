<?php
declare(strict_types=1);

/**
 * Run 3 – Gestion des formulaires du jeu Capaci
 *
 * Objectif :
 * - Récupérer les données transmises par les formulaires HTML
 * - Afficher ces informations sans appliquer encore la logique du jeu
 * - Analyser (via commentaires) la gestion future de la persistance
 *   et des traitements à effectuer
 *
 * Aucune logique métier complète n'est implémentée ici.
 */

session_start();

/**
 * ------------------------------------------------------------------
 * Récupération des données transmises par formulaire
 * ------------------------------------------------------------------
 * Ces données correspondent :
 * - soit à la sélection d'une pièce
 * - soit à la sélection d'une case de destination
 */

$action = $_POST['action'] ?? null;
$x = isset($_POST['x']) ? (int) $_POST['x'] : null;
$y = isset($_POST['y']) ? (int) $_POST['y'] : null;

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Capaci – Run 3</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 2rem;
        }
        .info {
            padding: 1rem;
            border: 1px solid #ccc;
            background-color: #f4f4f4;
            margin-top: 1rem;
        }
        button {
            padding: 0.5rem 1rem;
            margin: 0.2rem;
        }
    </style>
</head>
<body>

<h1>Capaci – Run 3 : Gestion des formulaires</h1>

<p>
    Cette page illustre la récupération et l'affichage des données envoyées
    par les formulaires de sélection de pièce et de case destination.
</p>

<hr>

<h2>Formulaire de sélection d'une pièce</h2>

<form method="post">
    <input type="hidden" name="action" value="selection_piece">
    <button type="submit" name="x" value="0" formaction="" >Pièce (0,0)</button>
    <button type="submit" name="x" value="1" formaction="" >Pièce (1,0)</button>
    <input type="hidden" name="y" value="0">
</form>

<h2>Formulaire de sélection d'une case destination</h2>

<form method="post">
    <input type="hidden" name="action" value="selection_case">
    <button type="submit" name="x" value="2">Case (2,1)</button>
    <button type="submit" name="x" value="3">Case (3,1)</button>
    <input type="hidden" name="y" value="1">
</form>

<hr>

<h2>Données reçues</h2>

<div class="info">
    <?php if ($action === null): ?>
        <p>Aucune action reçue pour le moment.</p>
    <?php else: ?>
        <p><strong>Action :</strong> <?= htmlspecialchars($action) ?></p>
        <p><strong>Coordonnée X :</strong> <?= $x !== null ? $x : 'non définie' ?></p>
        <p><strong>Coordonnée Y :</strong> <?= $y !== null ? $y : 'non définie' ?></p>
    <?php endif; ?>
</div>

<hr>

<h2>Analyse – Gestion future de la persistance et des traitements</h2>

<p>
    <!--
    ANALYSE (commentaires obligatoires demandés dans le Run 3)
    
    À terme, les données transmises par les formulaires devront être traitées
    comme suit :

    1. Persistance des données :
       - Une instance de la classe PartieCapaci sera stockée dans $_SESSION.
       - Cette instance contiendra :
           • le plateau
           • les pièces
           • les joueurs
           • le joueur actif
           • l'état de la partie (début, en cours, terminée)

    2. Traitement de la sélection d'une pièce :
       - Vérifier que la pièce appartient bien au joueur actif
       - Vérifier que la pièce est jouable
       - Mémoriser la position de la pièce sélectionnée dans la session

    3. Traitement de la sélection d'une case destination :
       - Vérifier que la case est valide pour le déplacement
       - Appliquer les règles du jeu Capaci
       - Mettre à jour le plateau et les pièces
       - Tester les conditions de victoire
       - Changer le joueur actif si la partie continue

    4. Interface utilisateur :
       - Activer / désactiver dynamiquement les boutons
       - Afficher des messages d'erreur ou de confirmation
       - Afficher l'écran de victoire si la partie est terminée

    À ce stade (Run 3), aucune de ces opérations n'est encore implémentée.
    -->
</p>

</body>
</html>

