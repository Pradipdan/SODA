<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OneDayMatch;
use App\Models\TestMatch;
use Illuminate\Http\Request;

class MatchRecallController extends Controller
{
    /**
     * Display the match recall page.
     */
    public function index(Request $request)
    {
        $onedayMatches = OneDayMatch::query();
        $testMatches = TestMatch::query();

        // Filter by date if provided
        if ($request->has('start_date') && $request->start_date) {
            $onedayMatches->whereDate('match_date', '>=', $request->start_date);
            $testMatches->whereDate('match_date', '>=', $request->start_date);
        }

        if ($request->has('end_date') && $request->end_date) {
            $onedayMatches->whereDate('match_date', '<=', $request->end_date);
            $testMatches->whereDate('match_date', '<=', $request->end_date);
        }

        // Filter by nations if provided
        if ($request->has('nation') && $request->nation) {
            $nation = $request->nation;
            $onedayMatches->where(function ($q) use ($nation) {
                $q->where('nation_a', 'like', "%{$nation}%")
                  ->orWhere('nation_b', 'like', "%{$nation}%");
            });
            $testMatches->where(function ($q) use ($nation) {
                $q->where('nation_a', 'like', "%{$nation}%")
                  ->orWhere('nation_b', 'like', "%{$nation}%")
                  ->orWhere('nation_c', 'like', "%{$nation}%");
            });
        }

        $onedayMatches = $onedayMatches->orderBy('match_date', 'desc')->get();
        $testMatches = $testMatches->orderBy('match_date', 'desc')->get();

        return view('content.utility.match-recall', compact('onedayMatches', 'testMatches'));
    }
}
