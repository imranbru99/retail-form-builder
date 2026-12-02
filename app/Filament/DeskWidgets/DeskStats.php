<?php

namespace App\Filament\DeskWidgets;

use App\Models\RetailFormBuilderRecord;
use App\Models\RetailFormBuilderParty;
use App\Models\RetailFormBuilderCash;
use App\Models\RetailFormBuilderCrew;
use App\Models\RetailFormBuilderSupply;
use App\Models\RetailFormBuilderDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Retail Form Builder', (string) RetailFormBuilderRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'KES') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Retail Form Builder', (string) RetailFormBuilderParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'KES') . ' · live party rows')->color('primary'),            Stat::make('Money · Kindredworks', (string) RetailFormBuilderCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'KES') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Nairobi', (string) RetailFormBuilderCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'KES') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Retail Form Builder', (string) RetailFormBuilderSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'KES') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Kindredworks', (string) RetailFormBuilderDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'KES') . ' · live diary rows')->color('primary'),
        ];
    }
}
