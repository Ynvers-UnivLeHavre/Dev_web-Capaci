<?php require __DIR__ . '/header.php'; ?>

<div class='message' style='color: green; font-size: 2em;'>VICTOIRE de
	<?= htmlspecialchars($nomGagnant) ?> !
</div>
<p><a href='index.php'>Retour au salon</a></p>

<div style='pointer-events:none;'>
	<?= $plateauHtml ?>
</div>

<?php require __DIR__ . '/footer.php'; ?>