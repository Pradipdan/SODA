<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Party;
use Illuminate\Http\Request;

class QuickAddPartyController extends Controller
{
    /**
     * Display the quick add party form.
     */
    public function index()
    {
        return view('content.utility.quick-add-party');
    }

    /**
     * Store a new party quickly.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'party_code' => 'required|string|max:255|unique:parties',
            'party_name' => 'required|string|max:255',
            'opening_balance' => 'nullable|numeric',
        ]);

        Party::create($validated);

        return redirect()->route('quick-add-party.index')
            ->with('success', 'Party added successfully.');
    }
}
