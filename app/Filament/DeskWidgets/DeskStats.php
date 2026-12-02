<?php

namespace App\Filament\DeskWidgets;

use App\Models\DataExport;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Exports', (string) DataExport::query()->count())
                ->description('Exportlog records')
                ->color('primary'),
        ];
    }
}
