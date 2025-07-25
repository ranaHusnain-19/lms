<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\Lead;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\User;
use App\Notifications\ReportSubmittedNotification;

class ReportController extends Controller
{
    public function create(Lead $lead)
    {
        return view('user-create-reports', compact('lead'));
    }

    public function store(Request $request, Lead $lead)
    {
        $validated = $request->validate([
            'contact_date_time' => 'required|string',
            'report_type' => ['required', Rule::in(['initial_contact', 'subsequent_contact'])],
            'initial_contact_result' => [
                Rule::requiredIf($request->report_type === 'initial_contact'),
                Rule::in(['Y', 'N'])
            ],
            'report_content' => 'required|string|max:5000',
        ]);

        // Explicitly set initial_contact_result to null if not initial_contact
        if ($validated['report_type'] !== 'initial_contact') {
            $validated['initial_contact_result'] = null;
        }

        $report = $lead->reports()->create([
            'realtor_id' => auth()->id(),
            'contact_date_time' => $validated['contact_date_time'],
            'report_type' => $validated['report_type'],
            'initial_contact_result' => $validated['initial_contact_result'] ?? null,
            'report_content' => $validated['report_content']
        ]);

        // Send email to Admin (assuming role = 'admin')
        $admins = \App\Models\User::where('role', 'admin')->get();
        foreach ($admins as $admin) {
            $admin->notify(new ReportSubmittedNotification($lead, $report));
        }

        return redirect()->route('user.reports.show', $lead)
            ->with('success', 'Report submitted successfully!');
    }

    //for Realtor
    public function show($leadId)
    {
        $lead = Lead::with(['reports' => function($query) {
            $query->orderBy('created_at', 'desc');
        }])->findOrFail($leadId);

        // Check if the authenticated user is assigned to the lead
        if (auth()->user()->id !== $lead->realtor_id) {
            abort(403, 'Unauthorized: You are not assigned to this lead.');
        }

        return view('view-reports', compact('lead'));
    }

    //for Admin
    public function adminIndex($lead_Id)
    {
        $lead = Lead::with(['reports' => function($query) {
            $query->orderBy('created_at', 'desc');
        }])->findOrFail($lead_Id);

        return view('admin.reports.index', compact('lead'));
    }
}