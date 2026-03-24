<x-app-layout>
<div class="min-h-screen bg-gray-50">
    <!-- Profile Header -->
    <div class="bg-gradient-to-r from-purple-600 to-blue-600 text-white">
        <div class="container mx-auto px-4 py-12">
            <div class="flex flex-col md:flex-row items-center md:items-start gap-8">
                <!-- Profile Image -->
                <div class="flex-shrink-0">
                    <img src="{{ $artisan->user->profile_image_url }}" 
                         alt="{{ $artisan->user->full_name }}" 
                         class="w-32 h-32 md:w-40 md:h-40 rounded-full object-cover border-4 border-white shadow-lg">
                </div>

                <!-- Basic Info -->
                <div class="flex-1 text-center md:text-left">
                    <div class="flex items-center justify-center md:justify-start gap-3 mb-2">
                        <h1 class="text-3xl md:text-4xl font-bold">{{ $artisan->user->full_name }}</h1>
                        @if($artisan->verification_status === 'approved')
                            <span class="px-3 py-1 bg-green-500 text-white text-sm font-medium rounded-full">
                                Verified ✓
                            </span>
                        @endif
                    </div>
                    
                    <div class="flex flex-col md:flex-row items-center md:items-start gap-4 text-lg mb-4">
                        <div class="flex items-center">
                            <span class="text-yellow-300">★★★★★</span>
                            <span class="ml-2">{{ number_format($artisan->average_rating, 1) }} ({{ $artisan->reviews_count }} reviews)</span>
                        </div>
                        <span class="hidden md:inline">•</span>
                        <span>📍 {{ $artisan->location }}</span>
                        <span class="hidden md:inline">•</span>
                        <span>👷 {{ $artisan->years_of_experience }} years experience</span>
                    </div>

                    @if($artisan->hourly_rate)
                        <div class="text-2xl font-bold mb-4">
                            ₦{{ number_format($artisan->hourly_rate) }}
                            <span class="text-lg font-normal opacity-90">per hour</span>
                        </div>
                    @endif

                    <div class="flex flex-wrap gap-3 justify-center md:justify-start mb-6">
                        <a href="#booking" class="px-6 py-3 bg-green-500 text-white rounded-lg hover:bg-green-600 transition-colors font-semibold">
                            Book Now
                        </a>
                        <a href="#reviews" class="px-6 py-3 bg-white/20 backdrop-blur text-white rounded-lg hover:bg-white/30 transition-colors font-semibold">
                            Read Reviews
                        </a>
                        <button onclick="window.print()" class="px-6 py-3 bg-white/20 backdrop-blur text-white rounded-lg hover:bg-white/30 transition-colors font-semibold">
                            Share Profile
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container mx-auto px-4 py-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Main Content -->
            <div class="lg:col-span-2 space-y-8">
                <!-- About Section -->
                <section class="bg-white rounded-lg shadow-md p-6">
                    <h2 class="text-2xl font-bold mb-4">About</h2>
                    <p class="text-gray-700 leading-relaxed">
                        {{ $artisan->bio ?: 'Experienced artisan committed to delivering quality work and excellent customer service. I take pride in my craft and ensure every project is completed to the highest standards.' }}
                    </p>
                </section>

                <!-- Skills Section -->
                <section class="bg-white rounded-lg shadow-md p-6">
                    <h2 class="text-2xl font-bold mb-4">Skills & Services</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach($artisan->skills as $skill)
                            <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                                <div>
                                    <h3 class="font-semibold">{{ $skill->name }}</h3>
                                    <p class="text-sm text-gray-600">{{ $skill->description }}</p>
                                </div>
                                @if($skill->pivot->hourly_rate)
                                    <span class="text-green-600 font-semibold">
                                        ₦{{ number_format($skill->pivot->hourly_rate) }}/hr
                                    </span>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </section>

                <!-- Portfolio Section -->
                @if($artisan->portfolio_images)
                <section class="bg-white rounded-lg shadow-md p-6">
                    <h2 class="text-2xl font-bold mb-4">Portfolio</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach(json_decode($artisan->portfolio_images) as $image)
                            <img src="{{ asset('storage/' . $image) }}" 
                                 alt="Portfolio work" 
                                 class="w-full h-48 object-cover rounded-lg">
                        @endforeach
                    </div>
                </section>
                @endif

                <!-- Reviews Section -->
                <section id="reviews" class="bg-white rounded-lg shadow-md p-6">
                    <h2 class="text-2xl font-bold mb-4">Customer Reviews</h2>
                    
                    <!-- Rating Distribution -->
                    <div class="mb-6">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-2xl font-bold">{{ number_format($artisan->average_rating, 1) }}</span>
                            <span class="text-gray-600">{{ $artisan->reviews_count }} reviews</span>
                        </div>
                        <div class="space-y-2">
                            @foreach([5, 4, 3, 2, 1] as $stars)
                                <div class="flex items-center gap-2">
                                    <span class="text-sm w-3">{{ $stars }}★</span>
                                    <div class="flex-1 bg-gray-200 rounded-full h-2">
                                        <div class="bg-yellow-400 h-2 rounded-full" style="width: {{ $artisan->reviews_count > 0 ? ($ratingDistribution[$stars] / $artisan->reviews_count) * 100 : 0 }}%"></div>
                                    </div>
                                    <span class="text-sm text-gray-600">{{ $ratingDistribution[$stars] }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Individual Reviews -->
                    @if($artisan->reviews->count() > 0)
                        <div class="space-y-4">
                            @foreach($artisan->reviews as $review)
                                <div class="border-b pb-4 last:border-b-0">
                                    <div class="flex items-start justify-between mb-2">
                                        <div>
                                            <h4 class="font-semibold">{{ $review->customer->full_name }}</h4>
                                            <div class="flex items-center text-sm text-gray-600">
                                                <span class="text-yellow-400">{{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}</span>
                                                <span class="ml-2">{{ $review->created_at->format('M j, Y') }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    <p class="text-gray-700">{{ $review->comment }}</p>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8">
                            <p class="text-gray-600">No reviews yet. Be the first to hire {{ $artisan->user->first_name }}!</p>
                        </div>
                    @endif
                </section>
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                <!-- Quick Booking -->
                <section id="booking" class="bg-white rounded-lg shadow-md p-6 sticky top-6">
                    <h3 class="text-xl font-bold mb-4">Book This Artisan</h3>
                    
                    @auth
                        <form action="{{ route('bookings.store') }}" method="POST" class="space-y-4">
                            @csrf
                            <input type="hidden" name="artisan_id" value="{{ $artisan->id }}">
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Service Type</label>
                                <select name="service_type" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500" required>
                                    <option value="">Select a service</option>
                                    @foreach($artisan->skills as $skill)
                                        <option value="{{ $skill->name }}">{{ $skill->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Date</label>
                                <input type="date" name="booking_date" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500" required>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Time</label>
                                <input type="time" name="booking_time" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500" required>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                                <textarea name="description" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500" placeholder="Describe what you need help with..."></textarea>
                            </div>
                            
                            <button type="submit" class="w-full px-4 py-3 bg-green-500 text-white rounded-lg hover:bg-green-600 transition-colors font-semibold">
                                Send Booking Request
                            </button>
                        </form>
                    @else
                        <div class="text-center py-4">
                            <p class="text-gray-600 mb-4">Please log in to book this artisan</p>
                            <a href="{{ route('login') }}" class="inline-block px-6 py-3 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-colors font-semibold">
                                Login to Book
                            </a>
                        </div>
                    @endif
                </section>

                <!-- Contact Information -->
                <section class="bg-white rounded-lg shadow-md p-6">
                    <h3 class="text-xl font-bold mb-4">Contact Information</h3>
                    <div class="space-y-3">
                        <div class="flex items-center text-gray-700">
                            <span class="mr-3">📱</span>
                            <span>{{ $artisan->user->phone }}</span>
                        </div>
                        <div class="flex items-center text-gray-700">
                            <span class="mr-3">✉️</span>
                            <span>{{ $artisan->user->email }}</span>
                        </div>
                        <div class="flex items-center text-gray-700">
                            <span class="mr-3">📍</span>
                            <span>{{ $artisan->location }}</span>
                        </div>
                    </div>
                </section>

                <!-- Response Time -->
                <section class="bg-blue-50 border border-blue-200 rounded-lg p-6">
                    <h3 class="text-lg font-bold mb-2 text-blue-900">Response Time</h3>
                    <p class="text-blue-700">Usually responds within {{ $artisan->response_time ?? '2-4 hours' }}</p>
                </section>
            </div>
        </div>
    </div>
</div>
</x-app-layout>