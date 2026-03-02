<?php require __DIR__ . '/header.php'; ?>

<div style='text-align: right; margin-bottom:20px;'>
	Connecté en tant que <strong>
		<?= htmlspecialchars($pseudoJoueur) ?>
	</strong>
	<a href='action.php?action=logout' style='color:red; text-decoration:none;'>[Déconnexion]</a>
</div>

<form method='POST' action='action.php'>
	<input type='hidden' name='action' value='creer_partie'>
	<button type='submit'
		style='background-color:#4caf50; color:white; padding:10px 20px; font-size:16px; border:none; cursor:pointer;'>Créer
		une nouvelle partie</button>
</form>

<h2>Parties en attente (
	<?= count($enAttente) ?>)
</h2>
<ul>
	<?php foreach ($enAttente as $p): ?>
		<li>Partie de <strong>
				<?= htmlspecialchars($p['createur']) ?>
			</strong>
			<?php if ($p['createur'] !== $pseudoJoueur): ?>
				<form method='POST' action='action.php' style='display:inline;'>
					<input type='hidden' name='action' value='rejoindre_partie'>
					<input type='hidden' name='id_partie' value='<?= $p['id_partie'] ?>'>
					<button type='submit'>Rejoindre</button>
				</form>
			<?php else: ?>
				<em>(C'est vous, en attente d'adversaire)</em>
			<?php endif; ?>
		</li>
	<?php endforeach; ?>
</ul>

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