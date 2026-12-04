<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'role',
        'is_active',
        'specialization',
        'assigned_area',
        'position',
        'phone',
        'last_login_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
            'is_active' => 'boolean',
            'password' => 'hashed',
        ];
    }

    public function checklists()
    {
        return $this->hasMany(Checklist::class);
    }

    public function repairs()
    {
        return $this->hasMany(Repair::class, 'engineer_id');
    }

    public function verifiedRepairs()
    {
        return $this->hasMany(Repair::class, 'verified_by_id');
    }

    public function reportedRepairs()
    {
        return $this->hasMany(Repair::class, 'reported_by_id');
    }

    public function spareParts()
    {
        return $this->hasMany(SparePart::class);
    }

    public function preventiveSchedules()
    {
        return $this->hasMany(PreventiveSchedule::class, 'engineer_id');
    }

    public function workOrders()
    {
        return $this->hasMany(WorkOrder::class, 'engineer_id');
    }

    public function activityLogs()
    {
        return $this->hasMany(ActivityLog::class);
    }

    public function isEngineer(): bool
    {
        return in_array($this->role, ['engineer', 'admin', 'supervisor', 'owner', 'gm', 'manager_saponification', 'mgr_saponification', 'manager_packing', 'mgr_packing']);
    }

    public function isOwner(): bool
    {
        return $this->role === 'owner';
    }

    public function isGm(): bool
    {
        return $this->role === 'gm';
    }

    public function isManagerSaponification(): bool
    {
        return in_array($this->role, ['manager_saponification', 'mgr_saponification']);
    }

    public function isManagerPacking(): bool
    {
        return in_array($this->role, ['manager_packing', 'mgr_packing']);
    }

    public function isManager(): bool
    {
        return in_array($this->role, ['manager_saponification', 'mgr_saponification', 'manager_packing', 'mgr_packing']);
    }

    public function isAdmin(): bool
    {
        return in_array($this->role, ['admin', 'owner', 'gm']);
    }

    public function isSupervisor(): bool
    {
        return in_array($this->role, ['supervisor', 'manager_saponification', 'mgr_saponification', 'manager_packing', 'mgr_packing']);
    }

    public function canViewAllData(): bool
    {
        return in_array($this->role, ['owner', 'gm', 'admin', 'supervisor', 'manager_saponification', 'mgr_saponification', 'manager_packing', 'mgr_packing']);
    }

    public function canDeleteData(): bool
    {
        return in_array($this->role, ['owner', 'gm', 'admin']);
    }

    public function getRoleLabelAttribute(): string
    {
        return match($this->role) {
            'owner' => 'Owner PT. Canada Green Gate',
            'gm' => 'GM General Manager',
            'manager_saponification', 'mgr_saponification' => 'Manager Saponification',
            'manager_packing', 'mgr_packing' => 'Manager Packing',
            'supervisor' => 'Supervisor Maintenance',
            'admin' => 'Administrator',
            'engineer' => 'Engineer (Teknisi)',
            'operator' => 'Operator Produksi',
            default => ucfirst(str_replace('_', ' ', $this->role)),
        };
    }

    public function getRoleBadgeClassAttribute(): string
    {
        return match($this->role) {
            'owner' => 'bg-purple-100 text-purple-900 border border-purple-300 font-black',
            'gm' => 'bg-indigo-100 text-indigo-900 border border-indigo-300 font-black',
            'manager_saponification', 'mgr_saponification' => 'bg-cyan-100 text-cyan-900 border border-cyan-300 font-extrabold',
            'manager_packing', 'mgr_packing' => 'bg-blue-100 text-blue-900 border border-blue-300 font-extrabold',
            'supervisor' => 'bg-emerald-100 text-emerald-900 border border-emerald-300 font-bold',
            'admin' => 'bg-rose-100 text-rose-900 border border-rose-300 font-bold',
            default => 'bg-slate-100 text-slate-800 border border-slate-300 font-bold',
        };
    }

    public function isProjectTeam(): bool
    {
        return $this->assigned_area === 'Tim Project' || $this->username === 'project';
    }

    /**
     * Daftar personel engineering/teknisi aktif untuk dropdown penugasan & pelaporan.
     */
    public static function engineeringPersonnel()
    {
        return static::where('is_active', true)
            ->whereIn('role', [
                'engineer',
                'supervisor',
                'admin',
                'manager_saponification',
                'mgr_saponification',
                'manager_packing',
                'mgr_packing',
            ])
            ->orderByRaw("CASE WHEN role = 'engineer' THEN 0 WHEN role = 'supervisor' THEN 1 ELSE 2 END")
            ->orderBy('name', 'asc')
            ->get();
    }
}
