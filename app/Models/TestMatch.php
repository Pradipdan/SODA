<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TestMatch extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'nation_a',
        'nation_b',
        'nation_c',
        'match_date',
        'result',
        'remarks',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'match_date' => 'date',
    ];

    /**
     * Get the user who created the match.
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the user who last updated the match.
     */
    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * Get all sessions for this match.
     */
    public function sessions()
    {
        return $this->morphMany(MatchSession::class, 'match');
    }
}
