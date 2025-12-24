<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OneDayMatch;
use App\Models\TestMatch;
use Illuminate\Http\Request;

class SelectMatchReportController extends Controller
{
    /**
     * Display the select match report.
     */
    public function index(Request $request)
    {
        $onedayMatches = OneDayMatch::orderBy('match_date', 'desc')->get();
        $testMatches = TestMatch::orderBy('match_date', 'desc')->get();
        
        $selectedMatches = [];

        if ($request->has('selected_matches') && is_array($request->selected_matches)) {
            foreach ($request->selected_matches as $matchData) {
                list($type, $id) = explode('_', $matchData);
                
                if ($type === 'oneday') {
                    $match = OneDayMatch::find($id);
                    if ($match) {
                        $selectedMatches[] = [
                            'type' => 'OneDay',
                            'match' => $match,
                        ];
                    }
                } elseif ($type === 'test') {
                    $match = TestMatch::find($id);
                    if ($match) {
                        $selectedMatches[] = [
                            'type' => 'Test',
                            'match' => $match,
                        ];
                    }
                }
            }
        }

        return view('content.reports.select-match', compact('onedayMatches', 'testMatches', 'selectedMatches'));
    }
}
