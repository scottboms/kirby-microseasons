<?php

use Scottboms\Microseasons\Options;
use Scottboms\Microseasons\Season;

$options = Options::get();
$wrapper ??= $options['wrapper'];
if (!in_array($wrapper, ['div', 'section', 'article', 'aside', 'header', 'footer', 'main', 'figure', 'li', 'span'], true)) {
    $wrapper = 'div';
}
$showPeriod ??= $options['showPeriod'];
$showTranslation ??= $options['showTranslation'];
$showDates ??= $includedates ?? $options['showDates'];
$showNumber ??= $options['showNumber'];
$timezone ??= $options['timezone'];
$rows = Options::rows(
    $date ?? Season::today($timezone),
    $showPrevious ?? $options['showPrevious'],
    $showNext ?? $options['showNext'],
    $showDates ? ($dateFormat ?? $dateformat ?? $options['dateFormat']) : null,
    $timezone
);
if (!$rows) {
    return;
}
$inline = $wrapper === 'span';
$list = $inline || !$showPeriod ? 'span' : 'dl';
$term = $inline ? 'span' : 'dt';
$description = $list === 'dl' ? 'dd' : 'span';
?>
<<?= $wrapper ?> class="<?= esc($class ?? $options['class'], 'attr') ?>">
  <?php foreach ($rows as $position => $season): ?>
  <<?= $list ?> class="ms__season" data-position="<?= $position ?>">
    <?php if (count($rows) > 1): ?>
    <<?= $list === 'dl' ? 'dt' : 'span' ?> class="ms__position"><?= ucfirst($position) ?></<?= $list === 'dl' ? 'dt' : 'span' ?>>
    <?php endif ?>
    <?php if ($showPeriod): ?>
    <<?= $term ?> class="ms__period"><?= esc($season['period']) ?></<?= $term ?>>
    <?php endif ?>
    <<?= $description ?>>
      <?php if ($showNumber): ?>
      <span class="ms__number">#<?= $season['number'] ?></span>
      <?php endif ?>
      <span class="ms__name">
        <?php if ($showTranslation && $season['translation'] !== ''): ?>
        <span lang="ja"><?= esc($season['translation']) ?></span>
        <?php endif ?>
        <?= esc($season['name']) ?>
      </span>
      <?php if ($showDates): ?>
      <span class="ms__range">
        <time datetime="<?= esc($season['start'], 'attr') ?>"><?= esc($season['startLabel']) ?></time>
        –
        <time datetime="<?= esc($season['end'], 'attr') ?>"><?= esc($season['endLabel']) ?></time>
      </span>
      <?php endif ?>
    </<?= $description ?>>
  </<?= $list ?>>
  <?php endforeach ?>
</<?= $wrapper ?>>
