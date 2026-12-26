<?php

use Scottboms\Microseasons\Options;

$data = Options::prepare(get_defined_vars());
if (!$data['seasons']) {
	return;
}

$wrapper = $data['wrapper'];
?>
<<?= $wrapper ?> class="<?= esc($data['class'], 'attr') ?>">
	<?php foreach ($data['seasons'] as $position => $season): ?>
		<span class="ms__season" data-position="<?= esc($position, 'attr') ?>">
			<?php if ($season['positionLabel']): ?>
				<span class="ms__position"><?= esc($season['positionLabel']) ?></span>
			<?php endif ?>
			<?php if ($season['number']): ?>
				<span class="ms__number">#<?= $season['number'] ?></span>
			<?php endif ?>
			<?php if ($season['period']): ?>
				<span class="ms__period"><?= esc($season['period']) ?></span>
			<?php endif ?>
			<span class="ms__name">
				<?php if ($season['translation']): ?>
					<span lang="ja"><?= esc($season['translation']) ?></span>
				<?php endif ?>
				<?= esc($season['name']) ?>
			</span>
			<?php if ($season['startLabel'] !== null): ?>
				<span class="ms__range">
					<time datetime="<?= esc($season['start'], 'attr') ?>"><?= esc($season['startLabel']) ?></time>
					–
					<time datetime="<?= esc($season['end'], 'attr') ?>"><?= esc($season['endLabel']) ?></time>
				</span>
			<?php endif ?>
		</span>
	<?php endforeach ?>
</<?= $wrapper ?>>
