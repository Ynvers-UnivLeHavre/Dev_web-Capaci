<?php require __DIR__ . '/header.php'; ?>

<div class="game-container" style="max-width: 800px; text-align: left;">
    <h1 style="color: var(--color-blue); text-align: center; margin-bottom: 30px;">Bienvenue sur Capaci ! ♟️✂️📄</h1>
    
    <div class="card flex-column" style="margin-bottom: 0;">
        <h3 style="color: var(--color-blue); margin-bottom: 10px;">Le mélange parfait entre Échecs et Chi-Fou-Mi</h3>
        <p style="line-height: 1.6;"><strong>Capaci</strong> est un jeu de stratégie sur un plateau 6x6. Le but est de remporter la victoire en <strong>éliminant toute une famille</strong> de pièces adverses (toutes ses Pierres, par exemple) ou en <strong>bloquant totalement</strong> votre adversaire pour l'empêcher de bouger.</p>
        
        <hr style="border: 0; border-top: 1px solid var(--border-color); width: 100%; margin: 15px 0;">

        <h4>1. Le Déplacement 🚀</h4>
        <ul style="line-height: 1.6;">
            <li>Toutes les pièces (Pierre, Feuille, Ciseaux) se déplacent n'importe où en ligne droite ou en diagonale (comme la <strong>Reine</strong> aux échecs).</li>
            <li>👉 <strong>Règle d'or :</strong> Vous pouvez parcourir une <strong>distance maximale</strong> strictement égale au <strong>nombre de voisins adjacents</strong> de votre pièce au moment du départ (en haut, en bas, à gauche, à droite).</li>
            <li>Si votre pièce a 2 voisins immédiats, elle peut glisser de 1 ou 2 cases. <em>Zéro voisin = pièce immobilisée !</em></li>
            <li>Vous avez le droit de <strong>sauter par-dessus</strong> toutes les pièces (alliées ou ennemies) sur votre chemin.</li>
        </ul>

        <hr style="border: 0; border-top: 1px solid var(--border-color); width: 100%; margin: 15px 0;">

        <h4>2. L'Attaque (Capture) ⚔️</h4>
        <p>Pour prendre une pièce adverse, vous devez atterrir exactement sur elle en respectant votre distance maximale. La capture respecte la règle classique :</p>
        <div style="display: flex; justify-content: space-evenly; text-align: center; font-size: 1.4rem; background: #f8f9fa; padding: 15px; border-radius: 8px; font-weight: bold; margin-bottom: 10px;">
            <span>🪨 > ✂️</span>
            <span>✂️ > 📄</span>
            <span>📄 > 🪨</span>
        </div>
		<p style="font-size: 0.9rem; color: var(--text-muted); text-align: center; margin-top: 0;">Deux pièces du même type ne s'attaquent pas mutuellement.</p>
    </div>
    
    <div style="text-align: center; margin-top: 35px;">
        <a href="index.php?page=login" class="btn btn-primary" style="font-size: 1.2rem; padding: 15px 40px; box-shadow: 0 4px 15px rgba(13, 110, 253, 0.3);">Commencer à Jouer !</a>
    </div>

</div>

<?php require __DIR__ . '/footer.php'; ?>
