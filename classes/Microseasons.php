<?php

namespace Scottboms\Microseasons;

use DateTimeImmutable;
use DateTimeZone;
use Kirby\Data\Json;
use Kirby\Exception\Exception;

final class Season
{
    private static function calendar(): array
    {
        static $calendar;
        if ($calendar !== null) {
            return $calendar;
        }

        try {
            $rows = Json::read(__DIR__ . '/../microseasons.json');
        } catch (Exception) {
            return $calendar = [];
        }

        if (!array_is_list($rows) || count($rows) !== 72) {
            return $calendar = [];
        }

        foreach ($rows as $index => $row) {
            if (!is_array($row)) {
                return $calendar = [];
            }
            $rows[$index]['translation'] = is_string($row['translation'] ?? null) ? trim($row['translation']) : '';
            foreach (['period', 'name', 'start', 'end'] as $key) {
                if (!is_string($row[$key] ?? null) || trim($row[$key]) === '') {
                    return $calendar = [];
                }
            }
            foreach (['start', 'end'] as $key) {
                if (!preg_match('/^(\d{2})-(\d{2})$/D', $row[$key], $parts)
                    || !checkdate((int)$parts[1], (int)$parts[2], 2000)) {
                    return $calendar = [];
                }
            }
        }

        return $calendar = $rows;
    }

    public static function timezone(?string $timezone = null): DateTimeZone
    {
        foreach ([$timezone, option('scottboms.microseasons.timezone')] as $name) {
            if (is_string($name) && in_array($name, DateTimeZone::listIdentifiers(DateTimeZone::ALL_WITH_BC), true)) {
                return new DateTimeZone($name);
            }
        }

        return new DateTimeZone(date_default_timezone_get());
    }

    public static function today(?string $timezone = null): string
    {
        return (new DateTimeImmutable('now', self::timezone($timezone)))->format('Y-m-d');
    }

    public static function progress(string $date): ?array
    {
        $season = self::forDate($date);
        if ($season === null) {
            return null;
        }

        // Count calendar days independently of daylight saving changes.
        $utc = new DateTimeZone('UTC');
        $start = new DateTimeImmutable($season['start'], $utc);
        return [
            'day' => 1 + $start->diff(new DateTimeImmutable($date, $utc))->days,
            'total' => 1 + $start->diff(new DateTimeImmutable($season['end'], $utc))->days,
        ];
    }

    public static function current(?string $timezone = null): ?array
    {
        return self::forDate(self::today($timezone));
    }

    public static function forDate(string $date): ?array
    {
        if (!preg_match('/^(\d{4})-(\d{2})-(\d{2})$/D', $date, $parts)
            || !checkdate((int)$parts[2], (int)$parts[3], (int)$parts[1])) {
            return null;
        }

        // Compare recurring dates before constructing any year-specific dates.
        $day = substr($date, 5);
        foreach (self::calendar() as $index => $row) {
            if ($day >= $row['start'] && $day <= $row['end']) {
                return self::resolve($row, $index, (int)$parts[1]);
            }
        }

        return null;
    }

    private static function resolve(array $row, int $index, int $year): array
    {
        if ($row['end'] === '02-29' && !checkdate(2, 29, $year)) {
            $row['end'] = '02-28';
        }

        $row['start'] = sprintf('%04d-%s', $year, $row['start']);
        $row['end'] = sprintf('%04d-%s', $year, $row['end']);
        $row['year'] = $year;
        $row['number'] = $index + 1;
        return $row;
    }

    public static function all(?int $year = null, ?string $timezone = null): array
    {
        $year ??= (int)substr(self::today($timezone), 0, 4);
        $seasons = [];
        foreach (self::calendar() as $index => $row) {
            $seasons[] = self::resolve($row, $index, $year);
        }
        return $seasons;
    }

    public static function next(?string $date = null, ?string $timezone = null): ?array
    {
        return self::adjacent($date ?? self::today($timezone), 'end', '+1 day');
    }

    public static function previous(?string $date = null, ?string $timezone = null): ?array
    {
        return self::adjacent($date ?? self::today($timezone), 'start', '-1 day');
    }

    private static function adjacent(string $date, string $boundary, string $offset): ?array
    {
        $season = self::forDate($date);
        if ($season === null) {
            return null;
        }

        $day = new DateTimeImmutable($season[$boundary], new DateTimeZone('UTC'));
        return self::forDate($day->modify($offset)->format('Y-m-d'));
    }
}
