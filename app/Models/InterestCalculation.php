<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InterestCalculation extends Model
{
    use HasFactory;

    protected $fillable = [
        'party_id',
        'start_date',
        'end_date',
        'interest_type',
        'principal',
        'rate',
        'days',
        'interest_amount',
        'day_wise_breakdown',
        'created_by',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'principal' => 'decimal:2',
        'rate' => 'decimal:2',
        'interest_amount' => 'decimal:2',
        'day_wise_breakdown' => 'array',
    ];

    /**
     * Get the party for this calculation.
     */
    public function party()
    {
        return $this->belongsTo(Party::class);
    }

    /**
     * Get the user who created the calculation.
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Calculate simple interest.
     */
    public static function calculateSimpleInterest($principal, $rate, $days)
    {
        return ($principal * $rate * $days) / (100 * 365);
    }
}
