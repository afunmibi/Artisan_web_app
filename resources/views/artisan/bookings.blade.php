<x-app-layout>
    <div class="min-h-screen bg-gray-50 py-8">
        <div class="container mx-auto px-4">
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-900">Manage Bookings</h1>
                <p class="text-gray-600 mt-2">View and manage detailed booking requests from customers</p>
            </div>

            @if (session('success'))
                <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg mb-6">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg mb-6">
                    {{ session('error') }}
                </div>
            @endif

            <!-- Booking Status Tabs -->
            <div class="bg-white rounded-lg shadow-md mb-6">
                <div class="border-b">
                    <nav class="flex space-x-8 px-6" aria-label="Tabs">
                        <button onclick="filterBookings('all')" class="py-4 px-1 border-b-2 font-medium text-sm tab-btn active" data-tab="all">
                            All Bookings
                        </button>
                        <button onclick="filterBookings('pending')" class="py-4 px-1 border-b-2 font-medium text-sm tab-btn" data-tab="pending">
                            Pending
                        </button>
                        <button onclick="filterBookings('confirmed')" class="py-4 px-1 border-b-2 font-medium text-sm tab-btn" data-tab="confirmed">
                            Confirmed
                        </button>
                        <button onclick="filterBookings('completed')" class="py-4 px-1 border-b-2 font-medium text-sm tab-btn" data-tab="completed">
                            Completed
                        </button>
                        <button onclick="filterBookings('cancelled')" class="py-4 px-1 border-b-2 font-medium text-sm tab-btn" data-tab="cancelled">
                            Cancelled
                        </button>
                    </nav>
                </div>
            </div>

            <!-- Bookings List -->
            @if($bookings->count() > 0)
                <div class="space-y-6" id="bookings-container">
                    @foreach($bookings as $booking)
                        <div class="bg-white rounded-lg shadow-md p-6 booking-item" data-status="{{ $booking->status }}">
                            <!-- Booking Header -->
                            <div class="flex items-start justify-between mb-4">
                                <div class="flex items-center">
                                    @if($booking->customer->profile_image)
                                        <img src="{{ asset('storage/' . $booking->customer->profile_image) }}" 
                                             alt="{{ $booking->customer->full_name }}" 
                                             class="w-16 h-16 rounded-full object-cover mr-4">
                                    @else
                                        <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mr-4">
                                            <span class="text-blue-600 font-semibold text-xl">
                                                {{ substr($booking->customer->first_name ?? $booking->customer->name, 0, 1) }}
                                            </span>
                                        </div>
                                    @endif
                                    
                                    <div>
                                        <h3 class="text-lg font-semibold">
                                            {{ $booking->customer->name }}
                                        </h3>
                                        <p class="text-sm text-gray-600">Service: {{ $booking->service_type }}</p>
                                        <p class="text-sm text-gray-500 mt-1">
                                            Requested on {{ $booking->created_at->format('M j, Y') }}
                                        </p>
                                    </div>
                                </div>
                                
                                <!-- Status Badge -->
                                <div class="text-right">
                                    <span class="px-3 py-1 text-xs font-medium rounded-full {{ getStatusBadgeClass($booking->status) }}">
                                        {{ ucfirst($booking->status) }}
                                    </span>
                                </div>
                            </div>

                            <!-- Booking Details -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                <div>
                                    <h4 class="font-medium text-gray-900 mb-1">Scheduled Date & Time</h4>
                                    <p class="text-gray-600">
                                        {{ $booking->booking_date->format('l, F j, Y') }} at {{ $booking->booking_time->format('g:i A') }}
                                    </p>
                                </div>
                                <div>
                                    <h4 class="font-medium text-gray-900 mb-1">Location / Address</h4>
                                    <p class="text-gray-600">{{ $booking->customer->email }}</p> 
                                </div>
                            </div>

                            <!-- Description -->
                            <div class="mb-4">
                                <h4 class="font-medium text-gray-900 mb-1">Customer Notes / Description</h4>
                                <p class="text-gray-600">{{ $booking->description }}</p>
                            </div>

                            <!-- Action Buttons -->
                            <div class="flex items-center justify-end space-x-3 pt-4 border-t">
                                <a href="#" 
                                   class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors text-sm font-medium">
                                    Contact Customer
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="mt-8">
                    {{ $bookings->links() }}
                </div>
            @else
                <!-- No Bookings -->
                <div class="bg-white rounded-lg shadow-md p-12 text-center">
                    <div class="text-6xl mb-4">📫</div>
                    <h3 class="text-xl font-semibold mb-2">No bookings requests yet</h3>
                    <p class="text-gray-600 mb-6">Once customers book your services, they will appear here.</p>
                </div>
            @endif
        </div>
    </div>

    <style>
        .tab-btn {
            border-color: transparent;
            color: #6b7280;
        }
        
        .tab-btn:hover {
            color: #4b5563;
            border-color: #d1d5db;
        }
        
        .tab-btn.active {
            color: #7c3aed;
            border-color: #7c3aed;
        }
    </style>

    <script>
        // Filter bookings by status
        function filterBookings(status) {
            const tabs = document.querySelectorAll('.tab-btn');
            const bookings = document.querySelectorAll('.booking-item');
            
            // Update active tab
            tabs.forEach(tab => {
                tab.classList.remove('active');
                if (tab.dataset.tab === status) {
                    tab.classList.add('active');
                }
            });
            
            // Show/hide bookings
            bookings.forEach(booking => {
                if (status === 'all' || booking.dataset.status === status) {
                    booking.style.display = 'block';
                } else {
                    booking.style.display = 'none';
                }
            });
        }
    </script>
</x-app-layout>
