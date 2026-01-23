<?php
require_once "../src/PieceCapaci.php";
require_once "../src/Joueur.php";

echo "=== Test complet de la classe Joueur ===\n\n";

$errors = 0;

function assert_test($condition, $message) {
    global $errors;
    if (!$condition) {
        echo "[❌] $message\n";
        $errors++;
    } else {
        echo "[✔] $message\n";
    }
}

// -------------------------
// 1. Test basique ajout / suppression / count
// -------------------------
echo "--- Test basique ajout / suppression / count ---\n";

$joueur = Joueur::initPiecesBlanches();
assert_test(count($joueur) === 12, "Le joueur doit avoir 12 pièces après init");

$piece = $joueur[0];
assert_test($piece instanceof PieceCapaci, "La pièce doit être une instance de PieceCapaci");

$joueur->removePieceCapaci(0);
assert_test(count($joueur) === 11, "Le joueur doit avoir 11 pièces après suppression");

$joueur->setPieceCapaci(1, null);
assert_test(count($joueur) === 10, "Le joueur doit avoir 10 pièces après setPieceCapaci(null)");

echo "\n";

// -------------------------
// 2. Test ArrayAccess
// -------------------------
echo "--- Test ArrayAccess ---\n";

$joueur2 = new Joueur(PieceCapaci::BLACK);
$piece2 = PieceCapaci::initBlackPierre();
$joueur2[] = $piece2;

assert_test(isset($joueur2[0]), "La pièce doit exister à l'indice 0");
assert_test($joueur2[0] === $piece2, "La pièce récupérée doit être identique à celle ajoutée");

unset($joueur2[0]);
assert_test(!isset($joueur2[0]), "La pièce doit être supprimée via unset");

echo "\n";

// -------------------------
// 3. Test limite 12 pièces
// -------------------------
echo "--- Test limite 12 pièces ---\n";

$joueur3 = new Joueur(PieceCapaci::WHITE);
try {
    for ($i = 0; $i < 13; $i++) {
        $joueur3->addPieceCapaci(PieceCapaci::initWhitePierre());
    }
    assert_test(false, "Une exception doit être levée quand on dépasse 12 pièces");
} catch (InvalidArgumentException $e) {
    assert_test(true, "Limite 12 pièces respectée");
}

echo "\n";

// -------------------------
// 4. Test initPiecesNoires / initPiecesBlanches
// -------------------------
echo "--- Test initPiecesNoires / initPiecesBlanches ---\n";

$noir = Joueur::initPiecesNoires();
$blanc = Joueur::initPiecesBlanches();

assert_test(count($noir) === 12, "Joueur noir doit avoir 12 pièces");
assert_test(count($blanc) === 12, "Joueur blanc doit avoir 12 pièces");

foreach ($noir as $piece) {
    assert_test($piece->getCouleur() === PieceCapaci::BLACK, "Toutes les pièces doivent être noires");
}

foreach ($blanc as $piece) {
    assert_test($piece->getCouleur() === PieceCapaci::WHITE, "Toutes les pièces doivent être blanches");
}

echo "\n";

// -------------------------
// 5. Test JSON sérialisation / désérialisation
// -------------------------
echo "--- Test JSON ---\n";

$joueurJson = Joueur::initPiecesNoires();
$json = json_encode($joueurJson);
assert_test(is_string($json), "JSON doit être une chaîne de caractères");

$data = json_decode($json, true);
$joueurDeserialized = Joueur::jsonDeSerialize($data);
assert_test(count($joueurDeserialized) === 12, "Le joueur désérialisé doit avoir 12 pièces");
assert_test($joueurDeserialized[0] instanceof PieceCapaci, "Les pièces désérialisées doivent être des instances de PieceCapaci");

echo "\n";

// -------------------------
// Résultat final
// -------------------------
if ($errors === 0) {
    echo "=== Tous les tests ont réussi ✅ ===\n";
} else {
    echo "=== Tests terminés avec $errors erreur(s) ❌ ===\n";
}

