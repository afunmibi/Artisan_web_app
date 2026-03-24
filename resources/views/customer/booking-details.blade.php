@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="container mx-auto px-4">
        <!-- Breadcrumb -->
        <nav class="flex mb-8" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-3">
                <li>
                    <a href="{{ route('bookings.index') }}" class="text-gray-700 hover:text-purple-600">
                        My Bookings
                    </a>
                </li>
                <li>
                    <div class="flex items-center">
                        <svg class="w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        <span class="ml-1 text-gray-500">Booking Details</span>
                    </div>
                </li>
            </ol>
        </nav>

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

        <!-- Main Content Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Main Content -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Booking Status Card -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-2xl font-bold">Booking Details</h2>
                        <span class="px-3 py-1 text-xs font-medium rounded-full {{ getStatusBadgeClass($booking->status) }}">
                            {{ ucfirst($booking->status) }}
                        </span>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <h3 class="font-medium text-gray-900 mb-1">Booking ID</h3>
                            <p class="text-gray-600">#{{ $booking->id }}</p>
                        </div>
                        <div>
                            <h3 class="font-medium text-gray-900 mb-1">Date Booked</h3>
                            <p class="text-gray-600">{{ $booking->created_at->format('F j, Y g:i A') }}</p>
                        </div>
                        <div>
                            <h3 class="font-medium text-gray-900 mb-1">Service Type</h3>
                            <p class="text-gray-600">{{ $booking->service_type }}</p>
                        </div>
                        <div>
                            <h3 class="font-medium text-gray-900 mb-1">Status</h3>
                            <p class="text-gray-600">{{ ucfirst($booking->status) }}</p>
                        </div>
                    </div>
                </div>

                <!-- Scheduled Information -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h3 class="text-xl font-bold mb-4">Scheduled Information</h3>
                    
                    <div class="space-y-4">
                        <div class="flex items-start">
                            <span class="text-2xl mr-4">📅</span>
                            <div>
                                <h4 class="font-medium text-gray-900">Date</h4>
                                <p class="text-gray-600">{{ $booking->booking_date->format('l, F j, Y') }}</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start">
                            <span class="text-2xl mr-4">⏰</span>
                            <div>
                                <h4 class="font-medium text-gray-900">Time</h4>
                                <p class="text-gray-600">{{ $booking->booking_time->format('g:i A') }}</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start">
                            <span class="text-2xl mr-4">📍</span>
                            <div>
                                <h4 class="font-medium text-gray-900">Location</h4>
                                <p class="text-gray-600">{{ $booking->artisan->location }}</p>
                                <p class="text-sm text-gray-500 mt-1">Artisan will travel to your location</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Job Description -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h3 class="text-xl font-bold mb-4">Job Description</h3>
                    <p class="text-gray-700 leading-relaxed">{{ $booking->description }}</p>
                </div>

                <!-- Review Section (if completed) -->
                @if($booking->status === 'completed')
                    <div class="bg-white rounded-lg shadow-md p-6">
                        <h3 class="text-xl font-bold mb-4">Your Review</h3>
                        
                        @if($booking->review)
                            <div class="border-l-4 border-yellow-400 pl-4">
                                <div class="flex items-center mb-2">
                                    <div class="text-yellow-400">
                                        {{ str_repeat('★', $booking->review->rating) }}{{ str_repeat('☆', 5 - $booking->review->rating) }}
                                    </div>
                                    <span class="ml-2 text-gray-600">
                                        {{ $booking->review->created_at->format('F j, Y') }}
                                    </span>
                                </div>
                                <p class="text-gray-700">{{ $booking->review->comment }}</p>
                            </div>
                        @else
                            <div class="text-center py-6">
                                <p class="text-gray-600 mb-4">Share your experience with this artisan</p>
                                <button onclick="openReviewModal({{ $booking->id }})" 
                                        class="px-6 py-3 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600 transition-colors font-semibold">
                                    Leave a Review
                                </button>
                            </div>
                        @endif
                    </div>
                @endif

                <!-- Timeline -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h3 class="text-xl font-bold mb-4">Booking Timeline</h3>
                    
                    <div class="space-y-4">
                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <div class="w-8 h-8 bg-green-500 rounded-full flex items-center justify-center">
                                    <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="ml-4">
                                <h4 class="font-medium text-gray-900">Booking Created</h4>
                                <p class="text-sm text-gray-600">{{ $booking->created_at->format('F j, Y g:i A') }}</p>
                            </div>
                        </div>

                        @if($booking->status !== 'pending')
                            <div class="flex items-start">
                                <div class="flex-shrink-0">
                                    <div class="w-8 h-8 bg-blue-500 rounded-full flex items-center justify-center">
                                        <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                                        </svg>
                                    </div>
                                </div>
                                <div class="ml-4">
                                    <h4 class="font-medium text-gray-900">Booking Confirmed</h4>
                                    <p class="text-sm text-gray-600">Artisan confirmed the booking</p>
                                </div>
                            </div>
                        @endif

                        @if($booking->status === 'completed')
                            <div class="flex items-start">
                                <div class="flex-shrink-0">
                                    <div class="w-8 h-8 bg-green-500 rounded-full flex items-center justify-center">
                                        <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                        </svg>
                                    </div>
                                </div>
                                <div class="ml-4">
                                    <h4 class="font-medium text-gray-900">Job Completed</h4>
                                    <p class="text-sm text-gray-600">Service has been completed</p>
                                </div>
                            </div>
                        @endif

                        @if($booking->status === 'cancelled')
                            <div class="flex items-start">
                                <div class="flex-shrink-0">
                                    <div class="w-8 h-8 bg-red-500 rounded-full flex items-center justify-center">
                                        <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                        </svg>
                                    </div>
                                </div>
                                <div class="ml-4">
                                    <h4 class="font-medium text-gray-900">Booking Cancelled</h4>
                                    <p class="text-sm text-gray-600">
                                        Cancelled by {{ $booking->cancelled_by }} on {{ $booking->cancelled_at?->format('F j, Y g:i A') }}
                                    </p>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                <!-- Artisan Information -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h3 class="text-lg font-bold mb-4">Artisan Information</h3>
                    
                    <div class="flex items-center mb-4">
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
                            <h4 class="font-semibold text-gray-900">{{ $booking->artisan->user->full_name }}</h4>
                            <div class="flex items-center text-sm text-gray-600">
                                <span class="text-yellow-500">★</span>
                                <span class="ml-1">{{ number_format($booking->artisan->average_rating, 1) }}</span>
                                <span class="mx-2">•</span>
                                <span>{{ $booking->artisan->reviews_count }} reviews</span>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-3">
                        <div class="flex items-center text-sm text-gray-700">
                            <span class="mr-3">📱</span>
                            <span>{{ $booking->artisan->user->phone }}</span>
                        </div>
                        <div class="flex items-center text-sm text-gray-700">
                            <span class="mr-3">✉️</span>
                            <span>{{ $booking->artisan->user->email }}</span>
                        </div>
                        <div class="flex items-center text-sm text-gray-700">
                            <span class="mr-3">📍</span>
                            <span>{{ $booking->artisan->location }}</span>
                        </div>
                        <div class="flex items-center text-sm text-gray-700">
                            <span class="mr-3">👷</span>
                            <span>{{ $booking->artisan->years_of_experience }} years experience</span>
                        </div>
                    </div>

                    <a href="{{ route('artisans.show', $booking->artisan->id) }}" 
                       class="w-full mt-4 block px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-colors text-center">
                        View Full Profile
                    </a>
                </div>

                <!-- Action Buttons -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h3 class="text-lg font-bold mb-4">Actions</h3>
                    
                    <div class="space-y-3">
                        @if(in_array($booking->status, ['pending', 'confirmed']))
                            <form action="{{ route('bookings.cancel', $booking->id) }}" method="POST" 
                                  onsubmit="return confirm('Are you sure you want to cancel this booking?');">
                                @csrf
                                <button type="submit" class="w-full px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 transition-colors font-medium">
                                    Cancel Booking
                                </button>
                            </form>
                        @endif

                        <a href="tel:{{ $booking->artisan->user->phone }}" 
                           class="w-full block px-4 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 transition-colors text-center font-medium">
                            Call Artisan
                        </a>

                        <a href="mailto:{{ $booking->artisan->user->email }}" 
                           class="w-full block px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition-colors text-center font-medium">
                            Send Message
                        </a>
                    </div>
                </div>

                <!-- Help -->
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-6">
                    <h3 class="text-lg font-bold text-blue-900 mb-2">Need Help?</h3>
                    <p class="text-blue-700 text-sm mb-3">
                        If you have any issues with this booking, our support team is here to help.
                    </p>
                    <a href="#" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                        Contact Support →
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Review Modal (same as bookings page) -->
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

<script>
    // Review modal functionality (same as bookings page)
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