<?php

namespace App\Filament\Widgets;

use App\Models\advertise;
use App\Models\article;
use App\Models\category;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsWidget extends StatsOverviewWidget

{
    protected static ?int $sort=1;
    protected int|string|array $columnSpan = "full";

    protected function getStats(): array
    {
        return [
            Stat::make('Total Category', category::count())
                ->color('success')
                ->description('32k increase')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->url(route('filament.admin.resources.categories.index')),
            Stat::make('Total Articles', article::count())
                ->url(route('filament.admin.resources.articles.index')),
            Stat::make('Total Advertise', advertise::count())
                ->url(route('filament.admin.resources.advertises.index')),
        ];
    }
}
