<x-app-layout>
    <div class="py-8 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 lg:flex lg:gap-8">
            <x-dashboard-sidebar />

            <div class="mt-6 lg:mt-0 flex-1">
                <!-- Welcome Section -->
                <div class="mb-8">
                    <h1 class="text-3xl font-bold text-gray-900">Welcome, {{ auth()->user()->first_name }}!</h1>
                    <p class="text-gray-600 mt-2">Manage your bookings and discover skilled artisans in Southwest Nigeria</p>
                </div>

                <!-- Stats Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                    <div class="bg-white rounded-lg shadow-md p-6">
                        <div class="flex items-center">
                            <div class="p-3 bg-purple-100 rounded-full">
                                <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm text-gray-600">Total Bookings</p>
                                <p class="text-2xl font-semibold text-gray-900">{{ $totalBookings }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-lg shadow-md p-6">
                        <div class="flex items-center">
                            <div class="p-3 bg-yellow-100 rounded-full">
                                <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm text-gray-600">Pending</p>
                                <p class="text-2xl font-semibold text-gray-900">{{ $pendingBookings }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-lg shadow-md p-6">
                        <div class="flex items-center">
                            <div class="p-3 bg-blue-100 rounded-full">
                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm text-gray-600">Confirmed</p>
                                <p class="text-2xl font-semibold text-gray-900">{{ $confirmedBookings }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-lg shadow-md p-6">
                        <div class="flex items-center">
                            <div class="p-3 bg-green-100 rounded-full">
                                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm text-gray-600">Completed</p>
                                <p class="text-2xl font-semibold text-gray-900">{{ $completedBookings }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
                    <a href="{{ route('artisans.index') }}" class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow group">
                        <div class="flex items-center">
                            <div class="p-3 bg-purple-100 rounded-full group-hover:bg-purple-200 transition-colors">
                                <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-lg font-semibold text-gray-900">Find Artisans</h3>
                                <p class="text-sm text-gray-600">Browse and book skilled professionals</p>
                            </div>
                        </div>
                    </a>

                    <a href="{{ route('customer.bookings') }}" class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow group">
                        <div class="flex items-center">
                            <div class="p-3 bg-blue-100 rounded-full group-hover:bg-blue-200 transition-colors">
                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-lg font-semibold text-gray-900">My Bookings</h3>
                                <p class="text-sm text-gray-600">View and manage all your bookings</p>
                            </div>
                        </div>
                    </a>

                    <a href="#" class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow group">
                        <div class="flex items-center">
                            <div class="p-3 bg-green-100 rounded-full group-hover:bg-green-200 transition-colors">
                                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-lg font-semibold text-gray-900">Favorite Artisans</h3>
                                <p class="text-sm text-gray-600">Quick access to your preferred artisans</p>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Recent Bookings -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-xl font-bold text-gray-900">Recent Bookings</h2>
                        <a href="{{ route('customer.bookings') }}" class="text-purple-600 hover:text-purple-700 text-sm font-medium">
                            View All ->
                        </a>
                    </div>

                    @if($recentBookings->count() > 0)
                        <div class="space-y-4">
                            @foreach($recentBookings as $booking)
                                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors">
                                    <div class="flex items-center">
                                        @if($booking->artisan->user->profile_image)
                                            <img src="{{ asset('storage/' . $booking->artisan->user->profile_image) }}"
                                                 alt="{{ $booking->artisan->user->full_name }}"
                                                 class="w-12 h-12 rounded-full object-cover mr-4">
                                        @else
                                            <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center mr-4">
                                                <span class="text-purple-600 font-semibold text-sm">
                                                    {{ substr($booking->artisan->user->first_name, 0, 1) }}{{ substr($booking->artisan->user->last_name, 0, 1) }}
                                                </span>
                                            </div>
                                        @endif

                                        <div>
                                            <h4 class="font-semibold text-gray-900">{{ $booking->artisan->user->full_name }}</h4>
                                            <p class="text-sm text-gray-600">{{ $booking->service_type }}</p>
                                            <p class="text-xs text-gray-500">
                                                {{ $booking->booking_date->format('M j, Y') }} at {{ $booking->booking_time->format('g:i A') }}
                                            </p>
                                        </div>
                                    </div>

                                    <div class="text-right">
                                        <span class="px-2 py-1 text-xs font-medium rounded-full {{ getStatusBadgeClass($booking->status) }}">
                                            {{ ucfirst($booking->status) }}
                                        </span>
                                        <div class="mt-2">
                                            <a href="{{ route('bookings.show', $booking->id) }}"
                                               class="text-purple-600 hover:text-purple-700 text-sm font-medium">
                                                View Details
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8">
                            <div class="text-5xl mb-4">No bookings</div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-2">No bookings yet</h3>
                            <p class="text-gray-600 mb-4">Start by browsing artisans and booking their services.</p>
                            <a href="{{ route('artisans.index') }}" class="inline-flex items-center px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-colors">
                                Find Artisans
                                <svg class="ml-2 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </a>
                        </div>
                    @endif
                </div>

                <!-- Help Section -->
                <div class="mt-8 bg-blue-50 border border-blue-200 rounded-lg p-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"></path>
                            </svg>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-lg font-semibold text-blue-900">Need Help?</h3>
                            <p class="text-blue-700 text-sm">
                                Our support team is available 24/7 to help you with any questions or issues.
                            </p>
                            <div class="mt-3 space-x-4">
                                <a href="#" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                    Contact Support
                                </a>
                                <a href="#" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                    Help Center
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @php
    function getStatusBadgeClass($status) {
        return match($status) {
            'pending' => 'bg-yellow-100 text-yellow-800',
            'confirmed' => 'bg-blue-100 text-blue-800',
            'completed' => 'bg-green-100 text-green-800',
            'cancelled' => 'bg-red-100 text-red-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }
    @endphp
</x-app-layout>
