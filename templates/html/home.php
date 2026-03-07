<?php require __DIR__ . '/header.php'; ?>

<div class="flex-row-between"
	style="margin-bottom: 30px; border-bottom: 1px solid var(--border-color); padding-bottom: 20px;">
	<div style="text-align: left;">
		<span style="color: var(--text-muted); font-size: 0.9rem;">Connecté en tant que</span><br>
		<strong><?= htmlspecialchars($pseudoJoueur) ?></strong>
	</div>
	<a href='action.php?action=logout' class='btn btn-outline-danger btn-sm'>Déconnexion</a>
</div>

<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px; margin-bottom: 40px;">
	<!-- Create Game Card -->
	<div class="card"
		style="margin-bottom: 0; display: flex; flex-direction: column; justify-content: center; align-items: center; text-align: center;">
		<h3>Nouvelle partie</h3>
		<p style="color: var(--text-muted); margin-bottom: 20px;">Créez un salon privé et invitez un ami avec un code
			unique.</p>
		<form method='POST' action='action.php' style="width: 100%;">
			<input type='hidden' name='action' value='creer_partie'>
			<button type='submit' class='btn btn-primary' style="width: 100%; padding: 12px;">Créer une partie</button>
		</form>
	</div>

	<!-- Join Game Card -->
	<div class="card" style="margin-bottom: 0;">
		<h3 style="text-align: center;">Rejoindre une partie</h3>
		<?php if (!empty($erreurJoin)): ?>
			<div style="color: var(--color-red); margin-bottom: 10px; font-size: 0.9rem; text-align: center;">
				<?= htmlspecialchars($erreurJoin) ?>
			</div>
		<?php else: ?>
			<p style="color: var(--text-muted); margin-bottom: 20px; text-align: center;">Entrez le code à 6 caractères de
				votre ami.</p>
		<?php endif; ?>

		<form method='POST' action='action.php' class='flex-column' style="height: 100%;">
			<input type='hidden' name='action' value='rejoindre_partie'>
			<div class="form-group" style="margin-bottom: 0;">
				<input type="text" id="code_join" name="code_join" placeholder="Code (Ex: A1B2C3)" required
					maxlength="6" style="text-align: center; text-transform: uppercase;">
			</div>
			<button type='submit' class='btn btn-outline-secondary'
				style="width: 100%; padding: 12px;">Rejoindre</button>
		</form>
	</div>
</div>

<h2>Vos parties en cours (
	<?= count($enCours) ?>)
</h2>
<ul>
	<?php foreach ($enCours as $p): ?>
		<?php $adversaire = ($p['createur'] === $pseudoJoueur) ? $p['adversaire'] : $p['createur']; ?>
		<li>Contre <strong>
				<?= htmlspecialchars($adversaire) ?>
			</strong>
			<a href='index.php?id=<?= $p['id_partie'] ?>'>Continuer la partie</a>
		</li>
	<?php endforeach; ?>
</ul>

<h2>Vos parties terminées (
	<?= count($terminees) ?>)
</h2>
<ul>
	<?php foreach ($terminees as $p): ?>
		<?php
		$adversaire = ($p['createur'] === $pseudoJoueur) ? $p['adversaire'] : $p['createur'];
		$gagnant = ($p['gagnant'] === $pseudoJoueur) ? "Vous avez gagné !" : "Victoire de " . htmlspecialchars($p['gagnant'] ?? 'Erreur');
		?>
		<li>Contre <strong>
				<?= htmlspecialchars($adversaire) ?>
			</strong> -
			<?= $gagnant ?>
			<a href='index.php?id=<?= $p['id_partie'] ?>'>Voir le résumé</a>
		</li>
	<?php endforeach; ?>
</ul>

<?php require __DIR__ . '/footer.php'; ?>