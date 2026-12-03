<?php

namespace App\Filament\DeskWidgets;

use App\Models\CustomerSegmentWholesaleRecord;
use App\Models\CustomerSegmentWholesaleParty;
use App\Models\CustomerSegmentWholesaleCash;
use App\Models\CustomerSegmentWholesaleCrew;
use App\Models\CustomerSegmentWholesaleSupply;
use App\Models\CustomerSegmentWholesaleDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Customer Segment Wholesale', (string) CustomerSegmentWholesaleRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'ZAR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Customer Segment Wholesale', (string) CustomerSegmentWholesaleParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'ZAR') . ' · live party rows')->color('primary'),            Stat::make('Money · Quietdock', (string) CustomerSegmentWholesaleCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'ZAR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Johannesburg', (string) CustomerSegmentWholesaleCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'ZAR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Customer Segment Wholesale', (string) CustomerSegmentWholesaleSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'ZAR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Quietdock', (string) CustomerSegmentWholesaleDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'ZAR') . ' · live diary rows')->color('primary'),
        ];
    }
}
