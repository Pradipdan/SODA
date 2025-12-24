<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LedgerEntry extends Model
{
    use HasFactory;

    protected $fillable = [
        'party_id',
        'transaction_id',
        'entry_type',
        'debit',
        'credit',
        'balance',
        'entry_date',
        'narration',
    ];

    protected $casts = [
        'debit' => 'decimal:2',
        'credit' => 'decimal:2',
        'balance' => 'decimal:2',
        'entry_date' => 'date',
    ];

    /**
     * Get the party that owns the ledger entry.
     */
    public function party()
    {
        return $this->belongsTo(Party::class);
    }

    /**
     * Get the transaction associated with this ledger entry.
     */
    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }
}
