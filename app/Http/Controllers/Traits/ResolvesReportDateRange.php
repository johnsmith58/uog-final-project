<?php

namespace App\Http\Controllers\Traits;

use Carbon\Carbon;

trait ResolvesReportDateRange
{
    protected function reportDateRange(): array
    {
        $startDate = Carbon::hasFormat((string) request('start_date'), 'Y-m-d')
            ? Carbon::createFromFormat('Y-m-d', request('start_date'))->startOfDay()
            : now()->startOfMonth();
        $endDate = Carbon::hasFormat((string) request('end_date'), 'Y-m-d')
            ? Carbon::createFromFormat('Y-m-d', request('end_date'))->endOfDay()
            : now()->endOfMonth();

        return [$startDate, $endDate->lt($startDate) ? $startDate->copy()->endOfDay() : $endDate];
    }
}
