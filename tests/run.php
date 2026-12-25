<?php

use Kirby\Cms\App;
use Kirby\Form\Fields;
use Scottboms\Microseasons\Season;

if (PHP_SAPI !== 'cli') {
    exit;
}

require dirname(__DIR__, 4) . '/kirby/bootstrap.php';
require dirname(__DIR__) . '/index.php';

function check(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

$kirby = new App([
    'roots' => ['index' => __DIR__],
    'options' => [
        'scottboms.microseasons' => [
            'includedates' => false,
            'dateformat' => 'Y',
            'showTranslation' => false,
        ],
    ],
]);

foreach ([2024, 2025] as $year) {
    $days = [];
    $seasons = Season::all($year);
    check(count($seasons) === 72, "Missing seasons in $year");
    foreach ($seasons as $season) {
        $day = new DateTimeImmutable($season['start']);
        $end = new DateTimeImmutable($season['end']);
        check($day <= $end, 'Reversed range');
        while ($day <= $end) {
            $key = $day->format('Y-m-d');
            check(!isset($days[$key]), "Duplicate date $key");
            check(Season::forDate($key) === $season, "Lookup mismatch on $key");
            $days[$key] = true;
            $day = $day->modify('+1 day');
        }
    }
    check(count($days) === ($year === 2024 ? 366 : 365), "Missing days in $year");
}

check(Season::forDate('2025-02-28')['end'] === '2025-02-28', 'Non-leap February');
check(Season::forDate('2024-02-29')['end'] === '2024-02-29', 'Leap February');
check(Season::next('2025-12-31')['start'] === '2026-01-01', 'Next year');
check(Season::previous('2026-01-01')['end'] === '2025-12-31', 'Previous year');
check(Season::next('2025-02-03')['number'] === 1, 'Season numbering');
check($kirby->site()->microseason() === Season::current(), 'Site method');
check($kirby->site()->microseason('2025-03-01')['name'] === 'Grass sprouts, trees bud', 'March boundary');
foreach (['2025-02-29', '2025-04-31', 'invalid', ''] as $date) {
    check(Season::forDate($date) === null, "Invalid date $date");
    check(trim(snippet('microseasons', ['date' => $date], true)) === '', 'Invalid date output');
}

$fields = new Fields([
    'today' => ['type' => 'microseasons'],
    'custom' => [
        'type' => 'microseasons', 'layout' => 'stacked', 'theme' => 'info',
        'icon' => 'calendar', 'showDates' => true, 'showPeriod' => false,
        'dateFormat' => 'Y-m-d', 'showTranslation' => true,
    ],
]);
$default = $fields->get('today')->toArray();
$custom = $fields->get('custom')->toArray();
check(!$default['saveable'] && !$default['showDates'] && !$default['showTranslation'], 'Field defaults');
check($custom['showDates'] && !$custom['showPeriod'] && $custom['showTranslation'], 'Field overrides');
check($custom['layout'] === 'stacked' && $custom['theme'] === 'info' && $custom['icon'] === 'calendar', 'Field appearance');
check($custom['microSeason']['startLabel'] === Season::current()['start'], 'Field format');

$html = snippet('microseasons', [], true);
check(!str_contains($html, '<time') && !str_contains($html, 'lang="ja"'), 'Snippet defaults');
$html = snippet('microseasons', [
    'date' => '2025-02-28', 'showDates' => true, 'showPeriod' => false,
    'showTranslation' => true, 'wrapper' => 'script', 'class' => 'x" onclick="x',
], true);
check(str_starts_with($html, '<div') && !str_contains($html, '" onclick='), 'Unsafe markup');
check(!str_contains($html, 'ms__period') && str_contains($html, 'lang="ja"'), 'Visibility');
check(substr_count($html, '<time ') === 2 && str_contains($html, 'datetime="2025-02-28">2025</time>'), 'Legacy format');
echo "Microseasons checks passed on Kirby " . App::version() . PHP_EOL;
