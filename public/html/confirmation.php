<?php require __DIR__ . '/header.php'; ?>

<div class='message'>Confirmez-vous ce déplacement ?</div>
<p>De (<?= $xOrig ?>, <?= $yOrig ?>) vers (<?= $xDest ?>, <?= $yDest ?>)</p>

<form method="POST" action="action.php" style="text-align: right; margin-bottom: 20px;">
	<input type="hidden" name="action" value="abandonner_partie">
	<input type="hidden" name="id_partie" value="<?= $id_partie ?>">
	<button type="submit"
		style="background-color: #d9534f; color: white; padding: 5px 10px; border: none; cursor: pointer;">Abandonner la
		partie</button>
</form>

<form method="POST" action="action.php">
	<input type="hidden" name="action" value="confirmer_deplacement">
	<input type="hidden" name="id_partie" value="<?= $id_partie ?>">
	<input type="hidden" name="x_orig" value="<?= $xOrig ?>">
	<input type="hidden" name="y_orig" value="<?= $yOrig ?>">
	<input type="hidden" name="x_dest" value="<?= $xDest ?>">
	<input type="hidden" name="y_dest" value="<?= $yDest ?>">

	<button type="submit" name="confirmer" value="oui">OUI, Confirmer</button>
	<button type="submit" name="confirmer" value="non">NON, Annuler</button>
</form>

<div style='opacity:0.7; pointer-events:none;'>
	<?= $plateauHtml ?>
</div>

<?php require __DIR__ . '/footer.php'; ?>