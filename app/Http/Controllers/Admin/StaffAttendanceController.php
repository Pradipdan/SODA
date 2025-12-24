<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StaffAttendance;
use App\Models\Branch;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Carbon\Carbon;

class StaffAttendanceController extends Controller
{
  /**
   * Display a listing of the resource.
   */
  public function index(Request $request)
  {
    // Check if user is authenticated
    if (!auth()->check()) {
      return redirect()->route('login');
    }

    // Check if user has permission
    if (!auth()->user()->can('staff-attendance-list')) {
      abort(403, 'Unauthorized action.');
    }

    if ($request->ajax()) {
      $user = auth()->user();

      // Get user's assigned branch IDs
      $userBranchIds = $user->branches()->pluck('branches.id')->toArray();

      // Admin and Super Admin can see all records
      $query = StaffAttendance::with(['creator', 'branch'])->select('staff_attendances.*');

      // Filter by user's assigned branches if not Admin/Super Admin
      if (!$user->hasRole(['Super Admin', 'Admin'])) {
        $query->whereIn('branch_id', $userBranchIds);
      }

      $data = $query;

      return DataTables::of($data)
        ->addIndexColumn()
        ->addColumn('branch_name', function ($row) {
          return $row->branch ? $row->branch->name : 'N/A';
        })
        ->addColumn('created_by_name', function ($row) {
          return $row->creator ? $row->creator->name : 'N/A';
        })
        ->addColumn('formatted_amount', function ($row) {
          return '₹' . number_format($row->amount, 2);
        })
        ->addColumn('formatted_duration', function ($row) {
          return $row->duration ?? $this->calculateDuration($row->in_time, $row->out_time);
        })
        ->addColumn('payment_badge', function ($row) {
          $badgeClass = $row->payment_mode === 'cash' ? 'bg-success' : 'bg-info';
          return '<span class="badge ' . $badgeClass . '">' . ucfirst($row->payment_mode) . '</span>';
        })
        ->addColumn('action', function ($row) {
          $user = auth()->user();
          $canEdit = $user->can('staff-attendance-edit');
          $canDelete = $user->can('staff-attendance-delete');

          $btn = '<div class="d-flex gap-2">';

          if ($canEdit) {
            $btn .= '<a href="' . route('staff-attendance.edit', $row->id) . '" class="btn btn-sm btn-icon btn-primary" title="Edit">
                                    <i class="ti ti-edit"></i>
                                </a>';
          }

          if ($canDelete) {
            $btn .= '<button type="button" class="btn btn-sm btn-icon btn-danger delete-btn" data-id="' . $row->id . '" title="Delete">
                                    <i class="ti ti-trash"></i>
                                </button>';
          }

          if (!$canEdit && !$canDelete) {
            $btn .= '<span class="badge bg-secondary">View Only</span>';
          }

          $btn .= '</div>';
          return $btn;
        })
        ->rawColumns(['action', 'payment_badge'])
        ->make(true);
    }

    return view('content.staff-attendance.index');
  }

  /**
   * Show the form for creating a new resource.
   */
  public function create()
  {
    // Check if user has permission
    if (!auth()->user()->can('staff-attendance-create')) {
      abort(403, 'Unauthorized action.');
    }

    $user = auth()->user();

    // Get user's assigned branches
    $branches = $user->branches;

    // Admin and Super Admin can see all branches
    if ($user->hasRole(['Super Admin', 'Admin'])) {
      $branches = Branch::all();
    }

    return view('content.staff-attendance.create', compact('branches'));
  }

  /**
   * Store a newly created resource in storage.
   */
  public function store(Request $request)
  {
    // Check if user has permission
    if (!auth()->user()->can('staff-attendance-create')) {
      abort(403, 'Unauthorized action.');
    }

    $request->validate([
      'name' => 'required|string|max:255',
      'mobile_number' => 'required|string|max:20',
      'branch_id' => 'required|exists:branches,id',
      'in_time' => 'required|date_format:H:i',
      'out_time' => 'required|date_format:H:i|after:in_time',
      'staff_name' => 'required|string|max:255',
      'payment_mode' => 'required|in:cash,online',
      'amount' => 'required|numeric|min:0',
    ]);

    $data = $request->all();
    $data['created_by'] = auth()->id();
    $data['duration'] = $this->calculateDuration($request->in_time, $request->out_time);

    StaffAttendance::create($data);

    return redirect()->route('staff-attendance.index')
      ->with('success', 'Staff attendance record created successfully!');
  }

  /**
   * Display the specified resource.
   */
  public function show(StaffAttendance $staffAttendance)
  {
    //
  }

  /**
   * Show the form for editing the specified resource.
   */
  public function edit(StaffAttendance $staffAttendance)
  {
    // Check if user has permission to edit
    if (!auth()->user()->can('staff-attendance-edit')) {
      return redirect()->route('staff-attendance.index')
        ->with('error', 'You do not have permission to edit records!');
    }

    $user = auth()->user();

    // Get user's assigned branches
    $branches = $user->branches;

    // Admin and Super Admin can see all branches
    if ($user->hasRole(['Super Admin', 'Admin'])) {
      $branches = Branch::all();
    }

    return view('content.staff-attendance.edit', compact('staffAttendance', 'branches'));
  }

  /**
   * Update the specified resource in storage.
   */
  public function update(Request $request, StaffAttendance $staffAttendance)
  {
    // Check if user has permission to update
    if (!auth()->user()->can('staff-attendance-edit')) {
      return redirect()->route('staff-attendance.index')
        ->with('error', 'You do not have permission to update records!');
    }

    $request->validate([
      'name' => 'required|string|max:255',
      'mobile_number' => 'required|string|max:20',
      'branch_id' => 'required|exists:branches,id',
      'in_time' => 'required|date_format:H:i',
      'out_time' => 'required|date_format:H:i|after:in_time',
      'staff_name' => 'required|string|max:255',
      'payment_mode' => 'required|in:cash,online',
      'amount' => 'required|numeric|min:0',
    ]);
    $data = $request->all();
    $data['duration'] = $this->calculateDuration($request->in_time, $request->out_time);

    $staffAttendance->update($data);

    return redirect()->route('staff-attendance.index')
      ->with('success', 'Staff attendance record updated successfully!');
  }

  /**
   * Remove the specified resource from storage.
   */
  public function destroy(StaffAttendance $staffAttendance)
  {
    // Check if user has permission to delete
    if (!auth()->user()->can('staff-attendance-delete')) {
      return response()->json(['error' => 'You do not have permission to delete records!'], 403);
    }

    $staffAttendance->delete();

    return response()->json(['success' => 'Staff attendance record deleted successfully!']);
  }

  /**
   * Calculate duration between two times
   */
  private function calculateDuration($inTime, $outTime)
  {
    $in = Carbon::createFromFormat('H:i', $inTime);
    $out = Carbon::createFromFormat('H:i', $outTime);

    $diff = $in->diff($out);

    return $diff->format('%H:%I');
  }
}
