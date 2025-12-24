<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Customer;
use App\Models\Branch;
use App\Models\StaffAttendance;
use Spatie\Permission\Models\Role;

class DashboardController extends Controller
{
    /**
     * Display dashboard
     */
    public function index()
    {
        $totalUsers = User::count();
        $cutomer = Customer::count();
        $totalRoles = Role::count();
        $totalBranches = Branch::count();
        $totalStaffAttendance = StaffAttendance::count();
        $activeUsers = User::whereNotNull('email_verified_at')->count();
        
        // Email Campaign Stats
        $totalSentEmails = \App\Models\CampaignEmail::where('status', 'sent')->count();
        $totalFailedEmails = \App\Models\CampaignEmail::where('status', 'failed')->count();
        $totalScheduledEmails = \App\Models\CampaignEmail::where('status', 'scheduled')->count();

        // Chart Data: Recent 5 Campaigns
        $recentCampaigns = \App\Models\EmailCampaign::withCount([
            'emails as sent_count' => function ($query) { $query->where('status', 'sent'); },
            'emails as failed_count' => function ($query) { $query->where('status', 'failed'); },
            'emails as scheduled_count' => function ($query) { $query->where('status', 'scheduled'); }
        ])->latest()->take(5)->get();

        $chartData = [
            'categories' => $recentCampaigns->pluck('title'),
            'sent' => $recentCampaigns->pluck('sent_count'),
            'failed' => $recentCampaigns->pluck('failed_count'),
            'scheduled' => $recentCampaigns->pluck('scheduled_count'),
        ];

        return view('content.dashboard.index', compact(
            'totalUsers', 'totalRoles', 'totalBranches', 'totalStaffAttendance', 'activeUsers',
    'cutomer' ,           'totalSentEmails', 'totalFailedEmails', 'totalScheduledEmails',
            'recentCampaigns', 'chartData'
        ));
    }
}
