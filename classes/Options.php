<?php

namespace Scottboms\Microseasons;

use DateTimeImmutable;

final class Options
{
    // Register defaults under the legacy keys so explicit modern keys always win.
    public const DEFAULTS = [
        'wrapper' => 'div',
        'class' => 'microseasons',
        'includedates' => true,
        'dateformat' => 'M d',
        'showTranslation' => true,
        'showPeriod' => true,
        'layout' => 'inline',
        'icon' => null,
        'theme' => null,
    ];

    public static function get(): array
    {
        $options = [];
        foreach (self::DEFAULTS as $key => $default) {
            $options[$key] = option('scottboms.microseasons.' . $key) ?? $default;
        }
        $options['showDates'] = option('scottboms.microseasons.showDates') ?? $options['includedates'];
        $options['dateFormat'] = option('scottboms.microseasons.dateFormat') ?? $options['dateformat'];
        unset($options['includedates'], $options['dateformat']);
        return $options;
    }

    public static function dates(array $season, string $format): array
    {
        return [
            'startLabel' => (new DateTimeImmutable($season['start']))->format($format),
            'endLabel' => (new DateTimeImmutable($season['end']))->format($format),
        ];
    }
}
