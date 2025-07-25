@extends('frontend.layouts.main')
@section('main-content')

<main class="flex items-center justify-center py-20 bg-white sm:ml-48 sm:px-6 lg:px-8 font-galano">
    <div class="w-full px-4 py-12 mx-auto max-w-7xl sm:px-6 lg:px-8">
        <div class="flex items-center justify-center mt-4 mb-8">
            <h1 class="text-3xl font-bold leading-tight text-transparent text-gray-900 bg-gradient-to-r from-cyan-600 to-blue-500 bg-clip-text sm:text-4xl">Registered Realtors</h1>
        </div>

        <!-- Desktop Table -->
        <div class="hidden overflow-x-auto border rounded-lg shadow md:block border-cyan-500">
            <table class="min-w-full divide-y divide-gray-300">
                <thead class="bg-cyan-50">
                    <tr>
                        <th class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">#</th>
                        <th class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Name</th>
                        <th class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Email</th>
                        <th class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Role</th>
                        <th class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Joined On</th>
                    </tr>
                </thead>                
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse ($realtors as $realtor)
                    <tr>
                        <td class="py-4 pl-4 pr-3 text-sm text-gray-700 sm:pl-6">{{ $loop->iteration }}</td>
                        <td class="px-3 py-4 text-sm font-medium text-gray-900">{{ $realtor->name }}</td>
                        <td class="px-3 py-4 text-sm text-gray-600">{{ $realtor->email }}</td>
                        <td class="px-3 py-4 text-sm">
                            <span class="px-2 py-1 text-sm font-medium text-black bg-gray-100 border border-gray-300 rounded-md">
                                {{ $realtor->role === 'user' ? 'Realtor' : ucfirst($realtor->role) }}
                            </span>                            
                        </td>
                        <td class="px-3 py-4 text-sm text-gray-600">{{ $realtor->created_at->format('M d, Y') }}</td>
                    </tr>                    
                    @empty
                        <tr>
                            <td colspan="4" class="py-4 text-sm text-center text-gray-500">No realtors found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Mobile Card View -->
        <div class="space-y-4 md:hidden">
            @forelse ($realtors as $realtor)
                <div class="p-4 bg-white border shadow-xl border-cyan-500 rounded-xl">
                    <!-- Header row with name and badge -->
                    <div class="flex items-center justify-between mb-3">
                        <h2 class="text-base font-semibold text-gray-900">
                            {{ $loop->iteration }}. {{ $realtor->name }}
                        </h2>
                        <span class="inline-block px-3 py-1 text-xs font-medium text-blue-700 bg-blue-100 rounded-full ring-1 ring-inset ring-blue-300">
                            {{ $realtor->role === 'user' ? 'Realtor' : ucfirst($realtor->role) }}
                        </span>
                    </div>

                    <!-- Email -->
                    <div class="mb-2">
                        <p class="text-sm font-medium text-gray-500">Email</p>
                        <p class="text-sm text-gray-700">{{ $realtor->email }}</p>
                    </div>

                    <!-- Joined On -->
                    <div>
                        <p class="text-sm font-medium text-gray-500">Joined On</p>
                        <p class="text-sm text-gray-700">{{ $realtor->created_at->format('M d, Y') }}</p>
                    </div>
                </div>
            @empty
                <div class="text-sm text-center text-gray-500">No realtors found.</div>
            @endforelse
        </div>

    </div>
</main>

@endsection