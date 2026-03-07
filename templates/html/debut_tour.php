<?php require __DIR__ . '/header.php'; ?>

<div class='message'>C'est à
	<?= htmlspecialchars($nomJoueur) ?> (
	<?= $couleurJoueur ?>) de jouer.
</div>
<div class='instructions'>Sélectionnez une de vos pièces à déplacer.</div>

<form method="POST" action="action.php" style="text-align: center; margin: 15px 0;">
	<input type="hidden" name="action" value="abandonner_partie">
	<input type="hidden" name="id_partie" value="<?= $id_partie ?>">
	<button type="submit" class="btn btn-outline-danger btn-sm">Abandonner la partie</button>
</form>

<form method="POST" action="action.php">
	<input type="hidden" name="action" value="selection_piece">
	<input type="hidden" name="id_partie" value="<?= $id_partie ?>">

	<?= $plateauHtml ?>

</form>

<?php require __DIR__ . '/footer.php'; ?>