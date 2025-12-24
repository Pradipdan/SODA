<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TestMatch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TestMatchController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $matches = TestMatch::with(['creator', 'updater'])
            ->orderBy('created_at', 'desc')
            ->get();
        
        return view('content.soda.test.index', compact('matches'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('content.soda.test.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nation_a' => 'required|string|max:255',
            'nation_b' => 'required|string|max:255',
            'nation_c' => 'nullable|string|max:255',
            'match_date' => 'nullable|date',
            'result' => 'nullable|string|max:255',
            'remarks' => 'nullable|string',
        ]);

        $validated['created_by'] = Auth::id();
        $validated['updated_by'] = Auth::id();

        TestMatch::create($validated);

        return redirect()->route('test-matches.index')
            ->with('success', 'Test match created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(TestMatch $testMatch)
    {
        $testMatch->load(['creator', 'updater', 'sessions']);
        return view('content.soda.test.show', compact('testMatch'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(TestMatch $testMatch)
    {
        return view('content.soda.test.edit', compact('testMatch'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, TestMatch $testMatch)
    {
        $validated = $request->validate([
            'nation_a' => 'required|string|max:255',
            'nation_b' => 'required|string|max:255',
            'nation_c' => 'nullable|string|max:255',
            'match_date' => 'nullable|date',
            'result' => 'nullable|string|max:255',
            'remarks' => 'nullable|string',
        ]);

        $validated['updated_by'] = Auth::id();

        $testMatch->update($validated);

        return redirect()->route('test-matches.index')
            ->with('success', 'Test match updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(TestMatch $testMatch)
    {
        $testMatch->delete();

        return redirect()->route('test-matches.index')
            ->with('success', 'Test match deleted successfully.');
    }
}
