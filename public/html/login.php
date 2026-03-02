<?php require __DIR__ . '/header.php'; ?>

<?php if ($erreur !== ""): ?>
	<div style='color:red; margin-bottom:10px;'>
		<?= htmlspecialchars($erreur) ?>
	</div>
<?php endif; ?>

<p>Bienvenue dans Capaci multi-joueurs !</p>
<form method='POST' action='action.php'>
	<input type='hidden' name='action' value='login'>
	<input type='text' name='pseudo' placeholder='Votre pseudo' required autofocus>
	<button type='submit'>Se connecter</button>
</form>

<?php require __DIR__ . '/footer.php'; ?>