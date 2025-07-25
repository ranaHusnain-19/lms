@extends('frontend.layouts.main')
@section('main-content')

<main class="min-h-screen py-8 bg-gray-50 font-galano">
    <div class="px-4 mx-auto mt-24 sm:ml-48 max-w-7xl sm:px-6 lg:px-8">
        <!-- Page Header -->
        <div class="flex flex-col items-center justify-between pt-4 mb-4 text-center md:flex-row md:items-start md:justify-center">
            <div class="md:text-center">
                <h1 class="text-3xl font-bold leading-tight text-gray-900 sm:text-4xl">
                    <span class="text-transparent bg-gradient-to-r from-cyan-600 to-blue-500 bg-clip-text">
                        Leads Management
                    </span>
                </h1>
                <p class="max-w-2xl mt-2 text-gray-600 text-md">
                    <svg xmlns="http://www.w3.org/2000/svg" class="inline w-5 h-5 mr-1 -mt-1 text-cyan-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                    View and manage all your leads in one centralized dashboard
                    <span class="block mt-1 text-sm text-gray-500">developed by Engr. Husnain</span>
                </p>
            </div>
        </div>
        <!-- Filters -->
        <div class="mb-6 bg-white border border-gray-200 shadow-md rounded-xl">
            <div class="relative p-4 border-b border-gray-400">
                <h3 class="text-lg font-semibold leading-6 text-gray-900">Filters</h3>
                <!-- Color bar -->
                <div class="absolute bottom-0 left-0 w-full h-1 bg-cyan-500 rounded-b-xl"></div>
            </div>
            <div class="p-6">
                <form method="GET" action="{{ route('admin.leads.index') }}" class="grid grid-cols-1 gap-6 sm:grid-cols-3">
                    <!-- Status Dropdown -->
                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
                        <select id="status" name="status"
                            class="block w-full px-3 py-2 mt-1 bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-cyan-500 focus:border-cyan-500 sm:text-sm">
                            <option value="">All Statuses</option>
                            <option value="Assigned" {{ request('status') == 'Assigned' ? 'selected' : '' }}>Assigned</option>
                            <option value="Unassigned" {{ request('status') == 'Unassigned' ? 'selected' : '' }}>Unassigned</option>
                        </select>
                    </div>
        
                    <!-- Lead Type Dropdown -->
                    <div>
                        <label for="lead_type" class="block text-sm font-medium text-gray-700">Lead Type</label>
                        <select id="lead_type" name="lead_type"
                            class="block w-full px-3 py-2 mt-1 bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-cyan-500 focus:border-cyan-500 sm:text-sm">
                            <option value="">All Types</option>
                            <option value="Buyer" {{ request('lead_type') == 'Buyer' ? 'selected' : '' }}>Buyer</option>
                            <option value="Seller" {{ request('lead_type') == 'Seller' ? 'selected' : '' }}>Seller</option>
                            <option value="Buyer/Seller" {{ request('lead_type') == 'Buyer/Seller' ? 'selected' : '' }}>Buyer/Seller</option>
                            <option value="Rental (Tenant)" {{ request('lead_type') == 'Rental (Tenant)' ? 'selected' : '' }}>Rental (Tenant)</option>
                            <option value="Rental (Listing)" {{ request('lead_type') == 'Rental (Listing)' ? 'selected' : '' }}>Rental (Listing)</option>
                        </select>
                    </div>
        
                    <!-- Search Field -->
                    <div>
                        <label for="search" class="block text-sm font-medium text-gray-700">Search</label>
                        <input type="text" name="search" id="search" value="{{ request('search') }}"
                            class="block w-full px-3 py-2 mt-1 bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-cyan-500 focus:border-cyan-500 sm:text-sm"
                            placeholder="Name, phone, email...">
                    </div>
        
                    <!-- Buttons -->
                    <div class="flex flex-wrap items-end gap-4 sm:col-span-3">
                        <button type="submit"
                            class="px-5 py-2 text-sm font-medium text-white transition-colors duration-200 border border-transparent rounded-md shadow-sm bg-cyan-600 hover:bg-cyan-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-cyan-500">
                            Apply Filters
                        </button>
                        <a href="{{ route('admin.leads.index') }}"
                            class="px-5 py-2 text-sm font-medium text-gray-700 transition-colors duration-200 bg-white border border-gray-300 rounded-md shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-cyan-500">
                            Reset
                        </a>
                    </div>
                </form>
            </div>
        </div>
        <!-- Leads List -->
        <div class="overflow-hidden bg-white border border-gray-200 shadow-md sm:rounded-lg">
            <div class="px-4 py-5 border-b border-gray-400 sm:px-6">
                <div class="flex flex-col justify-between sm:flex-row sm:items-center">
                    <h3 class="text-xl font-bold leading-6 text-gray-900">Recent Leads</h3>
                    <div class="flex items-center mt-2 sm:mt-0">
                        <p class="text-sm text-gray-500">
                            Showing {{ $leads->firstItem() }} to {{ $leads->lastItem() }} of {{ $leads->total() }} results
                        </p>
                        @if(request()->hasAny(['status', 'lead_type', 'search']))
                        <span class="px-2 py-1 ml-2 text-xs font-bold rounded-sm text-cyan-700 bg-cyan-100">
                            Filtered
                        </span>
                        @endif
                    </div>
                </div>
            </div>
            
            @if($leads->isEmpty())
            <div class="px-4 py-12 text-center">
                <svg class="w-24 h-24 mx-auto text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <h3 class="mt-2 text-sm font-medium text-gray-900">No leads found</h3>
                <p class="mt-1 text-sm text-gray-500">
                    @if(request()->hasAny(['status', 'lead_type', 'search']))
                    Try adjusting your filters or search criteria.
                    @else
                    Get started by creating a new lead.
                    @endif
                </p>
                <div class="mt-6">
                    <a href="{{ route('admin.leads.create') }}" class="inline-flex items-center px-4 py-2 text-sm font-medium text-white border border-transparent rounded-md shadow-sm bg-cyan-600 hover:bg-cyan-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-cyan-500">
                        <svg class="w-5 h-5 mr-2 -ml-1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" />
                        </svg>
                        Create New Lead
                    </a>
                </div>
            </div>
            @else
            <ul class="divide-y divide-gray-500">
                @foreach($leads as $lead)
                <li class="px-4 py-5 transition-all duration-150 hover:bg-gray-50" x-data="{ expanded: false }">
                    <!-- Main Grid Layout -->
                    <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                        <!-- Column 1: Lead Info -->
                        <div class="space-y-4 md:col-span-8">  <!-- Increased space-y from 3 to 4 -->
                            <!-- Name and Status Row -->
                            <div class="flex flex-col space-y-3 sm:flex-row sm:space-y-0 sm:items-baseline">  <!-- Increased space-y from 2 to 3 -->
                                <h3 class="mr-4 text-xl font-semibold text-gray-900">  <!-- Increased text size from lg to xl and added right margin -->
                                    {{ $lead->name }}
                                </h3>
                                <div class="flex flex-wrap items-center gap-3">  <!-- Changed from space-x-2 to gap-3 for better spacing -->
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                        {{ $lead->lead_status === 'Assigned' ? 'bg-green-100 text-green-800' : '' }}
                                        {{ $lead->lead_status === 'Unassigned' ? 'bg-yellow-100 text-yellow-800' : '' }}">
                                        {{ $lead->lead_status }}
                                    </span>
                                    @if($lead->realtor)
                                    <span class="text-sm text-gray-500">
                                        (Assigned to: {{ $lead->realtor->name }})
                                    </span>
                                    @endif
                                </div>
                            </div>
                            
                            <!-- Contact Info Grid -->
                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">  <!-- Increased gap from 3 to 4 -->
                                <!-- Lead Type -->
                                <div class="flex items-center space-x-3">  <!-- Increased space-x from 2 to 3 -->
                                    <div>
                                        <p class="text-xs font-medium text-gray-500">Lead Type</p>
                                        <p class="text-sm text-gray-700">{{ $lead->lead_type }}</p>
                                    </div>
                                </div>
                                
                                <!-- Phone -->
                                <div class="flex items-center space-x-3">  <!-- Increased space-x from 2 to 3 -->
                                    <div>
                                        <p class="text-xs font-medium text-gray-500">Phone</p>
                                        <p class="text-sm text-gray-700">{{ $lead->phone }}</p>
                                    </div>
                                </div>
                                
                                <!-- Email -->
                                @if($lead->email)
                                <div class="flex items-center space-x-3">  <!-- Increased space-x from 2 to 3 -->
                                    <div>
                                        <p class="text-xs font-medium text-gray-500">Email</p>
                                        <p class="text-sm text-gray-700 truncate">{{ $lead->email }}</p>
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>
                        
                        <!-- Column 2: Actions -->
                        <div class="flex items-center justify-end mb-4 space-x-4 md:col-span-4">  <!-- Increased space-x from 3 to 4 -->
                            <a href="{{ route('admin.leads.edit', $lead->id) }}" class="inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 transition-colors duration-200 bg-white border border-gray-300 rounded-md shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-cyan-500">
                                <svg class="w-4 h-4 mr-2 text-gray-700" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                                Edit
                            </a>
                            <a href="{{ route('admin.leads.reports', $lead->id) }}" 
                                class="inline-flex items-center px-4 py-2 text-sm font-medium text-white transition-colors duration-200 border border-transparent rounded-md shadow-sm bg-cyan-600 hover:bg-cyan-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-cyan-500">
                                    <svg class="w-4 h-4 mr-2 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                    Report Log
                            </a>
                        </div>
                    </div>
                    
                    <!-- Additional Details Section -->
                    <div class="mt-5">  <!-- Increased mt from 4 to 5 -->
                        <button @click="expanded = !expanded" class="flex items-center justify-between w-full px-4 py-2 text-sm font-medium text-left text-gray-700 bg-gray-100 rounded-md hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500">
                            <span class="flex items-center">
                                <svg class="w-5 h-5 mr-3 text-gray-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">  <!-- Increased mr from 2 to 3 -->
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                                </svg>
                                View Additional Details
                            </span>
                            <svg class="w-5 h-5 text-gray-500 transition-transform duration-200 transform" 
                                 :class="{ 'rotate-180': expanded }" 
                                 xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>
                        
                        <div class="mt-4" x-show="expanded" x-collapse>  <!-- Increased mt from 3 to 4 -->
                            <div class="grid grid-cols-1 gap-5 p-4 bg-white border border-gray-200 rounded-md shadow-sm sm:grid-cols-2">  <!-- Increased gap from 4 to 5 -->
                                <!-- Address -->
                                <div class="flex items-start space-x-4">  <!-- Increased space-x from 3 to 4 -->
                                    <svg class="flex-shrink-0 w-5 h-5 mt-0.5 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    <div class="space-y-1">
                                        <p class="text-xs font-medium text-gray-500">Address</p>
                                        <p class="text-sm text-gray-700">{{ $lead->address ?? 'N/A' }}</p>
                                    </div>
                                </div>
                                
                                <!-- Zillow Estimate -->
                                <div class="flex items-start space-x-4">  <!-- Increased space-x from 3 to 4 -->
                                    <svg class="flex-shrink-0 w-5 h-5 mt-0.5 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <div class="space-y-1">
                                        <p class="text-xs font-medium text-gray-500">Zillow Estimate</p>
                                        <p class="text-sm text-gray-700">
                                            @php
                                                $estimate = $lead->zillow_estimate;
                                    
                                                if (is_numeric($estimate)) {
                                                    echo '$' . number_format((float)$estimate);
                                                } elseif (preg_match('/^\s*(\d+)\s*-\s*(\d+)\s*$/', $estimate, $matches)) {
                                                    echo '$' . number_format((float)$matches[1]) . ' - $' . number_format((float)$matches[2]);
                                                } else {
                                                    echo $estimate ?? 'N/A';
                                                }
                                            @endphp
                                        </p>
                                    </div>
                                </div>
                                
                                <!-- Appointment Time -->
                                <div class="flex items-start space-x-4">  <!-- Increased space-x from 3 to 4 -->
                                    <svg class="flex-shrink-0 w-5 h-5 mt-0.5 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    <div class="space-y-1">
                                        <p class="text-xs font-medium text-gray-500">Appointment Time</p>
                                        <p class="text-sm text-gray-700">{{ $lead->appoint_time ? \Carbon\Carbon::parse($lead->appoint_time)->format('M j, Y g:i A') : 'N/A' }}</p>
                                    </div>
                                </div>
                                
                                <!-- Owner Occupied -->
                                <div class="flex items-start space-x-4">  <!-- Increased space-x from 3 to 4 -->
                                    <svg class="flex-shrink-0 w-5 h-5 mt-0.5 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                    <div class="space-y-1">
                                        <p class="text-xs font-medium text-gray-500">Owner Occupied</p>
                                        <p class="text-sm text-gray-700">{{ $lead->owner_occupied ?? 'N/A' }}</p>
                                    </div>
                                </div>
                                
                                <!-- Tenant Present -->
                                <div class="flex items-start space-x-4">  <!-- Increased space-x from 3 to 4 -->
                                    <svg class="flex-shrink-0 w-5 h-5 mt-0.5 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                    </svg>
                                    <div class="space-y-1">
                                        <p class="text-xs font-medium text-gray-500">Tenant Present</p>
                                        <p class="text-sm text-gray-700">{{ $lead->tenant_present ?? 'N/A' }}</p>
                                    </div>
                                </div>
                                
                                <!-- Property Ownership -->
                                <div class="flex items-start space-x-4">  <!-- Increased space-x from 3 to 4 -->
                                    <svg class="flex-shrink-0 w-5 h-5 mt-0.5 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                                    </svg>
                                    <div class="space-y-1">
                                        <p class="text-xs font-medium text-gray-500">Property Ownership</p>
                                        <p class="text-sm text-gray-700">{{ $lead->property_ownership ?? 'N/A' }}</p>
                                    </div>
                                </div>

                                <!-- Time Frame to Sell -->
                                <div class="flex items-start space-x-4">
                                    <svg class="flex-shrink-0 w-5 h-5 mt-0.5 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <div class="space-y-1">
                                        <p class="text-xs font-medium text-gray-500">Time Frame to Sell</p>
                                        <p class="text-sm text-gray-700">{{ $lead->time_frame_to_sell ?? 'N/A' }}</p>
                                    </div>
                                </div>

                                <!-- Lead Generator Name -->
                                <div class="flex items-start space-x-4">
                                    <svg class="flex-shrink-0 w-5 h-5 mt-0.5 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                    <div class="space-y-1">
                                        <p class="text-xs font-medium text-gray-500">Lead Generator</p>
                                        <p class="text-sm text-gray-700">{{ $lead->lead_generator_name ?? 'N/A' }}</p>
                                    </div>
                                </div>
                                
                                <!-- Additional Notes -->
                                <div class="sm:col-span-2">
                                    <div class="flex space-x-4">  <!-- Increased space-x from 3 to 4 -->
                                        <svg class="flex-shrink-0 w-5 h-5 mt-0.5 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z" />
                                        </svg>
                                        <div class="space-y-1">
                                            <p class="text-xs font-medium text-gray-500">Additional Notes</p>
                                            <p class="text-sm text-gray-700 whitespace-pre-line">{{ $lead->additional_notes ?? 'No notes available' }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </li>
                @endforeach
            </ul>
            @endif
            
            <!-- Pagination -->
            @if($leads->hasPages())
            <div class="px-4 py-3 bg-grey-50 sm:px-6">
                {{ $leads->withQueryString()->links() }}
            </div>
            @endif
        </div>
    </div>
</main>

@endsection