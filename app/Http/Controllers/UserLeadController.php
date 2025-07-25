<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use App\Models\Report;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class UserLeadController extends Controller
{
    /**
     * Display a listing of the leads assigned to the authenticated user.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function myLeads(Request $request)
    {
        $leads = Lead::query()
            ->where('realtor_id', auth()->id())
            ->when($request->filled('lead_type'), function ($query) use ($request) {
                $query->where('lead_type', $request->lead_type);
            })
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('phone', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('user-leads-view', compact('leads'));
    }

    public function dashboard()
    {
        $user = Auth::user();
        
        // Get recent leads assigned to this realtor
        $recentAssignedLeads = Lead::where('realtor_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // Get upcoming appointments for this realtor
        $now = Carbon::now('America/New_York');
        $upcomingAppointments = Lead::where('realtor_id', $user->id)
            ->where('appoint_time', '>', $now)
            ->orderBy('appoint_time')
            ->take(3)
            ->get();

        // Get leads without reports
        $pendingReports = Lead::where('realtor_id', $user->id)
            ->whereDoesntHave('reports')
            ->orderBy('created_at', 'desc')
            ->take(3)
            ->get();

        // Calculate statistics specific to this realtor
        $stats = [
            'total_assigned' => Lead::where('realtor_id', $user->id)->count(),
            'reports_completed' => Lead::where('realtor_id', $user->id)
                ->has('reports')
                ->count(),
            'buyers' => Lead::where('realtor_id', $user->id)
                ->where('lead_type', 'Buyer')
                ->count(),
            'sellers' => Lead::where('realtor_id', $user->id)
                ->where('lead_type', 'Seller')
                ->count(),
            'rental_listings' => Lead::where('realtor_id', $user->id)
                ->where('lead_type', 'Rental (Listing)')
                ->count(),
            'rental_tenants' => Lead::where('realtor_id', $user->id)
                ->where('lead_type', 'Rental (Tenant)')
                ->count(),
            'buyer_seller' => Lead::where('realtor_id', $user->id)
                ->where('lead_type', 'Buyer/Seller')
                ->count(),
            'pending_reports' => Lead::where('realtor_id', $user->id)
                ->whereDoesntHave('reports')
                ->count(),
        ];

        return view('dashboard', compact(
            'recentAssignedLeads',
            'upcomingAppointments',
            'pendingReports',
            'stats'
        ));
    }

}