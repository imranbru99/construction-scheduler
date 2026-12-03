<?php

namespace App\Filament\DeskWidgets;

use App\Models\ConstructionSchedulerRecord;
use App\Models\ConstructionSchedulerParty;
use App\Models\ConstructionSchedulerCash;
use App\Models\ConstructionSchedulerCrew;
use App\Models\ConstructionSchedulerSupply;
use App\Models\ConstructionSchedulerDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Construction Scheduler', (string) ConstructionSchedulerRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'THB') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Construction Scheduler', (string) ConstructionSchedulerParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'THB') . ' · live party rows')->color('primary'),            Stat::make('Money · Kindredforge', (string) ConstructionSchedulerCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'THB') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Bangkok', (string) ConstructionSchedulerCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'THB') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Construction Scheduler', (string) ConstructionSchedulerSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'THB') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Kindredforge', (string) ConstructionSchedulerDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'THB') . ' · live diary rows')->color('primary'),
        ];
    }
}
