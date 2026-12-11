<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchaseRequisition extends Model
{
    use HasFactory;

    protected $table = 'purchase_requisitions';

    protected $fillable = [
        'pr_number',
        'title',
        'description',
        'plant',
        'machine_id',
        'user_id',
        'stage',
        // Tahap 1: PR
        'pr_photo',
        'pr_date',
        'estimated_cost',
        'pr_notes',
        // Tahap 2: Diajukan
        'submitted_date',
        'submitted_by',
        'submitted_photo',
        'submitted_notes',
        'submitted_user_id',
        // Tahap 3: Hold
        'hold_date',
        'hold_reason',
        'hold_photo',
        'hold_user_id',
        // Tahap 4: PO
        'po_number',
        'po_photo',
        'po_date',
        'vendor_name',
        'actual_cost',
        'po_notes',
        'po_user_id',
        // Tahap 5: Close Order / Barang Datang
        'close_photo',
        'closed_date',
        'received_by',
        'close_notes',
        'closed_user_id',
    ];

    protected $casts = [
        'pr_date' => 'date',
        'submitted_date' => 'date',
        'hold_date' => 'date',
        'po_date' => 'date',
        'closed_date' => 'date',
        'estimated_cost' => 'decimal:2',
        'actual_cost' => 'decimal:2',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function submittedUser()
    {
        return $this->belongsTo(User::class, 'submitted_user_id');
    }

    public function holdUser()
    {
        return $this->belongsTo(User::class, 'hold_user_id');
    }

    public function poUser()
    {
        return $this->belongsTo(User::class, 'po_user_id');
    }

    public function closedUser()
    {
        return $this->belongsTo(User::class, 'closed_user_id');
    }

    public function machine()
    {
        return $this->belongsTo(Machine::class, 'machine_id');
    }

    // 5 Stages Definition
    public static function stages(): array
    {
        return [
            'pr' => '1. PR',
            'submitted' => '2. Diajukan',
            'hold' => '3. Hold',
            'po' => '4. PO',
            'closed' => '5. Close Order / Barang Datang',
        ];
    }

    // Helpers
    public function getStageLabelAttribute(): string
    {
        return match ($this->stage) {
            'pr' => 'Tahap 1: PR',
            'submitted' => 'Tahap 2: Diajukan',
            'hold' => 'Tahap 3: Hold',
            'po' => 'Tahap 4: PO',
            'closed' => 'Tahap 5: Close Order / Barang Datang',
            default => 'Tahap 1: PR',
        };
    }

    public function getStageEnAttribute(): string
    {
        return match ($this->stage) {
            'pr' => 'Stage 1: PR',
            'submitted' => 'Stage 2: Submitted',
            'hold' => 'Stage 3: Hold',
            'po' => 'Stage 4: PO',
            'closed' => 'Stage 5: Close Order / Goods Arrived',
            default => 'Stage 1: PR',
        };
    }

    public function getProgressPercentAttribute(): int
    {
        return match ($this->stage) {
            'pr' => 20,
            'submitted' => 40,
            'hold' => 60,
            'po' => 80,
            'closed' => 100,
            default => 20,
        };
    }

    public function getStageBadgeClassAttribute(): string
    {
        return match ($this->stage) {
            'pr' => 'bg-amber-500/10 text-amber-600 border border-amber-500/25',
            'submitted' => 'bg-sky-500/10 text-sky-600 border border-sky-500/25',
            'hold' => 'bg-rose-500/10 text-rose-600 border border-rose-500/25',
            'po' => 'bg-blue-500/10 text-blue-600 border border-blue-500/25',
            'closed' => 'bg-emerald-500/10 text-emerald-600 border border-emerald-500/25',
            default => 'bg-slate-500/10 text-slate-600 border border-slate-500/25',
        };
    }

    protected function resolveMediaUrl(?string $path): ?string
    {
        if (!$path) return null;
        if (str_starts_with($path, 'http')) return $path;
        return route('media.show', ['path' => ltrim($path, '/')]);
    }

    public function getPrPhotoUrlAttribute(): ?string
    {
        return $this->resolveMediaUrl($this->pr_photo);
    }

    public function getSubmittedPhotoUrlAttribute(): ?string
    {
        return $this->resolveMediaUrl($this->submitted_photo);
    }

    public function getHoldPhotoUrlAttribute(): ?string
    {
        return $this->resolveMediaUrl($this->hold_photo);
    }

    public function getPoPhotoUrlAttribute(): ?string
    {
        return $this->resolveMediaUrl($this->po_photo);
    }

    public function getClosePhotoUrlAttribute(): ?string
    {
        return $this->resolveMediaUrl($this->close_photo);
    }

    public static function generatePrNumber(): string
    {
        $year = date('Y');
        $prefix = "PR-{$year}-";
        $latest = static::where('pr_number', 'LIKE', "{$prefix}%")
            ->orderBy('id', 'desc')
            ->first();

        if ($latest) {
            $num = (int) substr($latest->pr_number, strlen($prefix));
            $next = str_pad($num + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $next = '0001';
        }

        return $prefix . $next;
    }
}
