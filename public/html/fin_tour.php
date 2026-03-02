<?php require __DIR__ . '/header.php'; ?>

<div class='message'>Choisissez la case de destination.</div>

<form method="POST" action="action.php">
	<input type="hidden" name="action" value="choix_destination">
	<input type="hidden" name="id_partie" value="<?= $id_partie ?>">
	<input type="hidden" name="x_orig" value="<?= $xOrig ?>">
	<input type="hidden" name="y_orig" value="<?= $yOrig ?>">

	<?= $plateauHtml ?>

</form>

<?php require __DIR__ . '/footer.php'; ?>