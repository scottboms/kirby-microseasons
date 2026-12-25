<?php

use Scottboms\Microseasons\Options;

$season = kirby()->site()->microseason($date ?? null);
if ($season === null) {
    return;
}

$options = Options::get();
$wrapper ??= $options['wrapper'];
if (!in_array($wrapper, ['div', 'section', 'article', 'aside', 'header', 'footer', 'main', 'figure', 'li', 'span'], true)) {
    $wrapper = 'div';
}
$showPeriod ??= $options['showPeriod'];
$showTranslation ??= $options['showTranslation'];
$showDates ??= $includedates ?? $options['showDates'];
$inline = $wrapper === 'span';
$list = $inline || !$showPeriod ? 'span' : 'dl';
$term = $inline ? 'span' : 'dt';
$description = $list === 'dl' ? 'dd' : 'span';
?>
<<?= $wrapper ?> class="<?= esc($class ?? $options['class'], 'attr') ?>">
  <<?= $list ?> class="ms__season">
    <?php if ($showPeriod): ?>
    <<?= $term ?> class="ms__period"><?= esc($season['period']) ?></<?= $term ?>>
    <?php endif ?>
    <<?= $description ?>>
      <span class="ms__name">
        <?php if ($showTranslation && $season['translation'] !== ''): ?>
        <span lang="ja"><?= esc($season['translation']) ?></span>
        <?php endif ?>
        <?= esc($season['name']) ?>
      </span>
      <?php if ($showDates): ?>
      <?php $labels = Options::dates($season, $dateFormat ?? $dateformat ?? $options['dateFormat']); ?>
      <span class="ms__range">
        <time datetime="<?= esc($season['start'], 'attr') ?>"><?= esc($labels['startLabel']) ?></time>
        –
        <time datetime="<?= esc($season['end'], 'attr') ?>"><?= esc($labels['endLabel']) ?></time>
      </span>
      <?php endif ?>
    </<?= $description ?>>
  </<?= $list ?>>
</<?= $wrapper ?>>
