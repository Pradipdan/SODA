<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OneDayMatch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OneDayMatchController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $matches = OneDayMatch::with(['creator', 'updater'])
            ->orderBy('created_at', 'desc')
            ->get();
        
        return view('content.soda.oneday.index', compact('matches'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('content.soda.oneday.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nation_a' => 'required|string|max:255',
            'nation_b' => 'required|string|max:255',
            'match_date' => 'nullable|date',
            'winner' => 'nullable|string|max:255',
            'remarks' => 'nullable|string',
        ]);

        $validated['created_by'] = Auth::id();
        $validated['updated_by'] = Auth::id();

        OneDayMatch::create($validated);

        return redirect()->route('oneday-matches.index')
            ->with('success', 'OneDay match created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(OneDayMatch $onedayMatch)
    {
        $onedayMatch->load(['creator', 'updater', 'sessions']);
        return view('content.soda.oneday.show', compact('onedayMatch'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(OneDayMatch $onedayMatch)
    {
        return view('content.soda.oneday.edit', compact('onedayMatch'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, OneDayMatch $onedayMatch)
    {
        $validated = $request->validate([
            'nation_a' => 'required|string|max:255',
            'nation_b' => 'required|string|max:255',
            'match_date' => 'nullable|date',
            'winner' => 'nullable|string|max:255',
            'remarks' => 'nullable|string',
        ]);

        $validated['updated_by'] = Auth::id();

        $onedayMatch->update($validated);

        return redirect()->route('oneday-matches.index')
            ->with('success', 'OneDay match updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(OneDayMatch $onedayMatch)
    {
        $onedayMatch->delete();

        return redirect()->route('oneday-matches.index')
            ->with('success', 'OneDay match deleted successfully.');
    }
}
