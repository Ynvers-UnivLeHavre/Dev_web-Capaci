<!DOCTYPE html>
<html lang="fr">

<head>
	<meta charset="UTF-8">
	<title>
		<?= htmlspecialchars($titre) ?>
	</title>
	<link rel="stylesheet" href="public/css/style.css">
	<?php if (isset($autoRefresh) && $autoRefresh > 0): ?>
		<meta http-equiv="refresh" content="<?= (int) $autoRefresh ?>">
	<?php endif; ?>
</head>

<body>
	<div class="game-container">
		<h1>Capaci</h1>