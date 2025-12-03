<?php

namespace App\Filament\Widgets;

use App\Models\NominalRoll;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Carbon;

class NominalRollStatsWidget extends BaseWidget
{
    protected function getStats(): array
    {
        $today = Carbon::today();
        $thisWeek = Carbon::now()->startOfWeek();
        $thisMonth = Carbon::now()->startOfMonth();
        
        return [
            Stat::make('Today\'s Entries', NominalRoll::whereDate('created_at', $today)->count())
                ->description('Nominal roll entries created today')
                ->descriptionIcon('heroicon-m-calendar-days')
                ->color('success'),
                
            Stat::make('This Week', NominalRoll::where('created_at', '>=', $thisWeek)->count())
                ->description('Entries created this week')
                ->descriptionIcon('heroicon-m-calendar')
                ->color('info'),
                
            Stat::make('This Month', NominalRoll::where('created_at', '>=', $thisMonth)->count())
                ->description('Entries created this month')
                ->descriptionIcon('heroicon-m-calendar')
                ->color('warning'),
                
            Stat::make('Total Entries', NominalRoll::count())
                ->description('All time entries')
                ->descriptionIcon('heroicon-m-document-text')
                ->color('primary'),
        ];
    }
}
