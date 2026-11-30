<?php

namespace Muensmedia\FilamentNewsFeed\Enums;

use Filament\Support\Colors\Color;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;

enum FilamentNewsTypeEnum:string implements HasLabel, HasColor, HasIcon
{
    case INFO = 'info';
    case WARNING = 'warning';
    case RELEASE = 'release';


    public function getColor(): string|array|null
    {
        return match($this){
            self::INFO => Color::Slate,
            self::WARNING => Color::Amber,
            self::RELEASE => Color::Emerald,
        };
    }

    public function getIcon(): ?string
    {
        return match($this){
            self::INFO => 'heroicon-o-information-circle',
            self::WARNING => 'heroicon-o-exclamation-triangle',
            self::RELEASE => 'heroicon-o-rocket-launch',
        };
    }

    public function getLabel(): ?string
    {
        return match($this){
            self::INFO => 'Allgemeine Information',
            self::WARNING => 'Warnung',
            self::RELEASE => 'Neue Funktionen',
        };
    }
}
