<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\User;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class BranchManagementController extends Controller
{
    /**
     * Display a listing of branches
     */
    public function index(Request $request)
    {
        // Check if user has permission
        if (!auth()->user()->can('branch-list')) {
            abort(403, 'Unauthorized action.');
        }

        if ($request->ajax()) {
            $branches = Branch::select('branches.*');

            return DataTables::of($branches)
                ->addIndexColumn()
                ->addColumn('action', function ($branch) {
                    $user = auth()->user();
                    $canEdit = $user->can('branch-edit');
                    $canDelete = $user->can('branch-delete');

                    $editUrl = route('branches.edit', $branch->id);
                    $deleteUrl = route('branches.destroy', $branch->id);

                    $actions = '<div class="d-flex align-items-center">';

                    if ($canEdit) {
                        $actions .= '<a href="' . $editUrl . '" class="btn btn-sm btn-icon btn-text-secondary rounded-pill waves-effect me-1" title="Edit">
                                <i class="ti ti-edit"></i>
                            </a>';
                    }

                    if ($canDelete) {
                        $actions .= '<button type="button" class="btn btn-sm btn-icon btn-text-secondary rounded-pill waves-effect delete-branch" data-id="' . $branch->id . '" data-url="' . $deleteUrl . '" title="Delete">
                                <i class="ti ti-trash"></i>
                            </button>';
                    }

                    if (!$canEdit && !$canDelete) {
                        $actions .= '<span class="badge bg-secondary">No Actions</span>';
                    }

                    $actions .= '</div>';
                    return $actions;
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        return view('content.branches.index');
    }

    /**
     * Show the form for creating a new branch
     */
    public function create()
    {
        // Check if user has permission
        if (!auth()->user()->can('branch-create')) {
            abort(403, 'Unauthorized action.');
        }

        return view('content.branches.create');
    }

    /**
     * Store a newly created branch
     */
    public function store(Request $request)
    {
        // Check if user has permission
        if (!auth()->user()->can('branch-create')) {
            abort(403, 'Unauthorized action.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'nullable|string',
            'description' => 'nullable|string',
        ]);

        $branch = Branch::create([
            'name' => $validated['name'],
            'address' => $validated['address'] ?? null,
            'description' => $validated['description'] ?? null,
        ]);

        return redirect()->route('branches.index')->with('success', 'Branch created successfully');
    }

    /**
     * Show the form for editing the specified branch
     */
    public function edit(Branch $branch)
    {
        // Check if user has permission
        if (!auth()->user()->can('branch-edit')) {
            abort(403, 'Unauthorized action.');
        }

        return view('content.branches.edit', compact('branch'));
    }

    /**
     * Update the specified branch
     */
    public function update(Request $request, Branch $branch)
    {
        // Check if user has permission
        if (!auth()->user()->can('branch-edit')) {
            abort(403, 'Unauthorized action.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'nullable|string',
            'description' => 'nullable|string',
        ]);

        $branch->update([
            'name' => $validated['name'],
            'address' => $validated['address'] ?? null,
            'description' => $validated['description'] ?? null,
        ]);

        return redirect()->route('branches.index')->with('success', 'Branch updated successfully');
    }

    /**
     * Remove the specified branch
     */
    public function destroy(Branch $branch)
    {
        // Check if user has permission
        if (!auth()->user()->can('branch-delete')) {
            return response()->json(['error' => 'Unauthorized action.'], 403);
        }

        $branch->delete();
        return response()->json(['success' => 'Branch deleted successfully']);
    }
}
