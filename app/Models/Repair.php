<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Repair extends Model
{
    use HasFactory;

    protected $fillable = [
        'ticket_number',
        'machine_id',
        'reported_by_id',
        'engineer_id',
        'type',
        'damage_type',
        'title',
        'problem_description',
        'root_cause',
        'action_taken',
        'priority',
        'damage_severity',
        'status',
        'reported_at',
        'started_at',
        'completed_at',
        'duration_minutes',
        'downtime_hours',
        'photo_before',
        'photo_after',
        'verified_by_id',
        'verified_at',
        'verification_notes',
        'rating_score',
        'notes',
    ];

    protected $casts = [
        'reported_at' => 'datetime',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
        'verified_at' => 'datetime',
        'downtime_hours' => 'decimal:2',
    ];

    public function machine()
    {
        return $this->belongsTo(Machine::class);
    }

    public function engineer()
    {
        return $this->belongsTo(User::class, 'engineer_id');
    }

    public function reportedBy()
    {
        return $this->belongsTo(User::class, 'reported_by_id');
    }

    public function verifiedBy()
    {
        return $this->belongsTo(User::class, 'verified_by_id');
    }

    public function spareParts()
    {
        return $this->hasMany(SparePart::class);
    }

    public function getPriorityBadgeAttribute(): array
    {
        $bg = match ($this->priority) {
            'urgent' => 'bg-rose-100 text-rose-800 border-rose-300',
            'high' => 'bg-orange-100 text-orange-800 border-orange-300',
            'medium' => 'bg-amber-100 text-amber-800 border-amber-300',
            'low' => 'bg-blue-100 text-blue-800 border-blue-300',
            default => 'bg-slate-100 text-slate-800 border-slate-300',
        };
        $label = match ($this->priority) {
            'urgent' => 'Urgent / Emergency',
            'high' => 'High',
            'medium' => 'Medium',
            'low' => 'Low',
            default => ucfirst($this->priority ?? 'Normal'),
        };
        return ['bg' => $bg, 'class' => $bg, 'label' => $label];
    }

    public function getStatusBadgeAttribute(): array
    {
        $bg = match ($this->status) {
            'completed' => 'bg-emerald-100 text-emerald-800 border-emerald-300',
            'in_progress' => 'bg-blue-100 text-blue-800 border-blue-300',
            'pending_parts' => 'bg-amber-100 text-amber-800 border-amber-300',
            'reported' => 'bg-rose-100 text-rose-800 border-rose-300',
            default => 'bg-slate-100 text-slate-800 border-slate-300',
        };
        $label = match ($this->status) {
            'completed' => 'Closed (Selesai)',
            'in_progress' => 'In Progress (Dalam Perbaikan)',
            'pending_parts' => 'Pending Sparepart',
            'reported' => 'Open (Laporan Baru)',
            default => ucfirst($this->status ?? 'Open'),
        };
        return ['bg' => $bg, 'class' => $bg, 'label' => $label];
    }

    public function getSeverityBadgeAttribute(): array
    {
        $bg = match ($this->damage_severity) {
            'Berat' => 'bg-rose-100 text-rose-800 border-rose-300',
            'Sedang' => 'bg-amber-100 text-amber-800 border-amber-300',
            'Ringan' => 'bg-emerald-100 text-emerald-800 border-emerald-300',
            default => 'bg-slate-100 text-slate-800 border-slate-300',
        };
        return ['bg' => $bg, 'class' => $bg, 'label' => $this->damage_severity ?? 'Normal'];
    }

    /**
     * Generate nomor tiket unik (tidak pernah bentrok meskipun ada tiket yang dihapus).
     */
    public static function generateTicketNumber(string $prefix = 'CR'): string
    {
        $year = date('Y');
        $fullPrefix = "{$prefix}-{$year}-";
        $latest = static::where('ticket_number', 'LIKE', "{$fullPrefix}%")
            ->orderBy('id', 'desc')
            ->first();

        $nextNum = 1;
        if ($latest && preg_match('/(\d+)$/', $latest->ticket_number, $m)) {
            $nextNum = (int) $m[1] + 1;
        }
        $nextNum = max($nextNum, (static::max('id') ?? 0) + 1);

        $candidate = $fullPrefix . sprintf('%04d', $nextNum);
        while (static::where('ticket_number', $candidate)->exists()) {
            $nextNum++;
            $candidate = $fullPrefix . sprintf('%04d', $nextNum);
        }

        return $candidate;
    }
}
