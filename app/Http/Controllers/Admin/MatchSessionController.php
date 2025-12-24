<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MatchSession;
use App\Models\OneDayMatch;
use App\Models\TestMatch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MatchSessionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $sessions = MatchSession::with(['creator', 'updater', 'match'])
            ->orderBy('created_at', 'desc')
            ->get();
        
        return view('content.soda.session.index', compact('sessions'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $onedayMatches = OneDayMatch::all();
        $testMatches = TestMatch::all();
        
        return view('content.soda.session.create', compact('onedayMatches', 'testMatches'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nation' => 'required|string|max:255',
            'overs' => 'required|integer|min:1',
            'match_type' => 'nullable|string|in:App\Models\OneDayMatch,App\Models\TestMatch',
            'match_id' => 'nullable|integer',
            'remarks' => 'nullable|string',
        ]);

        $validated['created_by'] = Auth::id();
        $validated['updated_by'] = Auth::id();

        MatchSession::create($validated);

        return redirect()->route('match-sessions.index')
            ->with('success', 'Session created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(MatchSession $matchSession)
    {
        $matchSession->load(['creator', 'updater', 'match']);
        return view('content.soda.session.show', compact('matchSession'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(MatchSession $matchSession)
    {
        $onedayMatches = OneDayMatch::all();
        $testMatches = TestMatch::all();
        
        return view('content.soda.session.edit', compact('matchSession', 'onedayMatches', 'testMatches'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, MatchSession $matchSession)
    {
        $validated = $request->validate([
            'nation' => 'required|string|max:255',
            'overs' => 'required|integer|min:1',
            'match_type' => 'nullable|string|in:App\Models\OneDayMatch,App\Models\TestMatch',
            'match_id' => 'nullable|integer',
            'remarks' => 'nullable|string',
        ]);

        $validated['updated_by'] = Auth::id();

        $matchSession->update($validated);

        return redirect()->route('match-sessions.index')
            ->with('success', 'Session updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(MatchSession $matchSession)
    {
        $matchSession->delete();

        return redirect()->route('match-sessions.index')
            ->with('success', 'Session deleted successfully.');
    }
}
