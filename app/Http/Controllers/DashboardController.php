<?php

namespace App\Http\Controllers;

use App\Models\Machine;
use App\Models\Checklist;
use App\Models\Repair;
use App\Models\PreventiveSchedule;
use App\Models\WorkOrder;
use App\Models\SparePart;
use App\Models\User;
use App\Models\PurchaseRequisition;
use App\Services\ReliabilityCalculator;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $currentUser = auth()->user();

        // 1. Status Mesin
        $totalMachines = Machine::count();
        $runningMachines = Machine::where('status', 'running')->count();
        $breakdownMachines = Machine::where('status', 'breakdown')->count();
        $maintenanceMachines = Machine::where('status', 'maintenance')->count();

        // 2. Preventive Hari Ini & Overdue (untuk teknisi, fokus ke jadwal tugas dirinya)
        $todayPreventiveQuery = PreventiveSchedule::with(['machine', 'engineer'])
            ->whereDate('scheduled_date', Carbon::today());
        if (!$currentUser->canViewAllData()) {
            $todayPreventiveQuery->where('engineer_id', $currentUser->id);
        }
        $todayPreventive = $todayPreventiveQuery->get();
        $todayPreventiveCount = $todayPreventive->count();

        $overduePreventiveQuery = PreventiveSchedule::where(function ($q) {
            $q->where('status', 'overdue')
              ->orWhere(function ($sub) {
                  $sub->where('status', 'scheduled')->whereDate('scheduled_date', '<', Carbon::today());
              });
        });
        if (!$currentUser->canViewAllData()) {
            $overduePreventiveQuery->where('engineer_id', $currentUser->id);
        }
        $overduePreventiveCount = $overduePreventiveQuery->count();

        // 3. Checklist Belum Dikerjakan Hari Ini
        $machinesCheckedToday = Checklist::whereDate('check_date', Carbon::today())->pluck('machine_id')->unique();
        $uncheckedMachinesCount = max(0, $totalMachines - $machinesCheckedToday->count());
        $todayChecklistsCount = Checklist::whereDate('check_date', Carbon::today())
            ->when(!$currentUser->canViewAllData(), fn($q) => $q->where('user_id', $currentUser->id))
            ->count();

        // 4. Work Order (WO) Status: Open, In Progress, Closed
        $woQuery = WorkOrder::query();
        if (!$currentUser->canViewAllData()) {
            $woQuery->where(function ($q) use ($currentUser) {
                $q->where('engineer_id', $currentUser->id);
                if ($currentUser->isProjectTeam()) {
                    $q->orWhere('wo_type', 'project');
                }
            });
        }
        $woOpenCount = (clone $woQuery)->where('status', 'open')->count();
        $woInProgressCount = (clone $woQuery)->where('status', 'in_progress')->count();
        $woClosedCount = (clone $woQuery)->where('status', 'closed')->count();
        $totalWoCount = (clone $woQuery)->count();

        // 5. Corrective Active Repairs (tidak dibatasi agar laporan kerusakan selalu terlihat)
        $activeRepairsQuery = Repair::whereIn('status', ['reported', 'in_progress', 'pending_parts'])
            ->with(['machine', 'engineer'])
            ->latest('reported_at');
        $activeRepairs = (clone $activeRepairsQuery)->take(15)->get();
        $openRepairsCount = $activeRepairsQuery->count();

        // 6. Reliability Metrics & Charts (MTBF, MTTR, Downtime)
        $reliability = ReliabilityCalculator::calculateMetrics();
        $chartTrends = ReliabilityCalculator::getMonthlyTrends();

        // 7. Area Breakdown (Saponification vs Packing Line)
        $areaStats = [
            'saponification' => [
                'total' => Machine::where('production_area', 'Saponification')->count(),
                'running' => Machine::where('production_area', 'Saponification')->where('status', 'running')->count(),
                'breakdown' => Machine::where('production_area', 'Saponification')->where('status', 'breakdown')->count(),
                'maintenance' => Machine::where('production_area', 'Saponification')->where('status', 'maintenance')->count(),
            ],
            'packing' => [
                'total' => Machine::where('production_area', 'Packing Line')->count(),
                'running' => Machine::where('production_area', 'Packing Line')->where('status', 'running')->count(),
                'breakdown' => Machine::where('production_area', 'Packing Line')->where('status', 'breakdown')->count(),
                'maintenance' => Machine::where('production_area', 'Packing Line')->where('status', 'maintenance')->count(),
            ],
        ];

        // 8. Persentase Pekerjaan Engineering (Completion Rate % - Gabungan Repair + WO + Preventive)
        $engineers = User::where('is_active', true)
            ->where(function ($q) {
                $q->where('role', 'engineer')
                  ->orWhereHas('repairs')
                  ->orWhereHas('workOrders')
                  ->orWhereHas('preventiveSchedules');
            })
            ->orderBy('name', 'asc')
            ->get();

        $totalAssignedJobs = Repair::count() + PreventiveSchedule::count() + WorkOrder::count();
        $totalCompletedJobs = Repair::where('status', 'completed')->count()
            + PreventiveSchedule::where('status', 'completed')->count()
            + WorkOrder::where('status', 'closed')->count();
        $engineeringOverallRate = $totalAssignedJobs > 0 ? round(($totalCompletedJobs / $totalAssignedJobs) * 100, 1) : 100;

        $engineerRanking = $engineers->map(function ($eng) {
            $repAssigned = Repair::where('engineer_id', $eng->id)->count();
            $repCompleted = Repair::where('engineer_id', $eng->id)->where('status', 'completed')->count();
            $woAssigned = WorkOrder::where('engineer_id', $eng->id)->count();
            $woCompleted = WorkOrder::where('engineer_id', $eng->id)->where('status', 'closed')->count();
            $pmAssigned = PreventiveSchedule::where('engineer_id', $eng->id)->count();
            $pmCompleted = PreventiveSchedule::where('engineer_id', $eng->id)->where('status', 'completed')->count();

            $assigned = $repAssigned + $woAssigned + $pmAssigned;
            $completed = $repCompleted + $woCompleted + $pmCompleted;
            $rate = $assigned > 0 ? round(($completed / $assigned) * 100, 1) : 0;

            return [
                'id' => $eng->id,
                'name' => $eng->name,
                'specialization' => $eng->specialization ?: $eng->position,
                'assigned' => $assigned,
                'completed' => $completed,
                'rep_completed' => $repCompleted,
                'wo_completed' => $woCompleted,
                'pm_completed' => $pmCompleted,
                'rate' => $rate,
            ];
        })->sortByDesc('completed')->sortByDesc('rate')->values();

        // 9. Pekerjaan & Mesin yang Baru Selesai Dikerjakan (Recently Completed Jobs)
        $completedRepairsQuery = Repair::where('status', 'completed')
            ->with(['machine', 'engineer', 'verifiedBy', 'spareParts'])
            ->latest('completed_at');

        if (!$currentUser->canViewAllData()) {
            $completedRepairsQuery->where(function ($q) use ($currentUser) {
                $q->where('engineer_id', $currentUser->id)
                  ->orWhere('reported_by_id', $currentUser->id);
            });
        }

        $completedRepairs = (clone $completedRepairsQuery)->take(6)->get();
        $totalCompletedRepairs = (clone $completedRepairsQuery)->count();
        $totalResolvedDowntimeHours = round((clone $completedRepairsQuery)->sum('duration_minutes') / 60, 1);

        // Work Orders Selesai / Closed
        $completedWorkOrdersQuery = WorkOrder::where('status', 'closed')
            ->with(['machine', 'engineer'])
            ->latest('closed_at');
        if (!$currentUser->canViewAllData()) {
            $completedWorkOrdersQuery->where(function ($q) use ($currentUser) {
                $q->where('engineer_id', $currentUser->id);
                if ($currentUser->isProjectTeam()) {
                    $q->orWhere('wo_type', 'project');
                }
            });
        }
        $completedWorkOrders = (clone $completedWorkOrdersQuery)->take(4)->get();

        // 5. Purchase Requisition (PR) Metrics (5 Tahap)
        $prTotalCount = PurchaseRequisition::count();
        $prPendingCount = PurchaseRequisition::where('stage', 'pr')->count();
        $prSubmittedCount = PurchaseRequisition::where('stage', 'submitted')->count();
        $prHoldCount = PurchaseRequisition::where('stage', 'hold')->count();
        $poActiveCount = PurchaseRequisition::where('stage', 'po')->count();
        $prClosedCount = PurchaseRequisition::where('stage', 'closed')->count();

        return view('dashboard', compact(
            'totalMachines',
            'runningMachines',
            'breakdownMachines',
            'maintenanceMachines',
            'todayPreventive',
            'todayPreventiveCount',
            'overduePreventiveCount',
            'uncheckedMachinesCount',
            'todayChecklistsCount',
            'woOpenCount',
            'woInProgressCount',
            'woClosedCount',
            'totalWoCount',
            'activeRepairs',
            'openRepairsCount',
            'completedRepairs',
            'totalCompletedRepairs',
            'totalResolvedDowntimeHours',
            'completedWorkOrders',
            'reliability',
            'chartTrends',
            'areaStats',
            'engineeringOverallRate',
            'engineerRanking',
            'prTotalCount',
            'prPendingCount',
            'prSubmittedCount',
            'prHoldCount',
            'poActiveCount',
            'prClosedCount'
        ));
    }
}
