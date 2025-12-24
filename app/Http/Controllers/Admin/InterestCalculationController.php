<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Party;
use App\Models\InterestCalculation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class InterestCalculationController extends Controller
{
    /**
     * Display the interest calculation form and results.
     */
    public function index(Request $request)
    {
        $parties = Party::orderBy('party_name')->get();
        $calculation = null;
        $party = null;

        if ($request->has('party_id') && $request->party_id) {
            $party = Party::findOrFail($request->party_id);
            $startDate = Carbon::parse($request->start_date ?? now()->startOfMonth());
            $endDate = Carbon::parse($request->end_date ?? now());
            $rate = $request->rate ?? 12; // Default 12% interest rate

            $days = $startDate->diffInDays($endDate);
            $principal = $party->current_balance ?? $party->opening_balance;

            // Calculate interest
            $interestAmount = InterestCalculation::calculateSimpleInterest($principal, $rate, $days);

            // Create day-wise breakdown
            $dayWiseBreakdown = [];
            $currentDate = $startDate->copy();
            while ($currentDate->lte($endDate)) {
                $dayWiseBreakdown[] = [
                    'date' => $currentDate->format('Y-m-d'),
                    'balance' => $principal,
                    'days' => 1,
                    'interest' => InterestCalculation::calculateSimpleInterest($principal, $rate, 1),
                ];
                $currentDate->addDay();
            }

            // Store calculation
            $calculation = InterestCalculation::create([
                'party_id' => $party->id,
                'start_date' => $startDate,
                'end_date' => $endDate,
                'interest_type' => 'simple',
                'principal' => $principal,
                'rate' => $rate,
                'days' => $days,
                'interest_amount' => $interestAmount,
                'day_wise_breakdown' => $dayWiseBreakdown,
                'created_by' => Auth::id(),
            ]);
        }

        return view('content.reports.interest-calculation', compact('parties', 'calculation', 'party'));
    }
}
