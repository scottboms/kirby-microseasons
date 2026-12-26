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
            'timezone' => 'Asia/Tokyo',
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
            $progress = Season::progress($key);
            check($progress['day'] === 1 + (new DateTimeImmutable($season['start']))->diff($day)->days, "Day on $key");
            check($progress['total'] - $progress['day'] === $day->diff($end)->days, "Remaining days on $key");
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
check(str_contains($html, 'data-position="current"') && !str_contains($html, 'ms__position'), 'Single season');
check(!str_contains($html, '<time') && !str_contains($html, 'lang="ja"'), 'Snippet defaults');
$html = snippet('microseasons', [
    'date' => '2025-02-28', 'showDates' => true, 'showPeriod' => false,
    'showTranslation' => true, 'wrapper' => 'script', 'class' => 'x" onclick="x',
], true);
check(str_starts_with($html, '<div') && !str_contains($html, '" onclick='), 'Unsafe markup');
check(!str_contains($html, 'ms__period') && str_contains($html, 'lang="ja"'), 'Visibility');
check(substr_count($html, '<time ') === 2 && str_contains($html, 'datetime="2025-02-28">2025</time>'), 'Legacy format');
$site = $kirby->site();
check($site->previousMicroseason('2025-02-04')['number'] === 72, 'Previous cycle');
check($site->nextMicroseason('2025-12-31')['year'] === 2026, 'Next calendar year');
check(Season::progress('2024-02-29') === ['day' => 6, 'total' => 6], 'Leap day progress');
check(Season::progress('2025-02-29') === null, 'Invalid progress');
check(Season::timezone('Invalid/Zone')->getName() === 'Asia/Tokyo', 'Configured timezone fallback');
check(Season::timezone('UTC')->getName() === 'UTC', 'Timezone override');
check(!isset($default['progress']) && !isset($default['previousSeason']) && !isset($default['nextSeason']) && !$default['showNumber'], 'Opt-in display');

foreach (['Pacific/Kiritimati', 'Pacific/Pago_Pago'] as $zone) {
    $date = (new DateTimeImmutable('now', new DateTimeZone($zone)))->format('Y-m-d');
    $field = (new Fields(['local' => [
        'type' => 'microseasons', 'timezone' => $zone, 'showProgress' => true,
        'showPrevious' => true, 'showNext' => true, 'showNumber' => true,
    ]]))->get('local')->toArray();
    check($field['showNumber'] && $field['progress'] === Season::progress($date), 'Panel progress');
    check($field['microSeason'] === $site->microseason(null, $zone), 'Local current');
    check($field['nextSeason'] === $site->nextMicroseason($date), 'Local next');
    check($field['previousSeason'] === $site->previousMicroseason($date), 'Local previous');
    foreach (['today' => 'microSeason', 'previous' => 'previousSeason', 'next' => 'nextSeason'] as $value => $key) {
        $tag = kirbytags("(microseason: $value timezone: $zone number: true)");
        check(str_contains($tag, '#' . $field[$key]['number'] . '</span>'), "Tag $value in $zone");
    }
}

$html = snippet('microseasons', [
    'wrapper' => 'aside', 'class' => 'calendar',
    'date' => '2025-02-04', 'showNumber' => true, 'showPrevious' => true,
    'showNext' => true, 'showDates' => true, 'dateFormat' => 'Y-m-d e', 'timezone' => 'UTC',
], true);
check(str_starts_with($html, '<aside class="calendar">') && str_ends_with(trim($html), '</aside>'), 'Custom wrapper');
preg_match_all('/<span class="ms__season" data-position="(\w+)">/', $html, $positions);
check($positions[1] === ['previous', 'current', 'next'], 'Season positions');
check(substr_count($html, 'ms__position') === 3 && !str_contains($html, '<dl'), 'Season labels and markup');
preg_match_all('/ms__number">#(\d+)/', $html, $numbers);
check($numbers[1] === ['72', '1', '2'], 'Snippet order');
check(substr_count($html, '<time ') === 6 && str_contains($html, '2025-02-04 UTC'), 'Local labels');
$tag = kirbytext('Before (microseason: 2025-03-01 dates: false period: false translation: true number: true) after.');
check(str_contains($tag, '<span class="microseasons">'), 'Inline wrapper');
check(str_contains($tag, '#6') && str_contains($tag, '草木萌動') && str_contains($tag, 'after.</p>'), 'Inline KirbyText');
check(!str_contains($tag, '<time') && !str_contains($tag, 'Rainwater'), 'Tag switches');
check(kirbytags('(microseason: 2025-02-29)') === '', 'Invalid tag date');
echo "Microseasons checks passed on Kirby " . App::version() . PHP_EOL;
