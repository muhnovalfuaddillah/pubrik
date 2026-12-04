<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Repair;
use App\Models\WorkOrder;
use App\Models\Checklist;
use App\Models\PreventiveSchedule;
use App\Models\SparePart;
use Illuminate\Http\Request;

class EngineerKpiController extends Controller
{
    public function index(Request $request)
    {
        $currentUser = auth()->user();

        // Teknisi hanya dapat melihat pencapaian KPI dirinya sendiri; pimpinan/admin melihat seluruh tim
        if (!$currentUser->canViewAllData()) {
            $engineers = User::where('id', $currentUser->id)->get();
        } else {
            // Semua engineer aktif + personel lain yang memiliki penugasan/penyelesaian tugas
            $engineers = User::where('is_active', true)
                ->where(function ($q) {
                    $q->where('role', 'engineer')
                      ->orWhereHas('repairs')
                      ->orWhereHas('workOrders')
                      ->orWhereHas('preventiveSchedules');
                })
                ->orderByRaw("CASE WHEN role = 'engineer' THEN 0 ELSE 1 END")
                ->orderBy('name', 'asc')
                ->get();
        }

        $totalAllRepairs = Repair::count();
        $totalCompletedAll = Repair::where('status', 'completed')->count();
        $totalAllWo = WorkOrder::count();
        $totalCompletedWo = WorkOrder::where('status', 'closed')->count();
        $totalAllPreventive = PreventiveSchedule::count();
        $totalCompletedPreventive = PreventiveSchedule::where('status', 'completed')->count();
        $totalCompletedFactoryJobs = $totalCompletedAll + $totalCompletedWo + $totalCompletedPreventive;

        $kpiData = $engineers->map(function ($eng) use ($totalCompletedFactoryJobs) {
            // 1. Corrective / Breakdown Repairs
            $assignedRepairs = Repair::where('engineer_id', $eng->id)->count();
            $completedRepairs = Repair::where('engineer_id', $eng->id)->where('status', 'completed')->count();
            $inProgressRepairs = Repair::where('engineer_id', $eng->id)->where('status', 'in_progress')->count();

            // 2. Work Orders (PM & Project)
            $assignedWo = WorkOrder::where('engineer_id', $eng->id)->count();
            $completedWo = WorkOrder::where('engineer_id', $eng->id)->where('status', 'closed')->count();

            // 3. Preventive Schedules
            $assignedPreventive = PreventiveSchedule::where('engineer_id', $eng->id)->count();
            $completedPreventive = PreventiveSchedule::where('engineer_id', $eng->id)->where('status', 'completed')->count();
            $pmCompletionRate = $assignedPreventive > 0 ? round(($completedPreventive / $assignedPreventive) * 100, 1) : 0;

            // Gabungan Seluruh Pekerjaan (Perbaikan Mesin + Work Order + Preventive)
            $totalAssigned = $assignedRepairs + $assignedWo + $assignedPreventive;
            $totalCompleted = $completedRepairs + $completedWo + $completedPreventive;

            // % Ketuntasan Pekerjaan Individu (Completed / Assigned)
            $completionRate = $totalAssigned > 0 ? round(($totalCompleted / $totalAssigned) * 100, 1) : 0;

            // % Kontribusi dari total pekerjaan tuntas seluruh pabrik
            $contributionShare = $totalCompletedFactoryJobs > 0 ? round(($totalCompleted / $totalCompletedFactoryJobs) * 100, 1) : 0;

            // Breakdown vs Corrective
            $breakdownCount = Repair::where('engineer_id', $eng->id)->where('type', 'breakdown')->where('status', 'completed')->count();
            $correctiveCount = Repair::where('engineer_id', $eng->id)->where('type', 'corrective')->where('status', 'completed')->count();

            // Ceklis inspeksi dilakukan
            $checklistsCount = Checklist::where('user_id', $eng->id)->count();

            // Total downtime resolved (minutes) & Average resolution time (MTTR in minutes)
            $totalMinutes = Repair::where('engineer_id', $eng->id)->where('status', 'completed')->sum('duration_minutes');
            $avgResolutionTime = $completedRepairs > 0 ? round($totalMinutes / $completedRepairs) : 0;

            // Parts replaced by this engineer
            $partsCount = SparePart::where('user_id', $eng->id)->count();

            // Composite Performance Score (0 - 100)
            // Weight: 50% Completion Rate, 30% Work Share, 20% Inspeksi & Part
            $activityBonus = min(($checklistsCount * 4) + ($partsCount * 2), 20);
            $score = ($totalCompleted > 0 || $activityBonus > 0)
                ? min(100, round(($completionRate * 0.50) + ($contributionShare * 0.30) + $activityBonus))
                : 0;

            return [
                'engineer' => $eng,
                'assigned_repairs' => $assignedRepairs,
                'completed_repairs' => $completedRepairs,
                'in_progress_repairs' => $inProgressRepairs,
                'assigned_wo' => $assignedWo,
                'completed_wo' => $completedWo,
                'assigned_preventive' => $assignedPreventive,
                'completed_preventive' => $completedPreventive,
                'total_assigned' => $totalAssigned,
                'total_completed' => $totalCompleted,
                'completion_rate' => $completionRate,
                'contribution_share' => $contributionShare,
                'breakdown_count' => $breakdownCount,
                'corrective_count' => $correctiveCount,
                'pm_completion_rate' => $pmCompletionRate,
                'checklists_count' => $checklistsCount,
                'total_minutes' => $totalMinutes,
                'avg_resolution_time' => $avgResolutionTime,
                'parts_count' => $partsCount,
                'score' => $score,
            ];
        })->sortByDesc('score')->sortByDesc('total_completed')->values();

        // Data for Chart.js
        $chartLabels = $kpiData->pluck('engineer.name')->toArray();
        $chartShareData = $kpiData->pluck('contribution_share')->toArray();
        $chartCompletionRate = $kpiData->pluck('completion_rate')->toArray();
        $chartRepairsCount = $kpiData->pluck('total_completed')->toArray();
        $chartMttr = $kpiData->pluck('avg_resolution_time')->toArray();

        return view('engineers.kpi', compact(
            'kpiData',
            'totalAllRepairs',
            'totalCompletedAll',
            'totalAllWo',
            'totalCompletedWo',
            'totalAllPreventive',
            'totalCompletedPreventive',
            'totalCompletedFactoryJobs',
            'chartLabels',
            'chartShareData',
            'chartCompletionRate',
            'chartRepairsCount',
            'chartMttr'
        ));
    }
}
