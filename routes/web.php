<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\language\LanguageController;
use App\Http\Controllers\pages\HomePage;
use App\Http\Controllers\pages\Page2;
use App\Http\Controllers\pages\MiscError;
use App\Http\Controllers\authentications\LoginBasic;
use App\Http\Controllers\authentications\RegisterBasic;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\Admin\RoleManagementController;
use App\Http\Controllers\Admin\BranchManagementController;
use App\Http\Controllers\Admin\StaffAttendanceController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Debug Route - Check environment and permissions
Route::get('/debug-check', function () {
  $output = [
    'authenticated' => auth()->check(),
    'user' => auth()->check() ? auth()->user()->email : 'Not authenticated',
    'permissions' => auth()->check() ? auth()->user()->getAllPermissions()->pluck('name') : [],
    'roles' => auth()->check() ? auth()->user()->getRoleNames() : [],
    'has_staff_permission' => auth()->check() ? auth()->user()->can('staff-attendance-list') : false,
    'app_env' => config('app.env'),
    'app_debug' => config('app.debug'),
    'session_driver' => config('session.driver'),
    'permission_count' => \Spatie\Permission\Models\Permission::count(),
    'staff_permissions' => \Spatie\Permission\Models\Permission::where('name', 'like', 'staff-attendance%')->pluck('name'),
  ];
  return response()->json($output, 200, [], JSON_PRETTY_PRINT);
});

// Authentication Routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Protected Routes (Require Authentication)
Route::middleware(['auth'])->group(function () {
  // Dashboard
  Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
  Route::get('/', function () {
    return redirect()->route('dashboard');
  });

  // User Management Routes
  Route::resource('users', UserManagementController::class);

  // Role Management Routes
  Route::resource('roles', RoleManagementController::class);

  // Branch Management Routes (Admin Only)
  Route::resource('branches', BranchManagementController::class);

  // Staff Attendance Routes (All users can add, Admin/Super Admin/Manager can edit/delete)
  // Using custom route name to avoid Apache mod_security blocking
  Route::resource('attendance', StaffAttendanceController::class)->names([
    'index' => 'staff-attendance.index',
    'create' => 'staff-attendance.create',
    'store' => 'staff-attendance.store',
    'show' => 'staff-attendance.show',
    'edit' => 'staff-attendance.edit',
    'update' => 'staff-attendance.update',
    'destroy' => 'staff-attendance.destroy',
  ]);

  // Customer Management Routes
  Route::get('customers/sample', [\App\Http\Controllers\Admin\CustomerController::class, 'downloadSample'])->name('customers.sample');
  Route::post('customers/import', [\App\Http\Controllers\Admin\CustomerController::class, 'import'])->name('customers.import');
  Route::resource('customers', \App\Http\Controllers\Admin\CustomerController::class);

  // Email Campaign Routes
  Route::resource('email-campaigns', \App\Http\Controllers\Admin\EmailCampaignController::class);

  // Party Routes
  Route::resource('parties', \App\Http\Controllers\Admin\PartyController::class);

  // SODA Module Routes
  Route::resource('oneday-matches', \App\Http\Controllers\Admin\OneDayMatchController::class);
  Route::resource('test-matches', \App\Http\Controllers\Admin\TestMatchController::class);
  Route::resource('match-sessions', \App\Http\Controllers\Admin\MatchSessionController::class);

  // Report Module Routes
  Route::get('reports/ledger-account', [\App\Http\Controllers\Admin\LedgerAccountController::class, 'index'])->name('ledger-account.index');
  
  Route::get('reports/havala-account', [\App\Http\Controllers\Admin\HavalaAccountController::class, 'index'])->name('havala-account.index');
  Route::post('reports/havala-account/manual', [\App\Http\Controllers\Admin\HavalaAccountController::class, 'createManual'])->name('havala-account.create-manual');
  Route::post('reports/havala-account/auto', [\App\Http\Controllers\Admin\HavalaAccountController::class, 'createAuto'])->name('havala-account.create-auto');
  Route::post('reports/havala-account/{id}/freeze', [\App\Http\Controllers\Admin\HavalaAccountController::class, 'freeze'])->name('havala-account.freeze');
  Route::get('reports/havala-account/download', [\App\Http\Controllers\Admin\HavalaAccountController::class, 'downloadReport'])->name('havala-account.download');
  
  Route::get('reports/trial-balance', [\App\Http\Controllers\Admin\TrialBalanceController::class, 'index'])->name('trial-balance.index');
  Route::get('reports/trial-balance/download', [\App\Http\Controllers\Admin\TrialBalanceController::class, 'downloadReport'])->name('trial-balance.download');
  
  Route::get('reports/havala-report', [\App\Http\Controllers\Admin\HavalaReportController::class, 'index'])->name('havala-report.index');
  
  Route::get('reports/select-match', [\App\Http\Controllers\Admin\SelectMatchReportController::class, 'index'])->name('select-match.index');
  
  Route::get('reports/interest-calculation', [\App\Http\Controllers\Admin\InterestCalculationController::class, 'index'])->name('interest-calculation.index');

  // Utility Module Routes
  Route::get('utility/quick-add-party', [\App\Http\Controllers\Admin\QuickAddPartyController::class, 'index'])->name('quick-add-party.index');
  Route::post('utility/quick-add-party', [\App\Http\Controllers\Admin\QuickAddPartyController::class, 'store'])->name('quick-add-party.store');
  
  Route::get('utility/match-recall', [\App\Http\Controllers\Admin\MatchRecallController::class, 'index'])->name('match-recall.index');
  
  Route::get('utility/import-party', [\App\Http\Controllers\Admin\ImportPartyController::class, 'index'])->name('import-party.index');
  Route::post('utility/import-party', [\App\Http\Controllers\Admin\ImportPartyController::class, 'import'])->name('import-party.import');
  Route::get('utility/import-party/sample', [\App\Http\Controllers\Admin\ImportPartyController::class, 'downloadSample'])->name('import-party.sample');
});

// Main Page Route
Route::get('/home', [HomePage::class, 'myHome'])->name('page-home');
Route::get('/page-2', [Page2::class, 'index'])->name('pages-page-2');

// locale
Route::get('lang/{locale}', [LanguageController::class, 'swap']);

// pages
Route::get('/pages/misc-error', [MiscError::class, 'index'])->name('pages-misc-error');

// authentication (old templates - keeping for reference)
Route::get('/auth/login-basic', [LoginBasic::class, 'index'])->name('auth-login-basic');
Route::get('/auth/register-basic', [RegisterBasic::class, 'index'])->name('auth-register-basic');
