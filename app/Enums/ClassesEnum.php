<?php

namespace App\Enums;
use Filament\Support\Contracts\HasLabel;

enum ClassesEnum: string implements HasLabel
{
    case XPPLG1 = 'X PPLG 1';
    case XIPPLG1 = 'XI PPLG 1';
    case XIIPPLG1 = 'XII PPLG 1';

    public function getLabel(): string|\Illuminate\Contracts\Support\Htmlable|null
    {
        return match ($this) {
            self::XPPLG1 => 'X PPLG 1',
            self::XIPPLG1 => 'XI PPLG 1',
            self::XIIPPLG1 => 'XII PPLG 1',
        };
    }
}
