<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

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
        // Tahap 2: PO
        'po_number',
        'po_photo',
        'po_date',
        'vendor_name',
        'actual_cost',
        'po_notes',
        'po_user_id',
        // Tahap 3: Close Order
        'close_photo',
        'closed_date',
        'received_by',
        'close_notes',
        'closed_user_id',
    ];

    protected $casts = [
        'pr_date' => 'date',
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

    // Helpers
    public function getStageLabelAttribute(): string
    {
        return match ($this->stage) {
            'pr' => 'Tahap 1: PR (Pengajuan)',
            'po' => 'Tahap 2: PO (Terbit)',
            'closed' => 'Tahap 3: Close Order (Selesai)',
            default => 'Tahap 1: PR',
        };
    }

    public function getStageEnAttribute(): string
    {
        return match ($this->stage) {
            'pr' => 'Stage 1: PR (Requisition)',
            'po' => 'Stage 2: PO (Issued)',
            'closed' => 'Stage 3: Close Order (Completed)',
            default => 'Stage 1: PR',
        };
    }

    public function getProgressPercentAttribute(): int
    {
        return match ($this->stage) {
            'pr' => 33,
            'po' => 66,
            'closed' => 100,
            default => 33,
        };
    }

    public function getStageBadgeClassAttribute(): string
    {
        return match ($this->stage) {
            'pr' => 'bg-amber-500/10 text-amber-500 border border-amber-500/20',
            'po' => 'bg-blue-500/10 text-blue-400 border border-blue-500/20',
            'closed' => 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20',
            default => 'bg-slate-500/10 text-slate-400 border border-slate-500/20',
        };
    }

    public function getPrPhotoUrlAttribute(): ?string
    {
        if (!$this->pr_photo) return null;
        if (str_starts_with($this->pr_photo, 'http')) return $this->pr_photo;
        return route('media.show', ['path' => ltrim($this->pr_photo, '/')]);
    }

    public function getPoPhotoUrlAttribute(): ?string
    {
        if (!$this->po_photo) return null;
        if (str_starts_with($this->po_photo, 'http')) return $this->po_photo;
        return route('media.show', ['path' => ltrim($this->po_photo, '/')]);
    }

    public function getClosePhotoUrlAttribute(): ?string
    {
        if (!$this->close_photo) return null;
        if (str_starts_with($this->close_photo, 'http')) return $this->close_photo;
        return route('media.show', ['path' => ltrim($this->close_photo, '/')]);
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
