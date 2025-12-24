<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MatchSession extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'nation',
        'overs',
        'match_id',
        'match_type',
        'remarks',
        'created_by',
        'updated_by',
    ];

    /**
     * Get the parent match model (OneDay or Test).
     */
    public function match()
    {
        return $this->morphTo();
    }

    /**
     * Get the user who created the session.
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the user who last updated the session.
     */
    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
