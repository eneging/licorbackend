<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\OrderItem;
use Illuminate\Support\Carbon;

class CommissionStats extends BaseWidget
{
    protected function getStats(): array
    {
        $today = Carbon::today();
        $now   = Carbon::now();

        return [
            Stat::make(
                'Comisión de hoy',
                'S/ ' . number_format(
                    OrderItem::whereDate('created_at', $today)
                        ->sum('commission_total'),
                    2
                )
            )
                ->icon('heroicon-o-currency-dollar')
                ->color('success'),

            Stat::make(
                'Comisión del mes',
                'S/ ' . number_format(
                    OrderItem::whereMonth('created_at', $now->month)
                        ->whereYear('created_at', $now->year)
                        ->sum('commission_total'),
                    2
                )
            )
                ->icon('heroicon-o-calendar')
                ->color('primary'),
        ];
    }

    public static function canView(): bool
    {
        return auth()->user()?->hasAnyRole(['admin', 'gerente']) ?? false;
    }
}