<!DOCTYPE html>
<html lang="fr">

<head>
	<meta charset="UTF-8">
	<title>
		<?= htmlspecialchars($titre) ?>
	</title>
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
	<link rel="stylesheet" href="templates/css/style.css">
	<?php if (isset($autoRefresh) && $autoRefresh > 0 && isset($_GET['id']) && isset($pseudoJoueur)): ?>
		<script>
			document.addEventListener("DOMContentLoaded", function () {
				const idPartie = <?= (int) $_GET['id'] ?>;
				const monPseudo = "<?= htmlspecialchars($pseudoJoueur, ENT_QUOTES) ?>";

				setInterval(function () {
					fetch('action.php?action=api_status&id=' + idPartie)
						.then(response => response.json())
						.then(data => {
							if (data.error) return;

							// Reload if the game is no longer waiting, or if it's now our turn
							if (data.etat_partie === 'EN_COURS' && data.joueur_actif === monPseudo) {
								window.location.reload();
							} else if (data.etat_partie === 'TERMINEE') {
								window.location.reload();
							}
						})
						.catch(error => console.error('Error polling status:', error));
				}, 1000); // Check every 1 second
			});
		</script>
	<?php endif; ?>
</head>

<body>
	<div class="game-container">
		<h1>Capaci</h1>