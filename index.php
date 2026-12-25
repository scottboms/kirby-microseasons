<?php

use Kirby\Cms\App;
use Scottboms\Microseasons\MicroseasonsField;
use Scottboms\Microseasons\Options;
use Scottboms\Microseasons\Season;

$version = App::version();
if (version_compare($version, '6.0.0', '<') || version_compare($version, '7.0.0', '>=')) {
    throw new Exception('Microseasons requires Kirby 6');
}

load([
    Season::class => __DIR__ . '/classes/Microseasons.php',
    Options::class => __DIR__ . '/classes/Options.php',
    MicroseasonsField::class => __DIR__ . '/fields/MicroseasonsField.php',
]);

App::plugin('scottboms/microseasons',
    info: [
        'homepage' => 'https://github.com/scottboms/kirby-microseasons',
        'license' => 'MIT',
        'version' => '6.1.0',
        'authors' => [['name' => 'Scott Boms']],
    ],
    extends: [
        'options' => Options::DEFAULTS,
        'snippets' => [
            'microseasons' => __DIR__ . '/snippets/microseasons.php',
        ],
        'fields' => [
            'microseasons' => MicroseasonsField::class,
        ],
        'tags' => [
            'microseason' => require __DIR__ . '/tags/microseason.php',
        ],
        'siteMethods' => [
            'microseason' => function (?string $date = null, ?string $timezone = null): ?array {
                return $date === null ? Season::current($timezone) : Season::forDate($date);
            },
            'previousMicroseason' => function (?string $date = null, ?string $timezone = null): ?array {
                return Season::previous($date, $timezone);
            },
            'nextMicroseason' => function (?string $date = null, ?string $timezone = null): ?array {
                return Season::next($date, $timezone);
            },
        ],
    ]
);
