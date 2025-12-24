<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Party;
use App\Models\LedgerEntry;
use Illuminate\Http\Request;

class LedgerAccountController extends Controller
{
    /**
     * Display the ledger account form and report.
     */
    public function index(Request $request)
    {
        $parties = Party::orderBy('party_name')->get();
        $ledgerEntries = null;
        $party = null;
        $startDate = null;
        $endDate = null;

        if ($request->has('party_id') && $request->party_id) {
            $party = Party::findOrFail($request->party_id);
            $startDate = $request->start_date ?? now()->startOfMonth()->format('Y-m-d');
            $endDate = $request->end_date ?? now()->format('Y-m-d');

            $ledgerEntries = LedgerEntry::where('party_id', $party->id)
                ->whereBetween('entry_date', [$startDate, $endDate])
                ->orderBy('entry_date', 'asc')
                ->get();
        }

        return view('content.reports.ledger-account', compact('parties', 'ledgerEntries', 'party', 'startDate', 'endDate'));
    }
}
