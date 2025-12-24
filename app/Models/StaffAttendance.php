<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class StaffAttendance extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'mobile_number',
        'in_time',
        'out_time',
        'duration',
        'staff_name',
        'created_by',
        'branch_id',
        'payment_mode',
        'amount',
    ];

    protected $casts = [
        'in_time' => 'datetime:H:i',
        'out_time' => 'datetime:H:i',
        'amount' => 'decimal:2',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }
}
