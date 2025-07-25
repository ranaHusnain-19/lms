@extends('frontend.layouts.main')
@section('main-content')

<main class="min-h-screen py-8 bg-gray-50 sm:py-12 lg:py-16">
    <div class="px-4 mx-auto mt-24 sm:ml-48 max-w-7xl sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto">
            <!-- Form Header -->
            <div class="mb-4 text-center">
               <h1 class="text-3xl font-bold leading-tight text-transparent bg-gradient-to-r from-cyan-600 to-blue-500 bg-clip-text sm:text-4xl">
                    Let's Create a Report for
                </h1>
                <div class="mt-3">
                    <span class="inline-block px-2 py-1 text-lg italic font-semibold tracking-wide text-black bg-blue-100 rounded">
                        {{ $lead->name }} → {{ $lead->lead_type }}
                    </span>
                </div>
                <p class="mt-2 text-lg text-gray-600">Fill in the details below to create a new report</p>
                
                @if(session('success'))
                    <div class="inline-flex items-center p-4 mt-4 text-sm text-green-800 rounded-lg bg-green-50">
                        <svg class="flex-shrink-0 inline w-4 h-4 mr-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM9.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM12 15H8a1 1 0 0 1 0-2h1v-3H8a1 1 0 0 1 0-2h2a1 1 0 0 1 1 1v4h1a1 1 0 0 1 0 2Z"/>
                        </svg>
                        <span class="sr-only">Success</span>
                        <div>{{ session('success') }}</div>
                    </div>
                @endif
            </div>

            <!-- Form Container -->
            <div class="overflow-hidden shadow-2xl bg-blue-50 sm:rounded-lg">
                <form method="POST" action="{{ route('user.reports.store', $lead) }}" class="p-6 sm:p-8">
                    @csrf
                    
                    <!-- Grid Layout -->
                    <div class="grid grid-cols-1 gap-6">
                        <!-- Contact Date & Time -->
                        <div class="sm:col-span-1">
                            <label  for="contact_date_time" class="block text-sm font-medium leading-6 text-gray-900">Contact Date & Time <span class="text-red-500">*</span></label>
                            <div class="mt-1">
                                <input type="datetime-local" id="contact_date_time" name="contact_date_time" required
                                    class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-cyan-600 sm:text-sm sm:leading-6" />
                            </div>
                        </div>

                        <!-- Report Type -->
                        <div class="sm:col-span-1">
                            <label  for="report_type" class="block text-sm font-medium leading-6 text-gray-900">Report Type <span class="text-red-500">*</span></label>
                            <div class="mt-1">
                                <select id="report_type" name="report_type" required
                                    class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-cyan-600 sm:text-sm sm:leading-6">
                                    <option value="" value="" disabled selected hidden>Select Report Type</option>
                                    <option value="initial_contact">Initial Contact</option>
                                    <option value="subsequent_contact">Subsequent Contact</option>
                                </select>
                            </div>
                        </div>

                        <!-- Initial Contact Result (Conditional) -->
                        <div class="hidden sm:col-span-1" id="initial_contact_result_container">
                            <label for="initial_contact_result" class="block text-sm font-medium leading-6 text-gray-900">Initial Contact Result</label>
                            <div class="mt-1">
                                <select id="initial_contact_result" name="initial_contact_result"
                                    class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-cyan-600 sm:text-sm sm:leading-6">
                                    <option value="Y">Yes (Successful)</option>
                                    <option value="N">No (Unsuccessful)</option>
                                </select>
                            </div>
                        </div>

                        <!-- Report Content -->
                        <div class="sm:col-span-2">
                            <label  for="report_content" class="block text-sm font-medium leading-6 text-gray-900">Report Content <span class="text-red-500">*</span></label>
                            <div class="mt-1">
                                <textarea id="report_content" name="report_content" rows="10" required
                                    class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-cyan-600 sm:text-sm sm:leading-6"></textarea>
                                <div class="mt-1 text-sm text-gray-500">
                                    Word count: <span id="word_count">0</span>/750
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Form Footer -->
                    <div class="flex items-center justify-end mt-8 gap-x-6">
                        <button type="submit" class="px-6 py-2 text-sm font-semibold text-white rounded-md shadow-sm bg-cyan-600 hover:bg-cyan-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-cyan-600">
                            Submit Report
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>
@endsection