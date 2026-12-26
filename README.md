# Japanese Micro Seasons Plugin for Kirby

![Plugin Preview](src/assets/microseasons-plugin.jpg)

Display the current [Japanese microseason](https://www.nippon.com/en/features/h00124/) in a template or the Kirby Panel. The calendar follows 72 fixed date ranges in the site timezone.

## Requirements

- [**Kirby**](https://getkirby.com) 6.x

## Installation

### [Kirby CLI](https://github.com/getkirby/cli)

```
kirby plugin:install scottboms/kirby-microseasons
```

### Git Submodule

```
$ git submodule add https://github.com/scottboms/kirby-microseasons.git site/plugins/kirby-microseasons
```

### Copy and Paste

1. [Download](https://github.com/scottboms/kirby-microseasons/archive/master.zip) the contents of this repository as a Zip file.
2. Rename the extracted folder to `kirby-microseasons` and copy it into the `site/plugins/` directory in your Kirby project.

## Usage

```php
<?php snippet('microseasons') ?>
```

Pass an ISO date to display the microseason for a specific day. Snippet arguments override site settings for this call only.

```php
<?php snippet('microseasons', [
    'date' => '2025-03-01',
    'wrapper' => 'aside',
    'class' => 'post-season',
    'showTranslation' => false,
    'dateFormat' => 'F j',
]) ?>
```

Missing calendar data and invalid dates produce no markup. Each visible date has its own `time` element with an ISO `datetime` attribute.

Use `showPrevious` and `showNext` independently to include neighboring seasons in chronological order. Each row has a `data-position` of `previous`, `current` or `next`. Enable `showNumber` to display the annual sequence from #1 on February 4 through #72 on February 3.

## KirbyTag

Insert a single season in KirbyText with any of these forms.

```text
(microseason: today)
(microseason: previous number: true)
(microseason: next timezone: Asia/Tokyo)
(microseason: 2025-03-01 dates: false period: false translation: true)
```

The tag uses inline markup. The switches `dates`, `period`, `translation` and `number` accept `true` or `false` and otherwise use the plugin settings.

## Timezones

Use an IANA timezone such as `Asia/Tokyo` in site configuration, a blueprint, a snippet or a KirbyTag. An invalid override falls back to the plugin timezone, then the site's PHP timezone. This controls today's date and date formatting without changing the site's clock. Explicit ISO dates always refer to the calendar day supplied.

## Configuration

These are the defaults for `site/config/config.php`.

```php
return [
    'scottboms.microseasons' => [
        'showDates' => true,
        'showTranslation' => true,
        'showPeriod' => true,
        'dateFormat' => 'M d',
        'timezone' => null,
        'showPrevious' => false,
        'showNext' => false,
        'showNumber' => false,

        // Snippet only
        'wrapper' => 'div',
        'class' => 'microseasons',

        // Panel only
        'showProgress' => false,
        'layout' => 'inline',
        'icon' => null,
        'theme' => null,
    ],
];
```

The snippet and field share the visibility settings and [PHP date format](https://www.php.net/manual/en/datetime.format.php). The legacy keys `includedates` and `dateformat` still work. When both forms are set at the same level, the newer names take precedence.

The snippet uses spans inside the wrapper, with two `time` elements for the optional date range. If your CSS targets `dl`, `dt` or `dd`, switch to the classes `.ms__season`, `.ms__period`, `.ms__name` and `.ms__range`. To stack the rows, use `.ms__season { display: block; }`.

Supported wrappers are `div`, `section`, `article`, `aside`, `header`, `footer`, `main`, `figure`, `li` and `span`. Other values fall back to `div`.

## Panel field

The read-only Kirby 6 field displays today's microseason without saving content. Blueprint properties override site settings. Choose `inline` for a wrapping row or `stacked` for a column.

```yaml
fields:
  microseasons:
    type: microseasons
    label: Current Microseason
    layout: stacked
    icon: calendar
    theme: info
    showDates: true
    showTranslation: true
    showPeriod: true
    dateFormat: M j
    timezone: Asia/Tokyo
    showNumber: true
    showPrevious: true
    showNext: true
    showProgress: true
```

The progress indicator counts the current day inclusively. On day 3 of a five-day microseason the bar is 60% full. It updates when the field reloads.

## Template data

```php
$today = $site->microseason();
$tokyo = $site->microseason(null, 'Asia/Tokyo');
$previous = $site->previousMicroseason();
$next = $site->nextMicroseason('2025-12-31');
$season = $site->microseason('2025-03-01');

if ($season !== null) {
    echo esc($season['name']);
}
```

Each result contains `period`, `name`, `translation` (Japanese), `start` and `end` (inclusive ISO dates), `year` and `number` (1–72, starting February 4). Invalid dates or an unavailable calendar return `null`.

```php
use Scottboms\Microseasons\Season;

Season::current();
Season::forDate('2025-03-01');
Season::previous();
Season::next('2025-12-31');
Season::all(2025);
Season::progress('2025-03-03'); // ['day' => 3, 'total' => 5]
```

Previous and next default to today. The full list defaults to the current year and follows microseason number order. The calendar is decoded once per request.

## Upgrading

The Kirby plugin ID is now `scottboms/microseasons`. Update any direct plugin lookups. The Composer package, installation folder, snippet and field names are unchanged. For custom PHP integrations, replace calls to the former `Season::getSeason()` helper with `$site->microseason($date)`. Format the returned ISO dates in your template. The bundled JSON now stores month-day pairs in calendar order starting February 4.

## Development

From the plugin directory in a Kirby installation, run `php tests/run.php`. After editing the Vue component, run `npm run build` with kirbyup installed. Include both `index.js` and `index.css` in deployments.

## Disclaimer

This plugin is provided "as is" with no guarantee. Use it at your own risk and always test before using it in a production environment. If you identify an issue, typo, etc, please [create a new issue](https://github.com/scottboms/kirby-microseasons/issues/new) so I can investigate.

## License

[MIT](https://opensource.org/licenses/MIT)
