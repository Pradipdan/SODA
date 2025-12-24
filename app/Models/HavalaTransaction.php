<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class HavalaTransaction extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'party_id',
        'havala_party_id',
        'amount',
        'remark',
        'transaction_type',
        'is_frozen',
        'frozen_at',
        'created_by',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'is_frozen' => 'boolean',
        'frozen_at' => 'datetime',
    ];

    /**
     * Get the party that owns the havala transaction.
     */
    public function party()
    {
        return $this->belongsTo(Party::class);
    }

    /**
     * Get the havala party (recipient/sender).
     */
    public function havalaParty()
    {
        return $this->belongsTo(Party::class, 'havala_party_id');
    }

    /**
     * Get the user who created the transaction.
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Freeze this transaction.
     */
    public function freeze()
    {
        $this->is_frozen = true;
        $this->frozen_at = now();
        $this->save();
    }

    /**
     * Unfreeze this transaction.
     */
    public function unfreeze()
    {
        $this->is_frozen = false;
        $this->frozen_at = null;
        $this->save();
    }
}
