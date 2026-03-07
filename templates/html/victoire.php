<?php require __DIR__ . '/header.php'; ?>

<div class="victory-card" style="<?= $isWinner ? '' : 'border-color: var(--color-red); background: linear-gradient(145deg, #ffffff, #fdf0f0); box-shadow: 0 10px 25px rgba(220, 53, 69, 0.15);' ?>">
	<?php if ($isWinner): ?>
		<h1 class="victory-title">VICTOIRE !</h1>
		<p style="font-size: 1.2rem; margin-bottom: 24px;">Félicitations <strong><?= htmlspecialchars($nomGagnant) ?></strong>, vous avez remporté la partie !</p>
	<?php else: ?>
		<h1 class="victory-title" style="color: var(--color-red);">DÉFAITE...</h1>
		<p style="font-size: 1.2rem; margin-bottom: 24px;">Dommage... <strong><?= htmlspecialchars($nomGagnant) ?></strong> a remporté la partie.</p>
	<?php endif; ?>
	
	<p>
		<a href='index.php' class='btn btn-primary'
			style="padding: 12px 30px; font-size: 1.1rem; text-decoration: none;">Retour au salon</a>
	</p>
</div>

<div style='opacity: 0.6; pointer-events: none; transform: scale(0.9); transform-origin: top center;'>
	<?= $plateauHtml ?>
</div>

<?php require __DIR__ . '/footer.php'; ?>