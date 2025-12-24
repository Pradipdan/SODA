<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EmailCampaign;
use App\Models\CampaignEmail;
use App\Models\Customer;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Carbon\Carbon;

class EmailCampaignController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = EmailCampaign::select('*');
            return DataTables::of($data)
                ->addIndexColumn()
                ->editColumn('schedule_date_time', function ($row) {
                    return Carbon::parse($row->schedule_date_time)->format('Y-m-d H:i');
                })
                ->addColumn('status', function ($row) {
                    $badgeClass = '';
                    switch ($row->status) {
                        case 'active': $badgeClass = 'bg-label-primary'; break;
                        case 'inactive': $badgeClass = 'bg-label-secondary'; break;
                        case 'completed': $badgeClass = 'bg-label-success'; break;
                        default: $badgeClass = 'bg-label-info';
                    }
                    return '<span class="badge ' . $badgeClass . '">' . ucfirst($row->status) . '</span>';
                })
                ->addColumn('action', function($row){
                    $editUrl = route('email-campaigns.edit', $row->id);
                    $deleteUrl = route('email-campaigns.destroy', $row->id);
                    $btn = '<div class="d-inline-block text-nowrap">' .
                           '<a href="'.$editUrl.'" class="btn btn-sm btn-icon"><i class="ti ti-edit"></i></a>' .
                           '<button class="btn btn-sm btn-icon delete-record" data-id="'.$row->id.'" data-url="'.$deleteUrl.'"><i class="ti ti-trash"></i></button>' .
                           '</div>';
                    return $btn;
                })
                ->rawColumns(['status', 'action'])
                ->make(true);
        }
        return view('content.email_campaign.index');
    }

    public function create()
    {
        return view('content.email_campaign.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'subject' => 'required|string|max:255',
            'body' => 'required|string',
            'schedule_date_time' => 'required|date',
            'status' => 'required|in:active,inactive,completed',
        ]);

        $campaign = EmailCampaign::create([
            'title' => $request->title,
            'subject' => $request->subject,
            'body' => $request->body,
            'schedule_date_time' => $request->schedule_date_time,
            'status' => $request->status,
        ]);

        if ($campaign->status === 'active') {
            $activeCustomers = Customer::where('status', 'active')->get();

            foreach ($activeCustomers as $customer) {
                $body = $campaign->body;
                $body = str_replace('{customer_name}', $customer->first_name . ' ' . $customer->last_name, $body);
                $body = str_replace('{customer_email}', $customer->email, $body);
                $body = str_replace('{Customer_compony}', $customer->company ?? '', $body);

                CampaignEmail::create([
                    'campaign_id' => $campaign->id,
                    'customer_id' => $customer->id,
                    'name' => $customer->first_name . ' ' . $customer->last_name,
                    'email' => $customer->email,
                    'subject' => $campaign->subject,
                    'body' => $body,
                    'schedule_time' => $campaign->schedule_date_time,
                    'status' => 'scheduled',
                ]);
            }
        }

        return redirect()->route('email-campaigns.index')->with('success', 'Campaign created successfully.');
    }

    public function edit(EmailCampaign $emailCampaign)
    {
        return view('content.email_campaign.edit', compact('emailCampaign'));
    }

    public function update(Request $request, EmailCampaign $emailCampaign)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'subject' => 'required|string|max:255',
            'body' => 'required|string',
            'schedule_date_time' => 'required|date',
            'status' => 'required|in:active,inactive,completed',
        ]);

        $emailCampaign->update([
            'title' => $request->title,
            'subject' => $request->subject,
            'body' => $request->body,
            'schedule_date_time' => $request->schedule_date_time,
            'status' => $request->status,
        ]);

        // Delete old queued emails
        $emailCampaign->emails()->delete();

        if ($emailCampaign->status === 'active') {
            // Regenerate emails for active customers
            $activeCustomers = Customer::where('status', 'active')->get();

            foreach ($activeCustomers as $customer) {
                $body = $emailCampaign->body;
                $body = str_replace('{customer_name}', $customer->first_name . ' ' . $customer->last_name, $body);
                $body = str_replace('{customer_email}', $customer->email, $body);
                $body = str_replace('{Customer_compony}', $customer->company ?? '', $body);

                CampaignEmail::create([
                    'campaign_id' => $emailCampaign->id,
                    'customer_id' => $customer->id,
                    'name' => $customer->first_name . ' ' . $customer->last_name,
                    'email' => $customer->email,
                    'subject' => $emailCampaign->subject,
                    'body' => $body,
                    'schedule_time' => $emailCampaign->schedule_date_time,
                    'status' => 'scheduled',
                ]);
            }
        }

        return redirect()->route('email-campaigns.index')->with('success', 'Campaign updated successfully.');
    }

    public function destroy($id)
    {
        $campaign = EmailCampaign::findOrFail($id);
        $campaign->delete();

        return response()->json(['success' => 'Campaign deleted successfully.']);
    }
}
