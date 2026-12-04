<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SparePart extends Model
{
    use HasFactory;

    protected $fillable = [
        'repair_id',
        'machine_id',
        'user_id',
        'part_name',
        'part_code',
        'quantity',
        'unit',
        'cost',
        'replaced_date',
        'notes',
    ];

    protected $casts = [
        'replaced_date' => 'date',
        'cost' => 'decimal:2',
        'quantity' => 'decimal:2',
    ];

    public function repair()
    {
        return $this->belongsTo(Repair::class);
    }

    public function machine()
    {
        return $this->belongsTo(Machine::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
