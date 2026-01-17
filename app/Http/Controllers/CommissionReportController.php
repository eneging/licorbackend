<?php

namespace App\Http\Controllers;

use App\Models\OrderItem;
use Carbon\Carbon;
use Illuminate\Http\Request;

class CommissionReportController extends Controller
{
   

    public function daily()
    {
        $today = Carbon::today();

        $total = OrderItem::whereDate('created_at', $today)
            ->sum('commission_total');

        return response()->json([
            'date' => $today->toDateString(),
            'total_commission' => $total
        ]);
    }

    public function weekly()
    {
        $start = Carbon::now()->startOfWeek();
        $end   = Carbon::now()->endOfWeek();

        $total = OrderItem::whereBetween('created_at', [$start, $end])
            ->sum('commission_total');

        return response()->json([
            'week_start' => $start->toDateString(),
            'week_end' => $end->toDateString(),
            'total_commission' => $total
        ]);
    }

    public function monthly()
    {
        $month = Carbon::now()->month;
        $year  = Carbon::now()->year;

        $total = OrderItem::whereYear('created_at', $year)
            ->whereMonth('created_at', $month)
            ->sum('commission_total');

        return response()->json([
            'month' => $month,
            'year' => $year,
            'total_commission' => $total
        ]);
    }

    public function byProduct()
    {
        $items = OrderItem::with('product')
            ->selectRaw('product_id, SUM(commission_total) as total_commission')
            ->groupBy('product_id')
            ->get();

        return response()->json($items);
    }
}