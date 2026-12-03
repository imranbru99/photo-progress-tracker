<?php

namespace App\Filament\DeskWidgets;

use App\Models\PhotoProgressTrackerRecord;
use App\Models\PhotoProgressTrackerParty;
use App\Models\PhotoProgressTrackerCash;
use App\Models\PhotoProgressTrackerCrew;
use App\Models\PhotoProgressTrackerSupply;
use App\Models\PhotoProgressTrackerDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Photo Progress Tracker', (string) PhotoProgressTrackerRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Photo Progress Tracker', (string) PhotoProgressTrackerParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live party rows')->color('primary'),            Stat::make('Money · Ridgeforge', (string) PhotoProgressTrackerCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Dublin', (string) PhotoProgressTrackerCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Photo Progress Tracker', (string) PhotoProgressTrackerSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Ridgeforge', (string) PhotoProgressTrackerDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live diary rows')->color('primary'),
        ];
    }
}
