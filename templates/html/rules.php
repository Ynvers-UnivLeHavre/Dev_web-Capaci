<?php require __DIR__ . '/header.php'; ?>

<div class="game-container" style="max-width: 800px; text-align: left;">
	<h1 style="color: var(--color-blue); text-align: center; margin-bottom: 30px;">Bienvenue sur Capaci ! ♟️✂️📄</h1>

	<div class="card flex-column" style="margin-bottom: 0; padding: 30px;">
		<h3 style="color: var(--color-blue); margin-bottom: 5px; text-align: center;">L'alliance des Échecs et du
			Chi-Fou-Mi</h3>
		<p style="text-align: center; color: var(--text-muted); margin-bottom: 25px;">Éliminez toute une famille adverse
			ou bloquez totalement votre adversaire pour gagner.</p>

		<table
			style="width: 100%; border-collapse: collapse; margin-bottom: 30px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); border-radius: 8px; overflow: hidden;">
			<thead>
				<tr style="background-color: var(--color-blue); color: white; text-align: left;">
					<th style="padding: 15px; width: 25%;">Règle</th>
					<th style="padding: 15px; width: 75%;">Explication</th>
				</tr>
			</thead>
			<tbody>
				<tr style="border-bottom: 1px solid var(--border-color); background-color: #fff;">
					<td style="padding: 15px; font-weight: 600; color: var(--text-main);">🚀 Direction</td>
					<td style="padding: 15px; line-height: 1.5;">Où vous voulez en <strong>ligne droite ou en
							diagonale</strong> (Mouvement de la Reine).</td>
				</tr>
				<tr style="border-bottom: 1px solid var(--border-color); background-color: #f8f9fa;">
					<td style="padding: 15px; font-weight: 600; color: var(--text-main);">📏 Distance</td>
					<td style="padding: 15px; line-height: 1.5;">La distance max parcourable = <strong>nombre total de
							pièces adjacentes</strong> au départ.<br><em>Ex: 2 voisins = glissade de 1 ou 2 cases. 0
							voisin = pièce bloquée.</em></td>
				</tr>
				<tr style="border-bottom: 1px solid var(--border-color); background-color: #fff;">
					<td style="padding: 15px; font-weight: 600; color: var(--text-main);">🦘 Sauts</td>
					<td style="padding: 15px; line-height: 1.5;">Vous avez le droit d'<strong>enjamber</strong>
						n'importe quelle pièce sur votre chemin.</td>
				</tr>
				<tr style="background-color: #f8f9fa;">
					<td style="padding: 15px; font-weight: 600; color: var(--text-main);">🏆 Victoire</td>
					<td style="padding: 15px; line-height: 1.5;"><strong>Extinction</strong> (capturer toutes les pièces
						d'un type adverse) ou <strong>Blocage</strong> (adversaire paralysé).</td>
				</tr>
			</tbody>
		</table>

		<h4 style="text-align: center; margin-bottom: 15px; color: var(--text-main);">⚔️ Règles de Capture (Chi-Fou-Mi)
		</h4>
		<table
			style="width: 100%; border-collapse: collapse; margin-bottom: 10px; text-align: center; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.05); border: 1px solid var(--border-color);">
			<thead>
				<tr style="background-color: #e9ecef; color: var(--text-main);">
					<th style="padding: 15px; border-right: 1px solid var(--border-color); width: 33%;">La Pierre 🪨
					</th>
					<th style="padding: 15px; border-right: 1px solid var(--border-color); width: 33%;">Les Ciseaux ✂️
					</th>
					<th style="padding: 15px; width: 33%;">La Feuille 📄</th>
				</tr>
			</thead>
			<tbody style="background-color: #fff;">
				<tr>
					<td style="padding: 18px; border-right: 1px solid var(--border-color); font-size: 1.1rem;">Écrase
						les <strong>Ciseaux</strong></td>
					<td style="padding: 18px; border-right: 1px solid var(--border-color); font-size: 1.1rem;">Coupent
						la <strong>Feuille</strong></td>
					<td style="padding: 18px; font-size: 1.1rem;">Enveloppe la <strong>Pierre</strong></td>
				</tr>
			</tbody>
		</table>
		<p style="text-align: center; font-size: 0.9rem; color: var(--text-muted); margin-top: 5px;">Règle d'or :
			atterrir exactement sur la cible. Deux pièces du même type se bloquent !</p>
	</div>

	<div style="text-align: center; margin-top: 35px;">
		<a href="index.php?page=login" class="btn btn-primary"
			style="font-size: 1.2rem; padding: 15px 40px; box-shadow: 0 4px 15px rgba(13, 110, 253, 0.3);">Commencer à
			Jouer !</a>
	</div>

</div>

<?php require __DIR__ . '/footer.php'; ?>