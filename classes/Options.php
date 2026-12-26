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
		'timezone' => null,
		'showNumber' => false,
		'showPrevious' => false,
		'showNext' => false,
		'showProgress' => false,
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

	public static function prepare(array $input = []): array
	{
		$options = self::get();
		$wrapper = $input['wrapper'] ?? $options['wrapper'];
		$allowed = ['div', 'section', 'article', 'aside', 'header', 'footer', 'main', 'figure', 'li', 'span'];
		$timezone = $input['timezone'] ?? $options['timezone'];
		$showDates = $input['showDates'] ?? $input['includedates'] ?? $options['showDates'];
		$format = $input['dateFormat'] ?? $input['dateformat'] ?? $options['dateFormat'];
		$rows = self::rows(
			$input['date'] ?? Season::today($timezone),
			$input['showPrevious'] ?? $options['showPrevious'],
			$input['showNext'] ?? $options['showNext'],
			$showDates ? $format : null,
			$timezone
		);

		$showNumber = $input['showNumber'] ?? $options['showNumber'];
		$showPeriod = $input['showPeriod'] ?? $options['showPeriod'];
		$showTranslation = $input['showTranslation'] ?? $options['showTranslation'];
		foreach ($rows as $position => $season) {
			$rows[$position]['positionLabel'] = count($rows) > 1 ? ucfirst($position) : null;
			$rows[$position]['number'] = $showNumber ? $season['number'] : null;
			$rows[$position]['period'] = $showPeriod ? $season['period'] : null;
			$rows[$position]['translation'] = $showTranslation && $season['translation'] !== ''
				? $season['translation'] : null;
			$rows[$position] += ['startLabel' => null, 'endLabel' => null];
		}

		return [
			'wrapper' => in_array($wrapper, $allowed, true) ? $wrapper : 'div',
			'class' => $input['class'] ?? $options['class'],
			'seasons' => $rows,
		];
	}

	public static function rows(string $date, bool $previous, bool $next, ?string $format, ?string $timezone): array
	{
		$current = Season::forDate($date);
		if ($current === null) {
			return [];
		}

		$rows = array_filter([
			'previous' => $previous ? Season::previous($date) : null,
			'current' => $current,
			'next' => $next ? Season::next($date) : null,
			]);
			if ($format !== null) {
				foreach ($rows as $key => $season) {
					$rows[$key] += self::dates($season, $format, $timezone);
				}
			}
			return $rows;
		}

		public static function dates(array $season, string $format, ?string $timezone = null): array
		{
			$zone = Season::timezone($timezone);
			return [
				'startLabel' => (new DateTimeImmutable($season['start'], $zone))->format($format),
				'endLabel' => (new DateTimeImmutable($season['end'], $zone))->format($format),
			];
		}
}
