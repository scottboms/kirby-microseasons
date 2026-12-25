<?php

namespace Scottboms\Microseasons;

use Kirby\Form\Field\DisplayField;
use Kirby\Form\Mixin;
use Kirby\Reflection\Attributes\Prop;

class MicroseasonsField extends DisplayField
{
    use Mixin\Icon;
    use Mixin\Theme;

    #[Prop]
    protected string $layout = 'inline';

    #[Prop(aliases: ['includedates'])]
    protected bool $showDates = true;

    #[Prop]
    protected bool $showTranslation = true;

    #[Prop]
    protected bool $showPeriod = true;

    #[Prop(aliases: ['dateformat'], export: false)]
    protected string $dateFormat = 'M d';

    #[Prop]
    protected bool $showNumber = false;

    #[Prop]
    protected bool $showProgress = false;

    #[Prop(export: false)]
    protected bool $showPrevious = false;

    #[Prop(export: false)]
    protected bool $showNext = false;

    #[Prop(export: false)]
    protected ?string $timezone = null;

    public function config(): array
    {
        return Options::get();
    }

    public function props(): array
    {
        $date = Season::today($this->timezone);
        $rows = Options::rows(
            $date, $this->showPrevious, $this->showNext,
            $this->showDates ? $this->dateFormat : null, $this->timezone
        );

        return [
            ...parent::props(),
            'microSeason' => $rows['current'] ?? null,
            'previousSeason' => $rows['previous'] ?? null,
            'nextSeason' => $rows['next'] ?? null,
            'progress' => $this->showProgress ? Season::progress($date) : null,
        ];
    }
}
