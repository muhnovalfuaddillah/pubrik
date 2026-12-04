<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Machine extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'machine_number',
        'location',
        'production_area',
        'brand_type',
        'serial_number',
        'identity_specs',
        'status',
        'operating_hours',
        'qr_token',
        'photo',
    ];

    public function checklists()
    {
        return $this->hasMany(Checklist::class)->latest('check_date');
    }

    public function repairs()
    {
        return $this->hasMany(Repair::class)->latest('reported_at');
    }

    public function spareParts()
    {
        return $this->hasMany(SparePart::class)->latest('replaced_date');
    }

    public function preventiveSchedules()
    {
        return $this->hasMany(PreventiveSchedule::class)->orderBy('scheduled_date', 'asc');
    }

    public function workOrders()
    {
        return $this->hasMany(WorkOrder::class)->latest('created_at');
    }

    // Otomatisasi Perhitungan Keandalan (Reliability Metrics)
    public function getTotalBreakdownsAttribute(): int
    {
        return $this->repairs()->count();
    }

    public function getTotalDowntimeHoursAttribute(): float
    {
        $minutes = $this->repairs()->whereNotNull('duration_minutes')->sum('duration_minutes');
        return round($minutes / 60, 2);
    }

    public function getMttrHoursAttribute(): float
    {
        $count = $this->total_breakdowns;
        if ($count === 0) return 0;
        return round($this->total_downtime_hours / $count, 2);
    }

    public function getMtbfHoursAttribute(): float
    {
        $count = $this->total_breakdowns;
        $operating = $this->operating_hours > 0 ? $this->operating_hours : 720;
        $uptime = max(0, $operating - $this->total_downtime_hours);
        if ($count === 0) return $operating;
        return round($uptime / $count, 2);
    }

    public function getStatusBadgeAttribute(): array
    {
        $bg = match ($this->status) {
            'running' => 'bg-emerald-100 text-emerald-800 border-emerald-300',
            'maintenance' => 'bg-amber-100 text-amber-800 border-amber-300',
            'breakdown' => 'bg-rose-100 text-rose-800 border-rose-300',
            'standby' => 'bg-sky-100 text-sky-800 border-sky-300',
            default => 'bg-slate-100 text-slate-800 border-slate-300',
        };
        $label = match ($this->status) {
            'running' => 'Normal (Running)',
            'maintenance' => 'Maintenance / Servis',
            'breakdown' => 'Breakdown (Rusak)',
            'standby' => 'Standby',
            default => ucfirst($this->status),
        };
        return ['bg' => $bg, 'class' => $bg, 'label' => $label];
    }
}
