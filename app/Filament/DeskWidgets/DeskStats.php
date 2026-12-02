<?php

namespace App\Filament\DeskWidgets;

use App\Models\RetailCommissionCalculatorRecord;
use App\Models\RetailCommissionCalculatorParty;
use App\Models\RetailCommissionCalculatorCash;
use App\Models\RetailCommissionCalculatorCrew;
use App\Models\RetailCommissionCalculatorSupply;
use App\Models\RetailCommissionCalculatorDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Retail Commission Calculator', (string) RetailCommissionCalculatorRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'JPY') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Retail Commission Calculator', (string) RetailCommissionCalculatorParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'JPY') . ' · live party rows')->color('primary'),            Stat::make('Money · Ivorylane', (string) RetailCommissionCalculatorCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'JPY') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Osaka', (string) RetailCommissionCalculatorCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'JPY') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Retail Commission Calculator', (string) RetailCommissionCalculatorSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'JPY') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Ivorylane', (string) RetailCommissionCalculatorDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'JPY') . ' · live diary rows')->color('primary'),
        ];
    }
}
