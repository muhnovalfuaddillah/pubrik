<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Checklist extends Model
{
    use HasFactory;

    protected $fillable = [
        'machine_id',
        'user_id',
        'period_type',
        'check_date',
        'check_time',
        'shift',
        'overall_status',
        'completion_percentage',
        'notes',
        'photo_evidence',
        'items_summary',
    ];

    protected $casts = [
        'check_date' => 'date',
        'items_summary' => 'array',
        'completion_percentage' => 'integer',
    ];

    public function machine()
    {
        return $this->belongsTo(Machine::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getPeriodLabelAttribute(): string
    {
        return match ($this->period_type) {
            'daily' => 'Harian',
            'monthly' => 'Bulanan',
            'yearly' => 'Tahunan',
            default => ucfirst($this->period_type),
        };
    }

    public function getStatusBadgeAttribute(): array
    {
        $bg = match ($this->overall_status) {
            'normal', 'good' => 'bg-emerald-100 text-emerald-800 border-emerald-300',
            'warning' => 'bg-amber-100 text-amber-800 border-amber-300',
            'critical' => 'bg-rose-100 text-rose-800 border-rose-300',
            default => 'bg-slate-100 text-slate-800 border-slate-300',
        };
        $label = match ($this->overall_status) {
            'normal', 'good' => 'Kondisi Normal (OK)',
            'warning' => 'Warning (Perhatian)',
            'critical' => 'Critical (Rusak / NG)',
            default => ucfirst($this->overall_status ?? 'OK'),
        };
        return ['bg' => $bg, 'class' => $bg, 'label' => $label];
    }

    public function getReportStatusAttribute(): array
    {
        return match (strtolower((string) $this->overall_status)) {
            'normal', 'good', 'ok' => [
                'label' => 'OK',
                'text_class' => 'text-emerald-700',
                'badge_class' => 'bg-emerald-100 text-emerald-800',
            ],
            'warning' => [
                'label' => 'Warning',
                'text_class' => 'text-amber-700',
                'badge_class' => 'bg-amber-100 text-amber-800',
            ],
            default => [
                'label' => 'NG',
                'text_class' => 'text-rose-700',
                'badge_class' => 'bg-rose-100 text-rose-800',
            ],
        };
    }

    public function getPeriodBadgeAttribute(): array
    {
        $bg = match ($this->period_type) {
            'daily' => 'bg-emerald-100 text-emerald-800',
            'monthly' => 'bg-blue-100 text-blue-800',
            'yearly' => 'bg-purple-100 text-purple-800',
            default => 'bg-slate-100 text-slate-800',
        };
        return ['bg' => $bg, 'class' => $bg, 'label' => $this->period_label];
    }

    public static function getShiftSchedules(): array
    {
        return [
            'Shift 1' => [
                'name' => 'Shift 1',
                'time' => '06.00 - 14.00',
                'label' => 'Shift 1 (06.00 - 14.00)',
                'period_name' => 'Pagi',
                'badge' => 'bg-amber-100 text-amber-900 border-amber-300',
            ],
            'Shift 2' => [
                'name' => 'Shift 2',
                'time' => '14.00 - 22.00',
                'label' => 'Shift 2 (14.00 - 22.00)',
                'period_name' => 'Siang / Sore',
                'badge' => 'bg-blue-100 text-blue-900 border-blue-300',
            ],
            'Shift 3' => [
                'name' => 'Shift 3',
                'time' => '22.00 - 06.00',
                'label' => 'Shift 3 (22.00 - 06.00)',
                'period_name' => 'Malam',
                'badge' => 'bg-indigo-100 text-indigo-900 border-indigo-300',
            ],
        ];
    }

    public static function getCurrentShift(): string
    {
        $hour = (int)date('G');
        if ($hour >= 6 && $hour < 14) {
            return 'Shift 1 (06.00 - 14.00)';
        } elseif ($hour >= 14 && $hour < 22) {
            return 'Shift 2 (14.00 - 22.00)';
        } else {
            return 'Shift 3 (22.00 - 06.00)';
        }
    }
}
