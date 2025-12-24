<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Yajra\DataTables\Facades\DataTables;

class UserManagementController extends Controller
{
  /**
   * Display a listing of users
   */
  public function index(Request $request)
  {
    // Check if user has permission
    if (!auth()->user()->can('user-list')) {
      abort(403, 'Unauthorized action.');
    }

    if ($request->ajax()) {
      $users = User::with('roles')->select('users.*');

      return DataTables::of($users)
        ->addIndexColumn()
        ->addColumn('roles', function ($user) {
          return $user->roles->pluck('name')->map(function ($role) {
            return '<span class="badge bg-label-primary me-1">' . $role . '</span>';
          })->implode('');
        })
        ->addColumn('action', function ($user) {
          $authUser = auth()->user();
          $canEdit = $authUser->can('user-edit');
          $canDelete = $authUser->can('user-delete');

          $editUrl = route('users.edit', $user->id);
          $deleteUrl = route('users.destroy', $user->id);

          $actions = '<div class="d-flex align-items-center">';

          if ($canEdit) {
            $actions .= '<a href="' . $editUrl . '" class="btn btn-sm btn-icon btn-text-secondary rounded-pill waves-effect me-1" title="Edit">
                                <i class="ti ti-edit"></i>
                            </a>';
          }

          if ($canDelete) {
            $actions .= '<button type="button" class="btn btn-sm btn-icon btn-text-secondary rounded-pill waves-effect delete-user" data-id="' . $user->id . '" data-url="' . $deleteUrl . '" title="Delete">
                                <i class="ti ti-trash"></i>
                            </button>';
          }

          if (!$canEdit && !$canDelete) {
            $actions .= '<span class="badge bg-secondary">No Actions</span>';
          }

          $actions .= '</div>';
          return $actions;
        })
        ->rawColumns(['roles', 'action'])
        ->make(true);
    }

    return view('content.users.index');
  }

  /**
   * Show the form for creating a new user
   */
  public function create()
  {
    // Check if user has permission
    if (!auth()->user()->can('user-create')) {
      abort(403, 'Unauthorized action.');
    }

    $roles = Role::all();
    $branches = \App\Models\Branch::all();
    return view('content.users.create', compact('roles', 'branches'));
  }

  /**
   * Store a newly created user
   */
  public function store(Request $request)
  {
    // Check if user has permission
    if (!auth()->user()->can('user-create')) {
      abort(403, 'Unauthorized action.');
    }

    $validated = $request->validate([
      'name' => 'required|string|max:255',
      'email' => 'required|email|unique:users,email',
      'mobile_number' => 'nullable|string|max:20',
      'password' => ['required', 'confirmed', Password::min(8)],
      'roles' => 'nullable|array',
      'roles.*' => 'exists:roles,name',
      'branches' => 'nullable|array',
      'branches.*' => 'exists:branches,id',
    ]);

    $user = User::create([
      'name' => $validated['name'],
      'email' => $validated['email'],
      'mobile_number' => $validated['mobile_number'] ?? null,
      'password' => Hash::make($validated['password']),
    ]);

    if (isset($validated['roles'])) {
      $user->assignRole($validated['roles']);
    }

    if (isset($validated['branches'])) {
      $user->branches()->sync($validated['branches']);
    }

    return redirect()->route('users.index')->with('success', 'User created successfully');
  }

  /**
   * Show the form for editing the specified user
   */
  public function edit(User $user)
  {
    // Check if user has permission
    if (!auth()->user()->can('user-edit')) {
      abort(403, 'Unauthorized action.');
    }

    $roles = Role::all();
    $userRoles = $user->roles->pluck('name')->toArray();
    $branches = \App\Models\Branch::all();
    $userBranches = $user->branches->pluck('id')->toArray();

    return view('content.users.edit', compact('user', 'roles', 'userRoles', 'branches', 'userBranches'));
  }

  /**
   * Update the specified user
   */
  public function update(Request $request, User $user)
  {
    // Check if user has permission
    if (!auth()->user()->can('user-edit')) {
      abort(403, 'Unauthorized action.');
    }

    $validated = $request->validate([
      'name' => 'required|string|max:255',
      'email' => 'required|email|unique:users,email,' . $user->id,
      'mobile_number' => 'nullable|string|max:20',
      'password' => ['nullable', 'confirmed', Password::min(8)],
      'roles' => 'nullable|array',
      'roles.*' => 'exists:roles,name',
      'branches' => 'nullable|array',
      'branches.*' => 'exists:branches,id',
    ]);

    $updateData = [
      'name' => $validated['name'],
      'email' => $validated['email'],
      'mobile_number' => $validated['mobile_number'] ?? null,
    ];

    if (!empty($validated['password'])) {
      $updateData['password'] = Hash::make($validated['password']);
    }

    $user->update($updateData);

    if (isset($validated['roles'])) {
      $user->syncRoles($validated['roles']);
    }

    if (isset($validated['branches'])) {
      $user->branches()->sync($validated['branches']);
    } else {
      $user->branches()->detach();
    }

    return redirect()->route('users.index')->with('success', 'User updated successfully');
  }

  /**
   * Remove the specified user
   */
  public function destroy(User $user)
  {
    // Check if user has permission
    if (!auth()->user()->can('user-delete')) {
      abort(403, 'Unauthorized action.');
    }

    $user->delete();
    return response()->json(['success' => 'User deleted successfully']);
  }
}
