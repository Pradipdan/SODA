<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HavalaTransaction;
use Illuminate\Http\Request;

class HavalaReportController extends Controller
{
    /**
     * Display the havala report.
     */
    public function index(Request $request)
    {
        $query = HavalaTransaction::with(['party', 'havalaParty', 'creator']);

        // Filter by date if provided
        if ($request->has('start_date') && $request->start_date) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }

        if ($request->has('end_date') && $request->end_date) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        // Search functionality
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->whereHas('party', function ($q) use ($search) {
                    $q->where('party_name', 'like', "%{$search}%")
                      ->orWhere('party_code', 'like', "%{$search}%");
                })
                ->orWhereHas('havalaParty', function ($q) use ($search) {
                    $q->where('party_name', 'like', "%{$search}%")
                      ->orWhere('party_code', 'like', "%{$search}%");
                })
                ->orWhere('remark', 'like', "%{$search}%");
            });
        }

        $transactions = $query->orderBy('created_at', 'desc')->get();

        return view('content.reports.havala-report', compact('transactions'));
    }
}
