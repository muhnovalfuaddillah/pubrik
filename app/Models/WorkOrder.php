<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WorkOrder extends Model
{
    use HasFactory;

    protected $fillable = [
        'wo_number',
        'wo_type',
        'title',
        'description',
        'machine_id',
        'production_area',
        'engineer_id',
        'target_date',
        'progress_percentage',
        'status',
        'started_at',
        'closed_at',
        'checklist_tasks',
        'documentation_photo',
        'notes',
    ];

    protected $casts = [
        'target_date' => 'date',
        'started_at' => 'datetime',
        'closed_at' => 'datetime',
        'checklist_tasks' => 'array',
    ];

    public function machine()
    {
        return $this->belongsTo(Machine::class);
    }

    public function engineer()
    {
        return $this->belongsTo(User::class, 'engineer_id');
    }

    public function getStatusBadgeAttribute(): array
    {
        $bg = match ($this->status) {
            'closed' => 'bg-emerald-100 text-emerald-800 border-emerald-300',
            'in_progress' => 'bg-blue-100 text-blue-800 border-blue-300',
            'open' => 'bg-amber-100 text-amber-800 border-amber-300',
            default => 'bg-slate-100 text-slate-800 border-slate-300',
        };
        $label = match ($this->status) {
            'closed' => 'Closed / Selesai',
            'in_progress' => 'In Progress',
            'open' => 'Open / Baru',
            default => ucfirst($this->status),
        };
        return ['bg' => $bg, 'class' => $bg, 'label' => $label];
    }

    public function getTypeBadgeAttribute(): array
    {
        $bg = match ($this->wo_type) {
            'pm' => 'bg-purple-100 text-purple-800',
            'project' => 'bg-sky-100 text-sky-800',
            default => 'bg-slate-100 text-slate-800',
        };
        $label = match ($this->wo_type) {
            'pm' => 'WO Preventive (PM)',
            'project' => 'WO Project Engineering',
            default => strtoupper($this->wo_type),
        };
        return ['bg' => $bg, 'class' => $bg, 'label' => $label];
    }
}
