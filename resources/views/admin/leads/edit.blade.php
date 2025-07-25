@extends('frontend.layouts.main')
@section('main-content')

<main class="min-h-screen py-8 bg-gray-50 sm:py-12 lg:py-16">
    <div class="px-4 mx-auto mt-24 sm:ml-48 max-w-7xl sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto">
            <!-- Form Header -->
            <div class="mb-4 text-center">
                <h1 class="text-3xl font-bold leading-tight text-transparent bg-gradient-to-r from-cyan-600 to-blue-500 bg-clip-text sm:text-4xl">
                    Edit Lead
                </h1>
                <p class="mt-2 text-lg text-gray-600">Update the details below</p>
                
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
                <form method="POST" action="{{ route('admin.leads.update', $lead->id) }}" class="p-6 sm:p-8">
                    @csrf
                    @method('PUT')
                    
                    <!-- Grid Layout -->
                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                        <!-- Name -->
                        <div class="sm:col-span-1">
                            <label class="block text-sm font-medium leading-6 text-gray-900">Name <span class="text-red-500">*</span></label>
                            <div class="mt-1">
                                <input name="name" value="{{ old('name', $lead->name) }}" required
                                    class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-cyan-600 sm:text-sm sm:leading-6" />
                                @error('name')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Phone -->
                        <div class="sm:col-span-1">
                            <label class="block text-sm font-medium leading-6 text-gray-900">Phone <span class="text-red-500">*</span></label>
                            <div class="mt-1">
                                <input name="phone" value="{{ old('phone', $lead->phone) }}" required
                                    class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-cyan-600 sm:text-sm sm:leading-6" />
                                @error('phone')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Email -->
                        <div class="sm:col-span-1">
                            <label class="block text-sm font-medium leading-6 text-gray-900">Email</label>
                            <div class="mt-1">
                                <input name="email" type="email" value="{{ old('email', $lead->email) }}"
                                    class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-cyan-600 sm:text-sm sm:leading-6" />
                                @error('email')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Address -->
                        <div class="sm:col-span-1">
                            <label class="block text-sm font-medium leading-6 text-gray-900">Address</label>
                            <div class="mt-1">
                                <input name="address" value="{{ old('address', $lead->address) }}"
                                    class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-cyan-600 sm:text-sm sm:leading-6" />
                                @error('address')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Zillow Estimate -->
                        <div class="sm:col-span-1">
                            <label class="block text-sm font-medium leading-6 text-gray-900">Zillow Estimate</label>
                            <div class="mt-1">
                                <input name="zillow_estimate" value="{{ old('zillow_estimate', $lead->zillow_estimate) }}"
                                    class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-cyan-600 sm:text-sm sm:leading-6" />
                                @error('zillow_estimate')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Appointment Time -->
                        <div class="sm:col-span-1">
                            <label class="block text-sm font-medium leading-6 text-gray-900">Appointment Time <span class="text-red-500">*</span></label>
                            <div class="mt-1">
                                <input name="appoint_time" type="datetime-local" 
                                    value="{{ old('appoint_time', $lead->appoint_time ? \Carbon\Carbon::parse($lead->appoint_time)->format('Y-m-d\TH:i') : '') }}" 
                                    required
                                    class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-cyan-600 sm:text-sm sm:leading-6" />
                                @error('appoint_time')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Lead Type -->
                        <div class="sm:col-span-1">
                            <label class="block text-sm font-medium leading-6 text-gray-900">Lead Type <span class="text-red-500">*</span></label>
                            <div class="mt-1">
                                <select name="lead_type" required
                                    class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-cyan-600 sm:text-sm sm:leading-6">
                                    @foreach ($dropdowns['lead_types'] as $type)
                                        <option value="{{ $type }}" {{ old('lead_type', $lead->lead_type) == $type ? 'selected' : '' }}>{{ $type }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!-- Owner Occupied -->
                        <div class="sm:col-span-1">
                            <label class="block text-sm font-medium leading-6 text-gray-900">Owner Occupied <span class="text-red-500">*</span></label>
                            <div class="mt-1">
                                <select name="owner_occupied" required
                                    class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-cyan-600 sm:text-sm sm:leading-6">
                                    @foreach ($dropdowns['owners'] as $value)
                                        <option value="{{ $value }}" {{ old('owner_occupied', $lead->owner_occupied) == $value ? 'selected' : '' }}>{{ $value }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!-- Tenant Present -->
                        <div class="sm:col-span-1">
                            <label class="block text-sm font-medium leading-6 text-gray-900">Tenant Present <span class="text-red-500">*</span></label>
                            <div class="mt-1">
                                <select name="tenant_present" required
                                    class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-cyan-600 sm:text-sm sm:leading-6">
                                    @foreach ($dropdowns['tenants'] as $value)
                                        <option value="{{ $value }}" {{ old('tenant_present', $lead->tenant_present) == $value ? 'selected' : '' }}>{{ $value }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!-- Property Ownership -->
                        <div class="sm:col-span-1">
                            <label class="block text-sm font-medium leading-6 text-gray-900">Property Ownership <span class="text-red-500">*</span></label>
                            <div class="mt-1">
                                <select name="property_ownership" required
                                    class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-cyan-600 sm:text-sm sm:leading-6">
                                    @foreach ($dropdowns['ownerships'] as $value)
                                        <option value="{{ $value }}" {{ old('property_ownership', $lead->property_ownership) == $value ? 'selected' : '' }}>{{ $value }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!-- Time Frame to Sell -->
                        <div class="sm:col-span-1">
                            <label class="block text-sm font-medium leading-6 text-gray-900">Time Frame to Sell <span class="text-red-500">*</span></label>
                            <div class="mt-1">
                                <select name="time_frame_to_sell" required
                                    class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-cyan-600 sm:text-sm sm:leading-6">
                                    @foreach ($dropdowns['timeframes'] as $value)
                                        <option value="{{ $value }}" {{ old('time_frame_to_sell', $lead->time_frame_to_sell) == $value ? 'selected' : '' }}>{{ $value }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!-- Lead Generator -->
                        <div class="sm:col-span-1">
                            <label class="block text-sm font-medium leading-6 text-gray-900">Lead Generator <span class="text-red-500">*</span></label>
                            <div class="mt-1">
                                <select name="lead_generator_name" required
                                    class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-cyan-600 sm:text-sm sm:leading-6">
                                    @foreach ($dropdowns['generators'] as $value)
                                        <option value="{{ $value }}" {{ old('lead_generator_name', $lead->lead_generator_name) == $value ? 'selected' : '' }}>{{ $value }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!-- Assign Realtor -->
                        <div class="sm:col-span-2">
                            <label class="block text-sm font-medium leading-6 text-gray-900">Assign Realtor</label>
                            <div class="mt-1">
                                <select name="realtor_id"
                                    class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-cyan-600 sm:text-sm sm:leading-6">
                                    <option value="">-- Unassigned --</option>
                                    @foreach ($realtors as $r)
                                        <option value="{{ $r->id }}" {{ old('realtor_id', $lead->realtor_id) == $r->id ? 'selected' : '' }}>
                                            {{ $r->name }} ({{ $r->email }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!-- Additional Notes -->
                        <div class="sm:col-span-2">
                            <label class="block text-sm font-medium leading-6 text-gray-900">Additional Notes</label>
                            <div class="mt-1">
                                <textarea name="additional_notes" rows="4"
                                    class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-cyan-600 sm:text-sm sm:leading-6">{{ old('additional_notes', $lead->additional_notes) }}</textarea>
                                @error('additional_notes')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Form Footer -->
                    <div class="flex items-center justify-end mt-8 gap-x-6">
                        <a href="{{ route('admin.leads.index') }}" class="px-4 py-2 text-sm font-semibold text-gray-900 bg-white rounded-md shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">
                            Cancel
                        </a>
                        <button type="submit" class="px-6 py-2 text-sm font-semibold text-white rounded-md shadow-sm bg-cyan-600 hover:bg-cyan-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-cyan-600">
                            Update Lead
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>

@endsection