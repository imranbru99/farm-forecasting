<?php

namespace App\Filament\DeskWidgets;

use App\Models\FarmForecastingRecord;
use App\Models\FarmForecastingParty;
use App\Models\FarmForecastingCash;
use App\Models\FarmForecastingCrew;
use App\Models\FarmForecastingSupply;
use App\Models\FarmForecastingDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Farm Forecasting', (string) FarmForecastingRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'JPY') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Farm Forecasting', (string) FarmForecastingParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'JPY') . ' · live party rows')->color('primary'),            Stat::make('Money · Orchardpost', (string) FarmForecastingCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'JPY') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Osaka', (string) FarmForecastingCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'JPY') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Farm Forecasting', (string) FarmForecastingSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'JPY') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Orchardpost', (string) FarmForecastingDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'JPY') . ' · live diary rows')->color('primary'),
        ];
    }
}
