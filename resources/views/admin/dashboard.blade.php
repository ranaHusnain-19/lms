@extends('frontend.layouts.main')
@section('main-content')

<!-- Main Content -->
<main class="main">
    <div class="mt-32 sm:ml-48">
        <div class="p-4">
            <!-- Dashboard Header -->
            <div class="flex flex-col items-center justify-between mb-6 space-y-2 md:flex-row md:items-center md:space-y-0">
                <h1 class="text-2xl font-bold leading-tight text-center text-transparent sm:text-3xl bg-gradient-to-r from-cyan-600 to-blue-500 bg-clip-text md:text-left">
                    Leads Dashboard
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
                        <h2 class="text-lg font-bold text-gray-800 sm:text-xl">Recently Created Leads</h2>
                        <a href="{{ route('admin.leads.index') }}" class="text-sm text-blue-600 transition-colors duration-200 hover:text-black hover:font-bold">
                            View All →
                        </a>
                    </div>

                    <div class="overflow-x-auto">
                        <!-- Desktop Table (hidden on mobile) -->
                        <table class="hidden min-w-full divide-y divide-gray-200 sm:table">
                            <!-- Your existing table header and body -->
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Name</th>
                                    <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Type</th>
                                    <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Contact</th>
                                    <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Status</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-300">
                                @foreach($recentLeads as $lead)
                                <tr class="transition-colors hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="font-medium text-gray-900">{{ $lead->name }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span @class([
                                            'px-2 py-1 rounded-full text-xs font-semibold',
                                            'bg-blue-100 text-blue-800' => $lead->lead_type === 'Buyer',
                                            'bg-purple-100 text-purple-800' => $lead->lead_type === 'Seller',
                                            'bg-green-100 text-green-800' => $lead->lead_type === 'Rental (Tenant)',
                                            'bg-yellow-100 text-yellow-800' => $lead->lead_type === 'Rental (Listing)',
                                            'bg-gray-100 text-gray-800' => !in_array($lead->lead_type, ['Buyer', 'Seller', 'Rental (Tenant)', 'Rental (Listing)']),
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
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full 
                                            {{ $lead->lead_status === 'Assigned' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                            {{ $lead->lead_status }}
                                        </span>
                                        @if($lead->realtor)
                                        <div class="mt-1 text-xs text-gray-500">Assigned to: {{ $lead->realtor->name }}</div>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    
                        <!-- Mobile Cards (shown on mobile) -->
                        <div class="space-y-3 sm:hidden">
                            @foreach($recentLeads as $lead)
                            <div class="p-4 bg-white border border-gray-200 rounded-lg shadow-lg">
                                <!-- Name -->
                                <div class="mb-2">
                                    <div class="text-xs font-medium text-gray-500">Name</div>
                                    <div class="text-base font-semibold text-gray-900">{{ $lead->name }}</div>
                                </div>

                                <!-- Status -->
                                <div class="mb-2">
                                    <div class="mb-2 text-xs font-medium text-gray-500">Status</div>
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full 
                                        {{ $lead->lead_status === 'Assigned' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                        {{ $lead->lead_status }}
                                    </span>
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
                                        'bg-gray-100 text-gray-800' => !in_array($lead->lead_type, ['Buyer', 'Seller', 'Rental (Tenant)', 'Rental (Listing)']),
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

                                <!-- Realtor Assignment -->
                                @if($lead->realtor)
                                <div class="pt-3 mt-3 border-t border-gray-100">
                                    <div class="text-xs font-medium text-gray-500">Assigned To</div>
                                    <div class="flex items-center text-sm text-gray-600">
                                        <svg class="w-4 h-4 mr-2 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                        </svg>
                                        {{ $lead->realtor->name }}
                                    </div>
                                </div>
                                @endif
                            </div>
                            @endforeach
                        </div>
                    </div>
                    
                    <div class="p-6 mt-6 bg-white border border-gray-200 rounded-lg shadow-lg">
                        <h3 class="mb-4 text-lg font-bold text-gray-800">Upcoming Appointments</h3>
                        <div class="space-y-4">
                            @foreach($upcomingAppointments as $appointment)
                            <div class="flex items-start py-2 pl-4 border-l-4 border-blue-500">
                                <div class="flex-1">
                                    <div class="font-medium text-gray-900">{{ $appointment->name }}</div>
                                    <div class="text-sm text-gray-500">
                                        {{ \Carbon\Carbon::parse($appointment->appoint_time)->format('M j, Y g:i A') }}
                                    </div>
                                </div>
                                <div class="ml-4">
                                    <span class="px-2 py-1 text-xs font-semibold text-blue-800 bg-blue-100 rounded-full">
                                        {{ $appointment->lead_type }}
                                    </span>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
    
                <!-- Right Column - Analytics -->
                <div class="p-6 bg-white border border-gray-200 rounded-lg shadow-lg">
                    <h2 class="mb-6 text-xl font-bold text-gray-800">Leads Analytics</h2>
                    
                    <!-- Summary Stats -->
                    <div class="grid grid-cols-2 gap-4 mb-6">
                        <div class="p-4 border border-blue-100 rounded-lg bg-blue-50">
                            <div class="text-sm font-medium text-blue-600">Total Leads</div>
                            <div class="text-2xl font-bold text-blue-800 count-up" data-target="{{ $stats['total_leads'] }}">0</div>
                        </div>
                        <div class="p-4 border border-green-100 rounded-lg bg-green-50">
                            <div class="text-sm font-medium text-green-600">Total Realtors</div>
                            <div class="text-2xl font-bold text-green-800 count-up" data-target="{{ $stats['total_realtors'] }}">0</div>
                        </div>
                    </div>
    
                    <!-- Doughnut Chart -->
                    <div class="relative h-64 mb-8">
                        <canvas id="leadsChart"></canvas>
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
                        <div class="p-3 border border-indigo-100 rounded-lg bg-indigo-50">
                            <div class="text-sm font-medium text-indigo-600">Rental (Tenants)</div>
                            <div class="text-xl font-bold text-indigo-800 count-up" data-target="{{ $stats['rental_tenants'] }}">0</div>
                        </div>
                        <div class="p-3 border border-teal-100 rounded-lg bg-teal-50">
                            <div class="text-sm font-medium text-teal-600">Assigned Leads</div>
                            <div class="text-xl font-bold text-teal-800 count-up" data-target="{{ $stats['assigned'] }}">0</div>
                        </div>
                        <div class="p-3 border border-gray-200 rounded-lg bg-gray-50">
                            <div class="text-sm font-medium text-gray-600">Unassigned Leads</div>
                            <div class="text-xl font-bold text-gray-800 count-up" data-target="{{ $stats['unassigned'] }}">0</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Count-up animation
    function animateCountUp() {
        const counters = document.querySelectorAll('.count-up');
        const duration = 2000; // total duration in ms (e.g., 2 seconds)

        counters.forEach(counter => {
            const target = +counter.getAttribute('data-target');
            let count = 0;
            const increment = target / (duration / 20); // increase every 20ms

            const updateCounter = () => {
                count += increment;
                if (count < target) {
                    counter.innerText = Math.ceil(count);
                    setTimeout(updateCounter, 20); // adjust delay here for speed
                } else {
                    counter.innerText = target;
                }
            };

            updateCounter();
        });
    }


    // Initialize count-up animation
    animateCountUp();

    // Chart data from controller
    const chartData = {
        labels: ['Buyers', 'Sellers', 'Rental Listings', 'Rental Tenants', 'Assigned', 'Unassigned'],
        datasets: [{
            data: [
                {{ $stats['buyers'] }},
                {{ $stats['sellers'] }},
                {{ $stats['rental_listings'] }},
                {{ $stats['rental_tenants'] }},
                {{ $stats['assigned'] }},
                {{ $stats['unassigned'] }}
            ],
            backgroundColor: [
                '#8B5CF6', // purple
                '#F59E0B', // yellow
                '#EF4444', // red
                '#FF8DA1', // pink
                '#10B981', // green
                '#D4E157'  // lime
            ],
            borderWidth: 0
        }]
    };

    // Create chart
    const ctx = document.getElementById('leadsChart').getContext('2d');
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
                        label: function(context) {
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
