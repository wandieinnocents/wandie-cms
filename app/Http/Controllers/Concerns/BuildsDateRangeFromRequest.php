<?php

namespace App\Http\Controllers\Concerns;

use Carbon\Carbon;
use Illuminate\Http\Request;

/**
 * Shared "Select Period" filter (Today / Yesterday / Custom Date / Date Range / All time)
 * used by any dashboard that filters by date range from a GET request.
 */
trait BuildsDateRangeFromRequest
{
    /**
     * @return array<string, mixed>
     */
    private function buildDateRangeFromRequest(Request $request, string $defaultPeriod = 'all_time'): array
    {
        $period = $request->input('dates', $defaultPeriod);
        $filter = [
            'dates' => $period,
            'custom_date' => $request->input('custom_date'),
            'start_date' => $request->input('start_date'),
            'end_date' => $request->input('end_date'),
        ];

        if ($period === 'today') {
            $date = Carbon::today();

            return [
                'start' => $date,
                'end' => $date,
                'period_label' => 'Today (' . $date->format('d M Y') . ')',
                'filter' => $filter,
            ];
        }

        if ($period === 'yesterday') {
            $date = Carbon::yesterday();

            return [
                'start' => $date,
                'end' => $date,
                'period_label' => 'Yesterday (' . $date->format('d M Y') . ')',
                'filter' => $filter,
            ];
        }

        if ($period === 'custom_date') {
            if (!$request->filled('custom_date')) {
                return ['error' => 'Please select a custom date.', 'filter' => $filter];
            }

            try {
                $date = Carbon::parse($request->input('custom_date'))->startOfDay();
            } catch (\Exception) {
                return ['error' => 'You entered an invalid date. Please check and search again.', 'filter' => $filter];
            }

            return [
                'start' => $date,
                'end' => $date,
                'period_label' => $date->format('d M Y'),
                'filter' => $filter,
            ];
        }

        if ($period === 'custom_date_range') {
            if (!$request->filled('start_date') || !$request->filled('end_date')) {
                return ['error' => 'Please select both start and end dates.', 'filter' => $filter];
            }

            try {
                $start = Carbon::parse($request->input('start_date'))->startOfDay();
                $end = Carbon::parse($request->input('end_date'))->startOfDay();
            } catch (\Exception) {
                return ['error' => 'You entered an invalid date. Please check and search again.', 'filter' => $filter];
            }

            if ($start->gt($end)) {
                return ['error' => 'Start date must be on or before end date.', 'filter' => $filter];
            }

            return [
                'start' => $start,
                'end' => $end,
                'period_label' => $start->format('d M Y') . ' – ' . $end->format('d M Y'),
                'filter' => $filter,
            ];
        }

        return [
            'start' => null,
            'end' => null,
            'period_label' => 'All time',
            'filter' => $filter,
        ];
    }
}
