<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HavalaTransaction;
use App\Models\Party;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class HavalaAccountController extends Controller
{
    /**
     * Display a listing of havala transactions.
     */
    public function index()
    {
        $transactions = HavalaTransaction::with(['party', 'havalaParty', 'creator'])
            ->orderBy('created_at', 'desc')
            ->get();
        
        $parties = Party::orderBy('party_name')->get();
        
        // Calculate balance summary
        $openingBalance = 0; // This should be calculated based on business logic
        $transactionAmount = $transactions->sum('amount');
        $closingBalance = $openingBalance + $transactionAmount;

        return view('content.reports.havala-account', compact('transactions', 'parties', 'openingBalance', 'transactionAmount', 'closingBalance'));
    }

    /**
     * Store a manual havala transaction.
     */
    public function createManual(Request $request)
    {
        $validated = $request->validate([
            'party_id' => 'required|exists:parties,id',
            'havala_party_id' => 'required|exists:parties,id',
            'amount' => 'required|numeric|min:0',
            'remark' => 'nullable|string',
        ]);

        $validated['transaction_type'] = 'manual';
        $validated['created_by'] = Auth::id();

        $transaction = HavalaTransaction::create($validated);

        // Create corresponding ledger entries
        $this->createLedgerEntries($transaction);

        return redirect()->route('havala-account.index')
            ->with('success', 'Manual Havala transaction created successfully.');
    }

    /**
     * Store an auto havala transaction.
     */
    public function createAuto(Request $request)
    {
        $validated = $request->validate([
            'party_id' => 'required|exists:parties,id',
            'havala_party_id' => 'required|exists:parties,id',
            'amount' => 'required|numeric|min:0',
            'remark' => 'nullable|string',
        ]);

        $validated['transaction_type'] = 'auto';
        $validated['created_by'] = Auth::id();

        $transaction = HavalaTransaction::create($validated);

        // Create corresponding ledger entries
        $this->createLedgerEntries($transaction);

        return redirect()->route('havala-account.index')
            ->with('success', 'Auto Havala transaction created successfully.');
    }

    /**
     * Freeze a havala transaction.
     */
    public function freeze($id)
    {
        $transaction = HavalaTransaction::findOrFail($id);
        $transaction->freeze();

        return redirect()->route('havala-account.index')
            ->with('success', 'Transaction frozen successfully.');
    }

    /**
     * Download havala report.
     */
    public function downloadReport()
    {
        // TODO: Implement PDF/Excel export
        return redirect()->route('havala-account.index')
            ->with('info', 'Download feature coming soon.');
    }

    /**
     * Create ledger entries for havala transaction.
     */
    private function createLedgerEntries($transaction)
    {
        // Debit from party
        \App\Models\LedgerEntry::create([
            'party_id' => $transaction->party_id,
            'transaction_id' => null,
            'entry_type' => 'debit',
            'debit' => $transaction->amount,
            'credit' => 0,
            'balance' => 0, // Calculate based on previous balance
            'entry_date' => now(),
            'narration' => 'Havala to ' . $transaction->havalaParty->party_name,
        ]);

        // Credit to havala party
        \App\Models\LedgerEntry::create([
            'party_id' => $transaction->havala_party_id,
            'transaction_id' => null,
            'entry_type' => 'credit',
            'debit' => 0,
            'credit' => $transaction->amount,
            'balance' => 0, // Calculate based on previous balance
            'entry_date' => now(),
            'narration' => 'Havala from ' . $transaction->party->party_name,
        ]);
    }
}
