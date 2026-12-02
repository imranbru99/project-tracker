<?php

namespace App\Filament\DeskWidgets;

use App\Models\TrackedProject;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Projects', (string) TrackedProject::query()->count())
                ->description('Jobtrack records')
                ->color('primary'),
        ];
    }
}
