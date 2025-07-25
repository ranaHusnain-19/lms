<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Lead;
use App\Models\User;
use Carbon\Carbon;
use App\Notifications\LeadAssignedNotification;
use App\Notifications\LeadUnassignedNotification;

class LeadController extends Controller
{
    public function index(Request $request)
    {
        $query = Lead::with('realtor')
            ->orderBy('created_at', 'desc');

        // Apply filters
        if ($request->has('status') && $request->status != '') {
            $query->where('lead_status', $request->status);
        }

        if ($request->has('lead_type') && $request->lead_type != '') {
            $query->where('lead_type', $request->lead_type);
        }

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                ->orWhere('phone', 'like', "%$search%")
                ->orWhere('email', 'like', "%$search%")
                ->orWhere('address', 'like', "%$search%");
            });
        }

        $leads = $query->paginate(10);

        return view('admin.leads.view', compact('leads'));
    }

    public function create()
    {
        $realtors = User::where('role', 'user')->get();
    
        $dropdowns = [
            'lead_types' => ['Buyer', 'Seller', 'Buyer/Seller', 'Rental (Tenant)', 'Rental (Listing)'],
            'owners' => ['Yes', 'No'],
            'tenants' => ['Yes', 'No'],
            'ownerships' => ['Self', 'Co-Own'],
            'timeframes' => ['ASAP', 'Will decide later', 'N/A'],
            'generators' => ['Marry Addision','Michael Brown','Christopher Mark','Ryan Carter','Max Robert','Jessica Brian','Edwin Brown','Eric Johnson','Neil Williams']
        ];
    
        return view('admin.leads.create', compact('realtors', 'dropdowns'));
    }

    public function store(Request $request)
    {
        $messages = [
            'name.required' => 'Please enter the lead name',
            'phone.required' => 'Phone number is required',
            'email.email' => 'Please enter a valid email address',
            'appoint_time.required' => 'Appointment time is required',
            'appoint_time.after_or_equal' => 'Appointment must be in the future',
        ];

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string|max:500',
            'zillow_estimate' => 'nullable|string|max:100',
            'appoint_time' => 'required|date|after_or_equal:now',
            // Dropdown fields (no validation needed as they have predefined values)
            'lead_type' => 'required',
            'owner_occupied' => 'required',
            'tenant_present' => 'required',
            'property_ownership' => 'required',
            'time_frame_to_sell' => 'required',
            'lead_generator_name' => 'required',
            'additional_notes' => 'nullable|string|max:1000',
            'realtor_id' => 'nullable|exists:users,id'
        ], $messages);

        // Set lead_status based on realtor assignment
        $validated['lead_status'] = $validated['realtor_id'] ? 'Assigned' : 'Unassigned';

        $lead = Lead::create($validated);

        // Notify the assigned realtor, if any
        if ($lead->realtor_id) {
            $realtor = User::find($lead->realtor_id);
            if ($realtor) {
                $realtor->notify(new LeadAssignedNotification($lead));
            }
        }

        return redirect()->route('admin.leads.create')
            ->with('success', 'Lead created successfully!');
    }

    public function edit(Lead $lead)
    {
        $realtors = User::where('role', 'user')->get();
        
        $dropdowns = [
            'lead_types' => ['Buyer', 'Seller', 'Buyer/Seller', 'Rental (Tenant)', 'Rental (Listing)'],
            'owners' => ['Yes', 'No'],
            'tenants' => ['Yes', 'No'],
            'ownerships' => ['Self', 'Co-Own'],
            'timeframes' => ['ASAP', 'Will decide later', 'N/A'],
            'generators' => ['Marry Addision','Michael Brown','Christopher Mark','Ryan Carter','Max Robert','Jessica Brian','Edwin Brown','Eric Johnson','Neil Williams']
        ];

        return view('admin.leads.edit', [
            'lead' => $lead,
            'realtors' => $realtors,
            'dropdowns' => $dropdowns
        ]);
    }

    public function update(Request $request, Lead $lead)
    {
        $messages = [
            'name.required' => 'Please enter the lead name',
            'phone.required' => 'Phone number is required',
            'email.email' => 'Please enter a valid email address',
            'appoint_time.required' => 'Appointment time is required',
            'appoint_time.after_or_equal' => 'Appointment must be in the future',
        ];

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string|max:500',
            'zillow_estimate' => 'nullable|string|max:100',
            'appoint_time' => 'required|date', //|after_or_equal:now
            'lead_type' => 'required',
            'owner_occupied' => 'required',
            'tenant_present' => 'required',
            'property_ownership' => 'required',
            'time_frame_to_sell' => 'required',
            'lead_generator_name' => 'required',
            'additional_notes' => 'nullable|string|max:1000',
            'realtor_id' => 'nullable|exists:users,id'
        ], $messages);

        // Capture the old realtor ID and the full lead with relation
        $oldRealtorId = $lead->realtor_id;
        $oldLeadSnapshot = clone $lead;
        $oldLeadSnapshot->setRelation('realtor', $lead->realtor); // Attach original realtor

        $newRealtorId = $validated['realtor_id'] ?? null;

        $validated['lead_status'] = $newRealtorId ? 'Assigned' : 'Unassigned';

        // Update the lead
        $lead->update($validated);

        // Notification logic
        if (!$oldRealtorId && $newRealtorId) {
            // Newly assigned
            $newRealtor = User::find($newRealtorId);
            if ($newRealtor) {
                $newRealtor->notify(new LeadAssignedNotification($lead));
            }

        } elseif ($oldRealtorId && !$newRealtorId) {
            // Unassigned
            $oldRealtor = User::find($oldRealtorId);
            if ($oldRealtor) {
                $oldRealtor->notify(new LeadUnassignedNotification($oldLeadSnapshot));
            }

        } elseif ($oldRealtorId && $newRealtorId && $oldRealtorId != $newRealtorId) {
            // Reassigned
            $oldRealtor = User::find($oldRealtorId);
            $newRealtor = User::find($newRealtorId);

            if ($oldRealtor) {
                $oldRealtor->notify(new LeadUnassignedNotification($oldLeadSnapshot));
            }

            if ($newRealtor) {
                $newRealtor->notify(new LeadAssignedNotification($lead));
            }
        }

        return redirect()->route('admin.leads.index')
            ->with('success', 'Lead updated successfully!');
    }

    public function dashboard()
    {
        // Get recent leads (last 5 created)
        $recentLeads = Lead::with('realtor')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // Get upcoming appoint (nearly 3 created)
        // $upcomingAppointments = Lead::where('appoint_time', '>=', now())
        // ->orderBy('appoint_time')
        // ->take(3)
        // ->get();

        $now = Carbon::now('Asia/Karachi'); // e.g. 'America/New_York'
        $upcomingAppointments = Lead::where('appoint_time', '>', $now)
            ->orderBy('appoint_time')
            ->take(3)
            ->get();

        // Calculate statistics
        $stats = [
            'total_leads' => Lead::count(),
            'total_realtors' => User::where('role', 'user')->count(),
            'buyers' => Lead::where('lead_type', 'Buyer')->count(),
            'sellers' => Lead::where('lead_type', 'Seller')->count(),
            'buyer_sellers' => Lead::where('lead_type', 'Buyer/Seller')->count(),
            'rental_listings' => Lead::where('lead_type', 'Rental (Listing)')->count(),
            'rental_tenants' => Lead::where('lead_type', 'Rental (Tenant)')->count(),
            'assigned' => Lead::where('lead_status', 'Assigned')->count(),
            'unassigned' => Lead::where('lead_status', 'Unassigned')->count(),
        ];

        return view('admin.dashboard', compact('recentLeads', 'stats', 'upcomingAppointments'));
    }

    // // Assign a lead to a realtor
    // public function assignLead(Request $request, $leadId)
    // {
    //     $lead = Lead::findOrFail($leadId);
    //     $realtor = User::findOrFail($request->realtor_id);

    //     $lead->realtor_id = $realtor->id;
    //     $lead->lead_status = 'Assigned';
    //     $lead->save();

    //     $realtor->notify(new LeadAssignedNotification($lead));

    //     return back()->with('success', 'Lead assigned and notification sent.');
    // }

    // // Unassign a lead from a realtor
    // public function unassignLead($leadId)
    // {
    //     $lead = Lead::findOrFail($leadId);
    //     $realtor = $lead->realtor;

    //     if ($realtor) {
    //         $realtor->notify(new LeadUnassignedNotification($lead));
    //     }

    //     $lead->realtor_id = null;
    //     $lead->lead_status = 'Unassigned';
    //     $lead->save();

    //     return back()->with('success', 'Lead unassigned and notification sent.');
    // }
}