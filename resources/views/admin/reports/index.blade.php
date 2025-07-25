@extends('frontend.layouts.main')
@section('main-content')

<main class="min-h-screen py-8 bg-gray-50 sm:py-12 lg:py-16">
    <div class="px-4 mx-auto mt-24 sm:ml-48 max-w-7xl sm:px-6 lg:px-8">
        <!-- Page Header -->
        <div class="flex flex-col items-center justify-between mb-4 text-center md:flex-row md:items-start md:justify-center">
            <div class="md:text-center">
                <h1 class="text-3xl font-bold leading-tight text-gray-900 sm:text-4xl">
                    <span class="text-transparent bg-gradient-to-r from-cyan-600 to-blue-500 bg-clip-text">
                        Report Details
                    </span>
                </h1>
                <p class="max-w-2xl mt-2 text-gray-600 text-md">
                    <svg xmlns="http://www.w3.org/2000/svg" class="inline w-5 h-5 mr-1 -mt-1 text-cyan-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                    View all reports for <strong>{{ $lead->name }} → {{ $lead->lead_type }} </strong>
                    <span class="block mt-1 text-sm text-gray-500">developed by Engr. Husnain</span>
                </p>
            </div>
        </div>
        
        <!-- Reports List -->
        @if($lead->reports->isEmpty())
            <div class="px-4 py-12 text-center rounded-lg shadow-sm bg-blue-50">
                <svg class="w-24 h-24 mx-auto text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <h3 class="mt-2 text-lg font-medium text-gray-900">No reports found</h3>
                <p class="mt-1 text-sm text-gray-500">
                    No reports have been submitted for this lead yet.
                </p>
            </div>
            @else
            <!-- Reports List -->
            @foreach($lead->reports as $report)
                <div class="mb-4 overflow-hidden bg-white border border-gray-200 shadow-md sm:rounded-lg">
                    <!-- Card Header -->
                    <div class="px-4 py-5 border-b border-gray-400 sm:px-6">
                        <div class="flex flex-col space-y-2 sm:flex-row sm:justify-between sm:space-y-0">
                            <h3 class="text-lg font-semibold leading-6 text-gray-800 sm:text-xl">
                                <span class="block sm:inline">{{ $loop->iteration }} - {{ ucfirst(str_replace('_', ' ', $report->report_type)) }}</span>
                            </h3>
                            <span class="self-start text-sm text-gray-500 sm:self-center">
                                {{ $report->created_at->format('M j, Y g:i A') }}
                            </span>
                        </div>
                    </div>
                    
                    <!-- Card Body -->
                    <div class="px-4 py-5 sm:p-6">
                        <div class="grid grid-cols-1 gap-6 sm:grid-cols-3">
                            <!-- Realtor Info -->
                            <div class="flex items-start space-x-4">
                                <svg class="flex-shrink-0 w-5 h-5 mt-0.5 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                                <div>
                                    <p class="text-xs font-medium text-gray-500">Realtor</p>
                                    <p class="text-sm font-medium text-gray-700">{{ $report->realtor->name }}</p>
                                </div>
                            </div>
                            
                            <!-- Contact Date/Time -->
                            <div class="flex items-start space-x-4">
                                <svg class="flex-shrink-0 w-5 h-5 mt-0.5 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                <div>
                                    <p class="text-xs font-medium text-gray-500">Contact Date/Time</p>
                                    <p class="text-sm font-medium text-gray-700">{{ $report->contact_date_time ? \Carbon\Carbon::parse($report->contact_date_time)->format('M j, Y g:i A') : 'N/A'}}</p>
                                </div>
                            </div>
                            
                            <!-- Report Type -->
                            <div class="flex items-start space-x-4">
                                <svg class="flex-shrink-0 w-5 h-5 mt-0.5 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                <div>
                                    <p class="text-xs font-medium text-gray-500">Report Type</p>
                                    <div class="flex items-center">
                                        <p class="text-sm font-medium text-gray-700">
                                            {{ ucfirst(str_replace('_', ' ', $report->report_type)) }}
                                        </p>
                                        @if($report->report_type === 'initial_contact')
                                            <span class="ml-2 px-2 py-0.5 text-xs font-medium rounded-full 
                                                {{ $report->initial_contact_result === 'Y' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                                {{ $report->initial_contact_result === 'Y' ? 'Successful' : 'Unsuccessful' }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Report Content -->
                        <div class="mt-4">
                            <div class="flex items-center mb-4">
                                <svg class="w-5 h-5 mr-2 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z" />
                                </svg>
                                <h4 class="text-lg font-medium text-gray-900">Report Content</h4>
                            </div>
                            <div class="p-4 border border-gray-200 rounded-md bg-gray-50">
                                <div class="prose max-w-none">
                                    {!! $report->report_content !!}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        @endif
 
        <!-- Back Button -->
        <div class="mt-6 text-right">
            <a href="{{ route('admin.leads.index') }}" class="inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 transition-colors duration-200 bg-white border border-gray-300 rounded-md shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-cyan-500">
                <svg class="w-4 h-4 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Back to Leads
            </a>
        </div>
    </div>
</main>
@endsection