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

    public function config(): array
    {
        return Options::get();
    }

    public function props(): array
    {
        $season = Season::current();
        if ($season !== null && $this->showDates) {
            $season += Options::dates($season, $this->dateFormat);
        }

        return [...parent::props(), 'microSeason' => $season];
    }
}
