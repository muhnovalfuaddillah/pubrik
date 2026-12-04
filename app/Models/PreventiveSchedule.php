<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PreventiveSchedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'machine_id',
        'engineer_id',
        'title',
        'frequency',
        'scheduled_date',
        'status',
        'completed_at',
        'completion_notes',
        'photo_evidence',
        'photo_before',
        'photo_after',
        'checklist_items',
        'parts_replaced',
    ];

    protected $casts = [
        'scheduled_date' => 'date',
        'completed_at' => 'datetime',
        'checklist_items' => 'array',
    ];

    public function machine()
    {
        return $this->belongsTo(Machine::class);
    }

    public function engineer()
    {
        return $this->belongsTo(User::class, 'engineer_id');
    }

    public function getFrequencyLabelAttribute(): string
    {
        return match ($this->frequency) {
            'daily' => 'Harian',
            'weekly' => 'Mingguan',
            'monthly' => 'Bulanan',
            'quarterly' => '3 Bulanan',
            'semi_annual' => '6 Bulanan',
            'yearly' => 'Tahunan',
            default => ucfirst($this->frequency),
        };
    }

    public function getStatusBadgeAttribute(): array
    {
        $bg = match ($this->status) {
            'completed' => 'bg-emerald-100 text-emerald-800 border-emerald-300',
            'scheduled' => 'bg-blue-100 text-blue-800 border-blue-300',
            'overdue' => 'bg-rose-100 text-rose-800 border-rose-300',
            'in_progress' => 'bg-amber-100 text-amber-800 border-amber-300',
            default => 'bg-slate-100 text-slate-800 border-slate-300',
        };
        $label = match ($this->status) {
            'completed' => 'Selesai (Closed)',
            'scheduled' => 'Terjadwal (Scheduled)',
            'overdue' => 'Terlewat (Overdue)',
            'in_progress' => 'In Progress',
            default => ucfirst($this->status),
        };
        return ['bg' => $bg, 'class' => $bg, 'label' => $label];
    }
}
