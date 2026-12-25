<?php

use Kirby\Text\KirbyTag;
use Scottboms\Microseasons\Season;

return [
    'attr' => ['dates', 'period', 'translation', 'number', 'timezone'],
    'html' => static function (KirbyTag $tag): string {
        $timezone = $tag->attr('timezone');
        $date = match (strtolower(trim($tag->value ?? ''))) {
            '', 'today', 'current' => Season::today($timezone),
            'previous' => Season::previous(null, $timezone)['start'] ?? '',
            'next' => Season::next(null, $timezone)['start'] ?? '',
            default => $tag->value,
        };

        $args = [
            'wrapper' => 'span',
            'date' => $date,
            'timezone' => $timezone,
            'showPrevious' => false,
            'showNext' => false,
        ];
        foreach (['dates', 'period', 'translation', 'number'] as $key) {
            if ($tag->attr($key) !== null) {
                $args['show' . ucfirst($key)] = filter_var($tag->attr($key), FILTER_VALIDATE_BOOL, FILTER_NULL_ON_FAILURE);
            }
        }

        // Keep the inline tag on one line through KirbyText's Markdown pass.
        return preg_replace('/\s*\R\s*/u', ' ', trim(snippet('microseasons', $args, true)));
    },
];
