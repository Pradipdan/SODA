<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Party;
use Illuminate\Http\Request;

class TrialBalanceController extends Controller
{
    /**
     * Display the trial balance report.
     */
    public function index(Request $request)
    {
        $isAllTally = $request->get('is_all_tally', false);

        $parties = Party::with('transactions')->get()->map(function ($party) {
            $party->calculateBalance();
            return $party;
        });

        // Separate debit and credit balances
        $debitParties = $parties->filter(function ($party) {
            return $party->current_balance < 0;
        });

        $creditParties = $parties->filter(function ($party) {
            return $party->current_balance > 0;
        });

        // Filter for tally if requested
        if ($isAllTally) {
            $debitParties = $debitParties->filter(function ($party) {
                return abs($party->current_balance) > 0.01; // Ignore small differences
            });
            $creditParties = $creditParties->filter(function ($party) {
                return abs($party->current_balance) > 0.01;
            });
        }

        $totalDebit = $debitParties->sum(function ($party) {
            return abs($party->current_balance);
        });

        $totalCredit = $creditParties->sum('current_balance');

        return view('content.reports.trial-balance', compact('debitParties', 'creditParties', 'totalDebit', 'totalCredit', 'isAllTally'));
    }

    /**
     * Download trial balance report.
     */
    public function downloadReport()
    {
        // TODO: Implement PDF/Excel export
        return redirect()->route('trial-balance.index')
            ->with('info', 'Download feature coming soon.');
    }
}
