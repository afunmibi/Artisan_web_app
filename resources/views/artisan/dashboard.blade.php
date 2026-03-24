<x-app-layout>
    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 lg:flex lg:gap-8">
            <x-dashboard-sidebar />

            <div class="mt-6 lg:mt-0 flex-1">
                <!-- Profile Status -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-lg rounded-lg mb-6">
                    <div class="px-4 py-5 sm:p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-medium text-gray-900 dark:text-white">
                                Profile Status
                            </h3>
                            @if(auth()->user()->artisan && auth()->user()->artisan->isVerified())
                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                    Verified
                                </span>
                            @else
                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                    @if(auth()->user()->artisan)
                                        {{ auth()->user()->artisan->status === 'pending' ? 'Pending Verification' : 'Not Verified' }}
                                    @else
                                        Profile Incomplete
                                    @endif
                                </span>
                            @endif
                        </div>

                        @if(auth()->user()->artisan)
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div class="text-center">
                                    <div class="text-2xl font-bold text-indigo-600">{{ auth()->user()->artisan->artisanSkills()->count() }}</div>
                                    <div class="text-sm text-gray-500">Services Offered</div>
                                </div>
                                <div class="text-center">
                                    <div class="text-2xl font-bold text-green-600">{{ auth()->user()->artisan->bookings()->where('status', 'completed')->count() }}</div>
                                    <div class="text-sm text-gray-500">Jobs Completed</div>
                                </div>
                                <div class="text-center">
                                    <div class="text-2xl font-bold text-yellow-600">{{ auth()->user()->artisan->average_rating }}</div>
                                    <div class="text-sm text-gray-500">Average Rating</div>
                                </div>
                            </div>
                        @else
                            <div class="text-center text-gray-500">
                                <p class="mb-4">You haven't completed your artisan profile yet.</p>
                                <a href="{{ route('artisan.registration') }}" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                    Complete Your Profile
                                </a>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Recent Bookings -->
                @if(auth()->user()->artisan)
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-lg rounded-lg">
                        <div class="px-4 py-5 sm:p-6">
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="text-lg font-medium text-gray-900 dark:text-white">
                                    Recent Booking Requests
                                </h3>
                                <a href="{{ route('artisan.bookings') }}" class="text-sm text-indigo-600 hover:text-indigo-500">
                                    View All
                                </a>
                            </div>

                            @if(auth()->user()->artisan->bookings()->count() > 0)
                                <div class="space-y-3">
                                    @php
                                        $recentBookings = auth()->user()->artisan->bookings()->latest()->take(5)->get();
                                    @endphp
                                    @foreach($recentBookings as $booking)
                                        <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-4">
                                            <div class="flex items-center justify-between">
                                                <div>
                                                    <div class="text-sm font-medium text-gray-900 dark:text-white">
                                                        {{ $booking->customer->name }}
                                                    </div>
                                                    <div class="text-sm text-gray-500">
                                                        {{ $booking->skill->name }} - {{ $booking->booking_date->format('M j, Y') }}
                                                    </div>
                                                    <div class="text-sm font-medium">
                                                        {{ number_format($booking->total_amount, 2) }}
                                                    </div>
                                                </div>
                                                <div class="flex items-center space-x-2">
                                                    <span class="px-2 py-1 text-xs font-semibold rounded-full 
                                                        @if($booking->status === 'pending') bg-yellow-100 text-yellow-800
                                                        @elseif($booking->status === 'accepted') bg-green-100 text-green-800
                                                        @elseif($booking->status === 'completed') bg-blue-100 text-blue-800
                                                        @elseif($booking->status === 'cancelled') bg-red-100 text-red-800
                                                        @endif
                                                    ">
                                                        {{ ucfirst($booking->status) }}
                                                    </span>
                                                    @if($booking->isPending())
                                                        <div class="flex space-x-2">
                                                            <a href="{{ route('booking.accept', $booking->id) }}" class="text-green-600 hover:text-green-500 text-sm">Accept</a>
                                                            <a href="{{ route('booking.decline', $booking->id) }}" class="text-red-600 hover:text-red-500 text-sm">Decline</a>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center text-gray-500">
                                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 002 2H6a2 2 0 002-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 00-.707.293l-1.586 1.586a1 1 0 00-.707.293H5a1 1 0 00-1 1v11a1 1 0 001 1h12a1 1 0 001-1v-5z" />
                                    </svg>
                                    <p class="mt-2">No booking requests yet.</p>
                                    <p class="text-sm">Customers will see your services once your profile is approved.</p>
                                </div>
                            @endif
                        </div>
                    </div>
                @endif

                <!-- Quick Actions -->
                <div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-4">
                    @if(auth()->user()->artisan)
                        <a href="{{ route('artisan.skills') }}" class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow hover:shadow-lg transition-shadow">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 p-3 bg-indigo-500 rounded-md">
                                    <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                    </svg>
                                </div>
                                <div class="ml-4">
                                    <h3 class="text-base font-medium text-gray-900 dark:text-white">Manage Skills</h3>
                                    <p class="text-sm text-gray-500">Add or edit your services</p>
                                </div>
                            </div>
                        </a>
                    @endif

                    <a href="{{ route('artisan.profile') }}" class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow hover:shadow-lg transition-shadow">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 p-3 bg-green-500 rounded-md">
                                <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-base font-medium text-gray-900 dark:text-white">Edit Profile</h3>
                                <p class="text-sm text-gray-500">Update your information</p>
                            </div>
                        </div>
                    </a>

                    <a href="{{ route('artisan.bookings') }}" class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow hover:shadow-lg transition-shadow">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 p-3 bg-blue-500 rounded-md">
                                <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002 2v4a2 2 0 01-2 2H9a2 2 0 01-2-2V7z" />
                                </svg>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-base font-medium text-gray-900 dark:text-white">Bookings</h3>
                                <p class="text-sm text-gray-500">View all requests</p>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
