<?php require __DIR__ . '/header.php'; ?>

<?php if ($erreur !== ""): ?>
	<div style='color:red; margin-bottom:10px;'>
		<?= htmlspecialchars($erreur) ?>
	</div>
<?php endif; ?>

<p>Bienvenue dans Capaci multi-joueurs !</p>
<form method='POST' action='action.php' class='login-form'>
	<input type='hidden' name='action' value='login'>
	<label for="pseudo" style="font-weight: 500; display: block; margin-bottom: 5px;">Pseudo</label>
	<input type='text' id='pseudo' name='pseudo' placeholder='Votre pseudo' required autofocus>

	<label for="password" style="font-weight: 500; display: block; margin-bottom: 5px;">Mot de passe</label>
	<input type='password' id='password' name='password' placeholder='Votre mot de passe' required>

	<button type='submit' class='btn btn-primary'>Se connecter</button>
</form>

<?php require __DIR__ . '/footer.php'; ?>