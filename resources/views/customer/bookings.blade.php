<x-app-layout>
    <div class="min-h-screen bg-gray-50 py-8">
        <div class="container mx-auto px-4">
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-900">My Bookings</h1>
                <p class="text-gray-600 mt-2">Manage your artisan bookings and track their status</p>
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
                                    @if($booking->artisan->user->profile_image)
                                        <img src="{{ asset('storage/' . $booking->artisan->user->profile_image) }}" 
                                             alt="{{ $booking->artisan->user->full_name }}" 
                                             class="w-16 h-16 rounded-full object-cover mr-4">
                                    @else
                                        <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mr-4">
                                            <span class="text-purple-600 font-semibold text-xl">
                                                {{ substr($booking->artisan->user->first_name, 0, 1) }}{{ substr($booking->artisan->user->last_name, 0, 1) }}
                                            </span>
                                        </div>
                                    @endif
                                    
                                    <div>
                                        <h3 class="text-lg font-semibold">
                                            {{ $booking->artisan->user->full_name }}
                                        </h3>
                                        <p class="text-sm text-gray-600">{{ $booking->service_type }}</p>
                                        <div class="flex items-center text-sm text-gray-600 mt-1">
                                            <span class="text-yellow-500">★</span>
                                            <span class="ml-1">{{ number_format($booking->artisan->average_rating, 1) }}</span>
                                            <span class="mx-2">•</span>
                                            <span>{{ $booking->artisan->reviews_count }} reviews</span>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Status Badge -->
                                <div class="text-right">
                                    <span class="px-3 py-1 text-xs font-medium rounded-full {{ getStatusBadgeClass($booking->status) }}">
                                        {{ ucfirst($booking->status) }}
                                    </span>
                                    <p class="text-sm text-gray-500 mt-1">
                                        {{ $booking->created_at->format('M j, Y') }}
                                    </p>
                                </div>
                            </div>

                            <!-- Booking Details -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                <div>
                                    <h4 class="font-medium text-gray-900 mb-1">Date & Time</h4>
                                    <p class="text-gray-600">
                                        {{ $booking->booking_date->format('l, F j, Y') }} at {{ $booking->booking_time->format('g:i A') }}
                                    </p>
                                </div>
                                <div>
                                    <h4 class="font-medium text-gray-900 mb-1">Location</h4>
                                    <p class="text-gray-600">{{ $booking->artisan->location }}</p>
                                </div>
                            </div>

                            <!-- Description -->
                            <div class="mb-4">
                                <h4 class="font-medium text-gray-900 mb-1">Description</h4>
                                <p class="text-gray-600">{{ $booking->description }}</p>
                            </div>

                            <!-- Action Buttons -->
                            <div class="flex items-center justify-between pt-4 border-t">
                                <div>
                                    @if($booking->status === 'completed' && !$booking->review)
                                        <button onclick="openReviewModal({{ $booking->id }})" 
                                                class="px-4 py-2 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600 transition-colors text-sm font-medium">
                                            Leave Review
                                        </button>
                                    @elseif($booking->review)
                                        <span class="text-green-600 text-sm">✓ Review submitted</span>
                                    @endif
                                </div>
                                
                                <div class="flex space-x-3">
                                    <a href="{{ route('bookings.show', $booking->id) }}" 
                                       class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-colors text-sm font-medium">
                                        View Details
                                    </a>
                                    
                                    @if(in_array($booking->status, ['pending', 'confirmed']))
                                        <form action="{{ route('bookings.cancel', $booking->id) }}" method="POST" 
                                              onsubmit="return confirm('Are you sure you want to cancel this booking?');">
                                            @csrf
                                            <button type="submit" class="px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 transition-colors text-sm font-medium">
                                                Cancel Booking
                                            </button>
                                        </form>
                                    @endif
                                </div>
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
                    <div class="text-6xl mb-4">📅</div>
                    <h3 class="text-xl font-semibold mb-2">No bookings yet</h3>
                    <p class="text-gray-600 mb-6">Start by browsing artisans and booking their services.</p>
                    <a href="{{ route('artisans.index') }}" class="px-6 py-3 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-colors">
                        Browse Artisans
                    </a>
                </div>
            @endif
        </div>
    </div>

    <!-- Review Modal -->
    <div id="reviewModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-lg bg-white">
            <div class="mt-3">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Leave a Review</h3>
                <form id="reviewForm">
                    @csrf
                    <input type="hidden" name="booking_id" id="reviewBookingId">
                    
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Rating</label>
                        <div class="flex space-x-1" id="starRating">
                            <button type="button" class="text-3xl text-gray-300 hover:text-yellow-400" data-rating="1">★</button>
                            <button type="button" class="text-3xl text-gray-300 hover:text-yellow-400" data-rating="2">★</button>
                            <button type="button" class="text-3xl text-gray-300 hover:text-yellow-400" data-rating="3">★</button>
                            <button type="button" class="text-3xl text-gray-300 hover:text-yellow-400" data-rating="4">★</button>
                            <button type="button" class="text-3xl text-gray-300 hover:text-yellow-400" data-rating="5">★</button>
                        </div>
                        <input type="hidden" name="rating" id="ratingValue" value="5" required>
                    </div>
                    
                    <div class="mb-4">
                        <label for="comment" class="block text-sm font-medium text-gray-700 mb-2">Comment</label>
                        <textarea name="comment" id="comment" rows="4" 
                                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500" 
                                  placeholder="Share your experience..." required></textarea>
                    </div>
                    
                    <div class="flex justify-end space-x-3">
                        <button type="button" onclick="closeReviewModal()" 
                                class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition-colors">
                            Cancel
                        </button>
                        <button type="submit" 
                                class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-colors">
                            Submit Review
                        </button>
                    </div>
                </form>
            </div>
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

        // Review modal functionality
        function openReviewModal(bookingId) {
            document.getElementById('reviewBookingId').value = bookingId;
            document.getElementById('reviewModal').classList.remove('hidden');
        }

        function closeReviewModal() {
            document.getElementById('reviewModal').classList.add('hidden');
            document.getElementById('reviewForm').reset();
            resetStars();
        }

        // Star rating functionality
        document.querySelectorAll('#starRating button').forEach(star => {
            star.addEventListener('click', function() {
                const rating = parseInt(this.dataset.rating);
                document.getElementById('ratingValue').value = rating;
                updateStars(rating);
            });
            
            star.addEventListener('mouseenter', function() {
                const rating = parseInt(this.dataset.rating);
                updateStars(rating);
            });
        });

        document.getElementById('starRating').addEventListener('mouseleave', function() {
            const rating = parseInt(document.getElementById('ratingValue').value);
            updateStars(rating);
        });

        function updateStars(rating) {
            document.querySelectorAll('#starRating button').forEach((star, index) => {
                if (index < rating) {
                    star.classList.remove('text-gray-300');
                    star.classList.add('text-yellow-400');
                } else {
                    star.classList.remove('text-yellow-400');
                    star.classList.add('text-gray-300');
                }
            });
        }

        function resetStars() {
            updateStars(5);
            document.getElementById('ratingValue').value = 5;
        }

        // Handle review form submission
        document.getElementById('reviewForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const bookingId = formData.get('booking_id');
            
            fetch(`/bookings/${bookingId}/review`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                },
                body: JSON.stringify({
                    rating: formData.get('rating'),
                    comment: formData.get('comment'),
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    closeReviewModal();
                    location.reload();
                } else {
                    alert('Error submitting review. Please try again.');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error submitting review. Please try again.');
            });
        });
    </script>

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