<?php if ($piece === null): ?>
	<button type="submit" name="coords" value="<?= $x ?>,<?= $y ?>" class="<?= $classAttr ?>"
		title="Case vide (<?= $x ?>,<?= $y ?>)" <?= $disabled ?> style="
	<?= $style ?>">
	</button>
<?php else: ?>
	<button type="submit" name="coords" value="<?= $x ?>,<?= $y ?>" class="case piece-<?= $campClass ?> <?= $classeEtat ?>"
		title="<?= $campNom ?> <?= $typeNom ?> (<?= $x ?>,<?= $y ?>)" <?= $disabled ?>><span class="piece-icon">
			<?= $visuel ?>
		</span></button>
<?php endif; ?>