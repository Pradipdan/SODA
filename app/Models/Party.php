<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Party extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'party_code',
        'party_name',
        'phone',
        'city',
        'opening_balance',
        'current_balance',
        'total_debit',
        'total_credit',
        'party_test_comm',
        'th_party_test_comm',
        'is_view_in_general',
        'status',
    ];

    protected $casts = [
        'opening_balance' => 'decimal:2',
        'current_balance' => 'decimal:2',
        'total_debit' => 'decimal:2',
        'total_credit' => 'decimal:2',
    ];

    /**
     * Get all transactions for this party.
     */
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    /**
     * Get all ledger entries for this party.
     */
    public function ledgerEntries()
    {
        return $this->hasMany(LedgerEntry::class);
    }

    /**
     * Calculate and update the current balance.
     */
    public function calculateBalance()
    {
        $totalDebit = $this->transactions()->where('transaction_type', 'debit')->sum('amount');
        $totalCredit = $this->transactions()->where('transaction_type', 'credit')->sum('amount');
        
        $this->total_debit = $totalDebit;
        $this->total_credit = $totalCredit;
        $this->current_balance = $this->opening_balance + $totalCredit - $totalDebit;
        
        $this->save();
        
        return $this->current_balance;
    }

    /**
     * Get the balance as of a specific date.
     */
    public function getBalanceAsOf($date)
    {
        $totalDebit = $this->transactions()
            ->where('transaction_type', 'debit')
            ->whereDate('created_at', '<=', $date)
            ->sum('amount');
            
        $totalCredit = $this->transactions()
            ->where('transaction_type', 'credit')
            ->whereDate('created_at', '<=', $date)
            ->sum('amount');
        
        return $this->opening_balance + $totalCredit - $totalDebit;
    }
}
