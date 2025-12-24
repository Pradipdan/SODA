<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Transaction extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'party_id',
        'transaction_type',
        'amount',
        'balance_after',
        'description',
        'reference_id',
        'created_by',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'balance_after' => 'decimal:2',
    ];

    /**
     * Get the party that owns the transaction.
     */
    public function party()
    {
        return $this->belongsTo(Party::class);
    }

    /**
     * Get the user who created the transaction.
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the ledger entry for this transaction.
     */
    public function ledgerEntry()
    {
        return $this->hasOne(LedgerEntry::class);
    }
}
