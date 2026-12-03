<?php

namespace App\Filament\DeskWidgets;

use App\Models\StaffPerformanceHotelRecord;
use App\Models\StaffPerformanceHotelParty;
use App\Models\StaffPerformanceHotelCash;
use App\Models\StaffPerformanceHotelCrew;
use App\Models\StaffPerformanceHotelSupply;
use App\Models\StaffPerformanceHotelDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Staff Performance Hotel', (string) StaffPerformanceHotelRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'TRY') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Staff Performance Hotel', (string) StaffPerformanceHotelParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'TRY') . ' · live party rows')->color('primary'),            Stat::make('Money · Kindredmill', (string) StaffPerformanceHotelCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'TRY') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Istanbul', (string) StaffPerformanceHotelCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'TRY') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Staff Performance Hotel', (string) StaffPerformanceHotelSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'TRY') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Kindredmill', (string) StaffPerformanceHotelDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'TRY') . ' · live diary rows')->color('primary'),
        ];
    }
}
