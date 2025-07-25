@extends('frontend.layouts.main')
@section('main-content')

<!-- Main Content -->
<main class="main">
    <div class="mt-32 sm:ml-48">
        <div class="p-4">
            <!-- Dashboard Header -->
            <div class="flex flex-col items-center justify-between mb-6 space-y-2 md:flex-row md:items-center md:space-y-0">
                <h1 class="text-2xl font-bold leading-tight text-center text-transparent sm:text-3xl bg-gradient-to-r from-cyan-600 to-blue-500 bg-clip-text md:text-left">
                    My Leads Dashboard
                </h1>
                <div class="text-sm text-center text-gray-500 md:text-right">
                    Developed by: Engr. Husnain
                </div>
            </div>
    
            <!-- Main Grid -->
            <div class="grid grid-cols-1 gap-4 lg:grid-cols-3">
                <!-- Left Column - Recent Leads -->
                <div class="p-6 bg-white border border-gray-200 rounded-lg shadow-lg lg:col-span-2">
                    <div class="flex flex-col items-start justify-between mb-4 space-y-2 sm:flex-row sm:items-center sm:space-y-0">
                        <h2 class="text-lg font-bold text-gray-800 sm:text-xl">My Recently Assigned Leads</h2>
                        <a href="{{ route('leads.index') }}" class="text-sm text-blue-600 transition-colors duration-200 hover:text-black hover:font-bold">
                            View All →
                        </a>
                    </div>

                    <div class="overflow-x-auto">
                        <!-- Desktop Table (hidden on mobile) -->
                        <table class="hidden min-w-full divide-y divide-gray-200 sm:table">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Name</th>
                                    <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Type</th>
                                    <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Contact</th>
                                    {{-- <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Status</th> --}}
                                    <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Report</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-300">
                                @foreach($recentAssignedLeads as $lead)
                                <tr class="transition-colors hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="font-medium text-gray-900">{{ $lead->name }}</div>
                                        {{-- <div class="text-xs text-gray-500">
                                            Assigned: {{ $lead->created_at->diffForHumans() }}
                                        </div> --}}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span @class([
                                            'px-2 py-1 rounded-full text-xs font-semibold',
                                            'bg-violet-100 text-violet-800' => $lead->lead_type === 'Buyer',
                                            'bg-purple-100 text-purple-800' => $lead->lead_type === 'Seller',
                                            'bg-green-100 text-green-800' => $lead->lead_type === 'Rental (Tenant)',
                                            'bg-yellow-100 text-yellow-800' => $lead->lead_type === 'Rental (Listing)',
                                            'bg-lime-100 text-lime-800' => !in_array($lead->lead_type, ['Buyer', 'Seller', 'Rental (Tenant)', 'Rental (Listing)']),
                                        ])>
                                            {{ $lead->lead_type }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-500">{{ $lead->phone }}</div>
                                        @if($lead->email)
                                        <div class="text-sm text-gray-500">{{ $lead->email }}</div>
                                        @endif
                                    </td>
                                    {{-- <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 py-1 text-xs font-semibold text-gray-800 bg-gray-100 rounded-full">
                                            {{ $lead->lead_status }}
                                        </span>
                                    </td> --}}
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if($lead->reports->count() > 0)
                                            <a href="{{ route('user.reports.show', $lead->id) }}" 
                                               class="inline-flex items-center text-xs text-purple-600 hover:underline">
                                               <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                                </svg>
                                                View Report
                                            </a>
                                        @else
                                            <a href="{{ route('user.reports.create', ['lead' => $lead->id]) }}" class="inline-flex items-center text-sm text-blue-600 hover:underline">
                                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                                </svg>
                                                Create Report
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    
                        <!-- Mobile Cards (shown on mobile) -->
                        <div class="space-y-3 sm:hidden">
                            @foreach($recentAssignedLeads as $lead)
                            <div class="p-4 bg-white border border-gray-200 rounded-lg shadow-lg">
                                <!-- Name -->
                                <div class="mb-2">
                                    <div class="text-xs font-medium text-gray-500">Name</div>
                                    <div class="text-base font-semibold text-gray-900">{{ $lead->name }}</div>
                                </div>

                                <!-- Status + Assigned Time -->
                                <div class="mb-2">
                                    <div class="mb-2 text-xs font-medium text-gray-500">Status</div>
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="px-2 py-1 text-xs font-semibold text-pink-800 bg-pink-100 rounded-full">
                                            Assigned
                                        </span>
                                        {{-- <span class="text-xs text-gray-500">
                                            {{ $lead->created_at->diffForHumans() }}
                                        </span> --}}
                                    </div>
                                </div>

                                <!-- Type -->
                                <div class="mb-2">
                                    <div class="mb-2 text-xs font-medium text-gray-500">Type</div>
                                    <span @class([
                                        'px-2.5 py-1 rounded-full text-xs font-semibold inline-flex items-center',
                                        'bg-blue-100 text-blue-800' => $lead->lead_type === 'Buyer',
                                        'bg-purple-100 text-purple-800' => $lead->lead_type === 'Seller',
                                        'bg-green-100 text-green-800' => $lead->lead_type === 'Rental (Tenant)',
                                        'bg-yellow-100 text-yellow-800' => $lead->lead_type === 'Rental (Listing)',
                                        'bg-lime-100 text-lime-800' => !in_array($lead->lead_type, ['Buyer', 'Seller', 'Rental (Tenant)', 'Rental (Listing)']),
                                    ])>
                                        {{ $lead->lead_type }}
                                    </span>
                                </div>

                                <!-- Phone -->
                                <div class="mb-2">
                                    <div class="text-xs font-medium text-gray-500">Phone</div>
                                    <div class="flex items-center text-sm text-gray-600">
                                        <svg class="w-4 h-4 mr-2 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                        </svg>
                                        {{ $lead->phone }}
                                    </div>
                                </div>

                                <!-- Email -->
                                @if($lead->email)
                                <div class="mb-2">
                                    <div class="text-xs font-medium text-gray-500">Email</div>
                                    <div class="flex items-center text-sm text-gray-600">
                                        <svg class="w-4 h-4 mr-2 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                        </svg>
                                        {{ $lead->email }}
                                    </div>
                                </div>
                                @endif

                                <!-- Report Status -->
                                <div class="pt-3 mt-3 border-t border-gray-200">
                                    <div class="flex items-center justify-between mb-1 text-xs font-medium text-gray-500">
                                        <span class="flex items-center">
                                            Report Status
                                            @if($lead->reports->count() > 0)
                                                <span class="ml-2 bg-green-100 text-green-800 px-2.5 py-0.5 rounded-lg text-xs font-semibold">
                                                    Submitted
                                                </span>
                                            @else
                                                <span class="ml-2 bg-red-100 text-red-800 px-2.5 py-0.5 rounded-lg text-xs font-semibold">
                                                    Unsubmitted
                                                </span>
                                            @endif
                                        </span>
                                    </div>

                                    <div class="flex items-center justify-between mt-1 text-sm">
                                        @if($lead->reports->count() > 0)
                                            <!-- View Report Button (left) -->
                                            <a href="{{ route('user.reports.show', $lead->id) }}" 
                                            class="flex items-center font-medium text-purple-600 hover:underline">
                                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                                </svg>
                                                View Report
                                            </a>
                                        @else
                                            <!-- Empty space to keep layout consistent -->
                                            <span></span>
                                        @endif

                                        <!-- Create Report Button (right) -->
                                        <a href="{{ route('user.reports.create', ['lead' => $lead->id]) }}" 
                                        class="flex items-center font-medium text-blue-600 hover:underline">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                            </svg>
                                            Create Report
                                        </a>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    
                    <div class="p-6 mt-6 bg-white border border-gray-200 rounded-lg shadow-lg">
                        <h3 class="mb-4 text-lg font-bold text-gray-800">My Upcoming Appointments</h3>
                        <div class="space-y-4">
                            @forelse($upcomingAppointments as $appointment)
                            <div class="flex items-start py-2 pl-4 border-l-4 border-blue-500">
                                <div class="flex-1">
                                    <div class="font-medium text-gray-900">{{ $appointment->name }}</div>
                                    <div class="text-sm text-gray-500">
                                        {{ \Carbon\Carbon::parse($appointment->appoint_time)->format('M j, Y g:i A') }}
                                        {{-- ({{ \Carbon\Carbon::parse($appointment->appoint_time)->diffForHumans() }}) --}}
                                    </div>
                                    <div class="mt-1">
                                        <span class="px-2 py-1 text-xs font-semibold text-green-800 bg-green-100 rounded-full">
                                            {{ $appointment->lead_status }}
                                        </span>
                                    </div>
                                </div>
                                <div class="ml-4">
                                    <span class="px-2 py-1 text-xs font-semibold text-gray-800 bg-gray-100 rounded-full">
                                        {{ $appointment->lead_type }}
                                    </span>
                                </div>
                            </div>
                            @empty
                            <div class="p-4 text-center text-gray-500 rounded-lg bg-gray-50">
                                No upcoming appointments scheduled
                            </div>
                            @endforelse
                        </div>
                    </div>
                </div>
    
                <!-- Right Column - Analytics -->
                <div class="p-6 bg-white border border-gray-200 rounded-lg shadow-lg">
                    <h2 class="mb-6 text-xl font-bold text-gray-800">My Leads Overview</h2>
                    
                    <!-- Summary Stats -->
                    <div class="grid grid-cols-2 gap-4 mb-6">
                        <div class="p-4 border border-blue-100 rounded-lg bg-blue-50">
                            <div class="text-sm font-medium text-blue-600">Total Assigned</div>
                            <div class="text-2xl font-bold text-blue-800 count-up" data-target="{{ $stats['total_assigned'] }}">0</div>
                        </div>
                        <div class="p-4 border border-green-100 rounded-lg bg-green-50">
                            <div class="text-sm font-medium text-green-600">Reports Submitted</div>
                            
                            <div class="flex items-baseline space-x-2">
                                <div class="text-2xl font-bold text-green-800 count-up" data-target="{{ $stats['reports_completed'] }}">
                                    0
                                </div>
                                <div class="text-sm font-semibold text-green-700">
                                    ({{ round(($stats['reports_completed'] / max($stats['total_assigned'], 1)) * 100) }}% )
                                </div>
                            </div>                            
                            {{-- <div class="mt-1 text-xs text-green-700">
                                {{ round(($stats['reports_completed'] / max($stats['total_assigned'], 1)) * 100) }}% Completion
                            </div> --}}
                        </div>
                    </div>
    
                    <!-- Doughnut Chart -->
                    <div class="relative h-64 mb-8">
                        <canvas id="myLeadsChart"></canvas>
                    </div>
    
                    <!-- Detailed Stats -->
                    <div class="grid grid-cols-2 gap-4">
                        <div class="p-3 border border-purple-100 rounded-lg bg-purple-50">
                            <div class="text-sm font-medium text-purple-600">Buyers</div>
                            <div class="text-xl font-bold text-purple-800 count-up" data-target="{{ $stats['buyers'] }}">0</div>
                        </div>
                        <div class="p-3 border border-yellow-100 rounded-lg bg-yellow-50">
                            <div class="text-sm font-medium text-yellow-600">Sellers</div>
                            <div class="text-xl font-bold text-yellow-800 count-up" data-target="{{ $stats['sellers'] }}">0</div>
                        </div>
                        <div class="p-3 border border-red-100 rounded-lg bg-red-50">
                            <div class="text-sm font-medium text-red-600">Rental (Listings)</div>
                            <div class="text-xl font-bold text-red-800 count-up" data-target="{{ $stats['rental_listings'] }}">0</div>
                        </div>
                        <div class="p-3 border border-pink-100 rounded-lg bg-pink-50">
                            <div class="text-sm font-medium text-pink-600">Rental (Tenants)</div>
                            <div class="text-xl font-bold text-pink-800 count-up" data-target="{{ $stats['rental_tenants'] }}">0</div>
                        </div>
                        <div class="p-3 border border-teal-100 rounded-lg bg-teal-50">
                            <div class="text-sm font-medium text-teal-600">Buyer/Seller</div>
                            <div class="text-xl font-bold text-teal-800 count-up" data-target="{{ $stats['buyer_seller'] }}">0</div>
                        </div>
                        <div class="p-3 border border-lime-100 rounded-lg bg-lime-50">
                            <div class="text-sm font-medium text-lime-600">Pending Reports</div>
                            <div class="text-xl font-bold text-lime-800 count-up" data-target="{{ $stats['pending_reports'] }}">0</div>
                        </div>
                    </div>

                    <!-- Pending Reports Section -->
                    <div class="mt-6">
                        <h3 class="mb-3 text-lg font-bold text-gray-800">Pending Reports</h3>
                        @if(count($pendingReports) > 0)
                            <div class="space-y-2">
                                @foreach($pendingReports as $lead)
                                <div class="flex items-center justify-between p-3 border border-red-100 rounded-lg bg-red-50">
                                    <div>
                                        <div class="font-medium text-red-800">{{ $lead->name }}</div>
                                        {{-- <div class="text-xs text-red-600">Assigned {{ $lead->created_at->diffForHumans() }}</div> --}}
                                    </div>
                                    <a href="{{ route('user.reports.create', ['lead' => $lead->id]) }}" 
                                       class="px-3 py-1 text-xs font-semibold text-white bg-red-500 rounded-full hover:bg-red-600">
                                        Create Report
                                    </a>
                                </div>
                                @endforeach
                            </div>
                        @else
                            <div class="p-3 text-center text-green-700 rounded-lg bg-green-50">
                                All reports are up to date!
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection

<script>
document.addEventListener('DOMContentLoaded', function () {
    // Count-up animation
    function animateCountUp() {
        const counters = document.querySelectorAll('.count-up');
        const duration = 2000;

        counters.forEach(counter => {
            const target = +counter.getAttribute('data-target');
            let count = 0;
            const increment = target / (duration / 20);

            const updateCounter = () => {
                count += increment;
                if (count < target) {
                    counter.innerText = Math.ceil(count);
                    setTimeout(updateCounter, 20);
                } else {
                    counter.innerText = target;
                }
            };

            updateCounter();
        });
    }

    animateCountUp();

    // Updated chart data for user's leads
    const chartData = {
        labels: ['Buyers', 'Sellers', 'Rental Listings', 'Rental Tenants', 'Buyer/Seller', 'Pending Reports'],
        datasets: [{
            data: [
                {{ $stats['buyers'] }},
                {{ $stats['sellers'] }},
                {{ $stats['rental_listings'] }},
                {{ $stats['rental_tenants'] }},
                {{ $stats['buyer_seller'] }},
                {{ $stats['pending_reports'] }}
            ],
            backgroundColor: [
                '#8B5CF6', // purple
                '#F59E0B', // yellow
                '#EF4444', // red
                '#FF8DA1', // pink
                '#14B8A6', // teal
                '#D4E157'  // orange
            ],
            borderWidth: 0
        }]
    };

    // Create chart
    const ctx = document.getElementById('myLeadsChart').getContext('2d');
    const leadsChart = new Chart(ctx, {
        type: 'doughnut',
        data: chartData,
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '70%',
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        boxWidth: 12,
                        padding: 20
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function (context) {
                            let label = context.label || '';
                            let value = context.raw || 0;
                            let total = context.dataset.data.reduce((a, b) => a + b, 0);
                            let percentage = Math.round((value / total) * 100);
                            return `${label}: ${value} (${percentage}%)`;
                        }
                    }
                }
            },
            animation: {
                animateScale: true,
                animateRotate: true
            }
        }
    });
});
</script>
