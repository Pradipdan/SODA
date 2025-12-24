<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\Permission;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class RoleManagementController extends Controller
{
    /**
     * Display a listing of roles
     */
    public function index(Request $request)
    {
        // Check if user has permission
        if (!auth()->user()->can('role-list')) {
            abort(403, 'Unauthorized action.');
        }

        if ($request->ajax()) {
            $roles = Role::withCount('permissions')->select('roles.*');

            return DataTables::of($roles)
                ->addIndexColumn()
                ->addColumn('permissions_count', function ($role) {
                    return '<span class="badge bg-label-info">' . $role->permissions_count . ' permissions</span>';
                })
                ->addColumn('action', function ($role) {
                    $authUser = auth()->user();
                    $canEdit = $authUser->can('role-edit');
                    $canDelete = $authUser->can('role-delete');

                    $editUrl = route('roles.edit', $role->id);
                    $deleteUrl = route('roles.destroy', $role->id);

                    $actions = '<div class="d-flex align-items-center">';

                    if ($canEdit) {
                        $actions .= '<a href="' . $editUrl . '" class="btn btn-sm btn-icon btn-text-secondary rounded-pill waves-effect me-1" title="Edit">
                                <i class="ti ti-edit"></i>
                            </a>';
                    }

                    if ($canDelete) {
                        $actions .= '<button type="button" class="btn btn-sm btn-icon btn-text-secondary rounded-pill waves-effect delete-role" data-id="' . $role->id . '" data-url="' . $deleteUrl . '" title="Delete">
                                <i class="ti ti-trash"></i>
                            </button>';
                    }

                    if (!$canEdit && !$canDelete) {
                        $actions .= '<span class="badge bg-secondary">No Actions</span>';
                    }

                    $actions .= '</div>';
                    return $actions;
                })
                ->rawColumns(['permissions_count', 'action'])
                ->make(true);
        }

        return view('content.roles.index');
    }

    /**
     * Show the form for creating a new role
     */
    public function create()
    {
        // Check if user has permission
        if (!auth()->user()->can('role-create')) {
            abort(403, 'Unauthorized action.');
        }

        $permissions = Permission::all();
        return view('content.roles.create', compact('permissions'));
    }

    /**
     * Store a newly created role
     */
    public function store(Request $request)
    {
        // Check if user has permission
        if (!auth()->user()->can('role-create')) {
            abort(403, 'Unauthorized action.');
        }

        $validated = $request->validate([
            'name' => 'required|string|unique:roles,name',
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,name',
        ]);

        $role = Role::create([
            'name' => $validated['name'],
            'guard_name' => 'web',
        ]);

        if (isset($validated['permissions'])) {
            $role->givePermissionTo($validated['permissions']);
        }

        return redirect()->route('roles.index')->with('success', 'Role created successfully');
    }

    /**
     * Show the form for editing the specified role
     */
    public function edit(Role $role)
    {
        // Check if user has permission
        if (!auth()->user()->can('role-edit')) {
            abort(403, 'Unauthorized action.');
        }

        $permissions = Permission::all();
        $rolePermissions = $role->permissions->pluck('name')->toArray();

        return view('content.roles.edit', compact('role', 'permissions', 'rolePermissions'));
    }

    /**
     * Update the specified role
     */
    public function update(Request $request, Role $role)
    {
        // Check if user has permission
        if (!auth()->user()->can('role-edit')) {
            abort(403, 'Unauthorized action.');
        }

        $validated = $request->validate([
            'name' => 'required|string|unique:roles,name,' . $role->id,
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,name',
        ]);

        $role->update(['name' => $validated['name']]);

        if (isset($validated['permissions'])) {
            $role->syncPermissions($validated['permissions']);
        }

        return redirect()->route('roles.index')->with('success', 'Role updated successfully');
    }

    /**
     * Remove the specified role
     */
    public function destroy(Role $role)
    {
        // Check if user has permission
        if (!auth()->user()->can('role-delete')) {
            abort(403, 'Unauthorized action.');
        }

        $role->delete();
        return response()->json(['success' => 'Role deleted successfully']);
    }
}
