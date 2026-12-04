<?php

namespace App\Services;

use App\Models\Machine;
use App\Models\Repair;
use App\Models\Checklist;
use App\Models\WorkOrder;
use App\Models\PreventiveSchedule;
use Carbon\Carbon;

class ReliabilityCalculator
{
    /**
     * Calculate plant-wide or filtered reliability metrics
     * Formula:
     * - Total Downtime (Hours) = SUM(duration_minutes) / 60
     * - MTTR (Mean Time To Repair in Hours) = Total Downtime Hours / Total Breakdown Count
     * - MTBF (Mean Time Between Failures in Hours) = (Total Operating Hours - Total Downtime Hours) / Total Breakdown Count
     */
    public static function calculateMetrics($machineId = null, $area = null, $year = null, $month = null, $line = null): array
    {
        $repairsQuery = Repair::query();
        $machinesQuery = Machine::query();

        if ($machineId) {
            $repairsQuery->where('machine_id', $machineId);
            $machinesQuery->where('id', $machineId);
        }

        if ($area && $area !== 'all') {
            $repairsQuery->whereHas('machine', function ($q) use ($area) {
                $q->where('production_area', $area);
            });
            $machinesQuery->where('production_area', $area);
        }

        if ($line && $line !== 'all') {
            $repairsQuery->whereHas('machine', function ($q) use ($line) {
                $q->where('location', $line);
            });
            $machinesQuery->where('location', $line);
        }

        if ($year) {
            $repairsQuery->whereYear('reported_at', $year);
        }

        if ($month) {
            $repairsQuery->whereMonth('reported_at', $month);
        }

        $repairs = $repairsQuery->get();
        $breakdownCount = $repairs->count();

        // Total downtime minutes and hours
        $downtimeMinutes = $repairs->whereNotNull('duration_minutes')->sum('duration_minutes');
        $downtimeHours = round($downtimeMinutes / 60, 2);

        // MTTR (Hours)
        $mttrHours = $breakdownCount > 0 ? round($downtimeHours / $breakdownCount, 2) : 0;
        $mttrMinutes = $breakdownCount > 0 ? round($downtimeMinutes / $breakdownCount) : 0;

        // Base operating hours per machine (default 720 hours/month = 24h * 30d)
        $totalMachines = $machinesQuery->count();
        $baseOperatingHours = max(1, $totalMachines) * 720;
        $actualUptimeHours = max(0, $baseOperatingHours - $downtimeHours);

        // MTBF (Hours)
        $mtbfHours = $breakdownCount > 0 ? round($actualUptimeHours / $breakdownCount, 2) : $baseOperatingHours;

        // Availability (%) = (Uptime / Operating Hours) * 100
        $availabilityRate = $baseOperatingHours > 0 ? round(($actualUptimeHours / $baseOperatingHours) * 100, 2) : 100;

        return [
            'breakdown_count' => $breakdownCount,
            'downtime_minutes' => $downtimeMinutes,
            'downtime_hours' => $downtimeHours,
            'total_downtime_hours' => $downtimeHours,
            'mttr_hours' => $mttrHours,
            'mttr_minutes' => $mttrMinutes,
            'mtbf_hours' => $mtbfHours,
            'uptime_hours' => $actualUptimeHours,
            'operating_hours' => $baseOperatingHours,
            'availability_rate' => $availabilityRate,
            'total_machines' => $totalMachines,
        ];
    }

    /**
     * Monthly trend for charts (Jan to Dec)
     */
    public static function getMonthlyTrends($year = null): array
    {
        $year = $year ?: Carbon::now()->year;
        $months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

        $breakdownsTrend = array_fill(0, 12, 0);
        $downtimeTrend = array_fill(0, 12, 0);
        $mttrTrend = array_fill(0, 12, 0);
        $mtbfTrend = array_fill(0, 12, 0);

        $repairs = Repair::whereYear('reported_at', $year)->get();

        foreach ($repairs as $rep) {
            $mIdx = $rep->reported_at->month - 1;
            $breakdownsTrend[$mIdx]++;
            $downtimeTrend[$mIdx] += round(($rep->duration_minutes ?: 0) / 60, 2);
        }

        for ($i = 0; $i < 12; $i++) {
            $count = $breakdownsTrend[$i];
            $dt = $downtimeTrend[$i];
            $mttrTrend[$i] = $count > 0 ? round($dt / $count, 2) : 0;
            $mtbfTrend[$i] = $count > 0 ? round((720 * 86 - $dt) / $count, 1) : 720;
        }

        return [
            'labels' => $months,
            'months' => $months,
            'breakdowns' => $breakdownsTrend,
            'downtime' => $downtimeTrend,
            'downtime_hours' => $downtimeTrend,
            'mttr' => $mttrTrend,
            'mtbf' => $mtbfTrend,
        ];
    }
}
