<x-app-layout>
    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-lg rounded-lg">
                <!-- Artisan Header -->
                <div class="px-4 py-5 sm:p-6 border-b border-gray-200 dark:border-gray-700">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            @if($artisan->profile_image)
                                <img src="{{ asset('storage/' . $artisan->profile_image) }}" alt="{{ $artisan->business_name }}" class="h-16 w-16 rounded-full object-cover">
                            @else
                                <div class="h-16 w-16 rounded-full bg-gray-300 flex items-center justify-center">
                                    <svg class="h-8 w-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                </div>
                            @endif
                            <div class="ml-6">
                                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $artisan->business_name ?: $artisan->user->name }}</h1>
                                <p class="text-sm text-gray-500">{{ $artisan->user->email }}</p>
                                <p class="text-sm text-gray-500">{{ $artisan->user->phone ?: 'No phone' }}</p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-2">
                            <a href="{{ route('admin.pending-artisans') }}" class="text-indigo-600 hover:text-indigo-500">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7l18 18" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Artisan Details -->
                <div class="px-4 py-5 sm:p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Personal Information -->
                        <div>
                            <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Personal Information</h3>
                            <dl class="space-y-3">
                                <div class="flex justify-between py-3 border-b border-gray-200 dark:border-gray-700">
                                    <dt class="text-sm font-medium text-gray-500">Full Name</dt>
                                    <dd class="text-sm text-gray-900 dark:text-white">{{ $artisan->user->name }}</dd>
                                </div>
                                <div class="flex justify-between py-3 border-b border-gray-200 dark:border-gray-700">
                                    <dt class="text-sm font-medium text-gray-500">Email</dt>
                                    <dd class="text-sm text-gray-900 dark:text-white">{{ $artisan->user->email }}</dd>
                                </div>
                                <div class="flex justify-between py-3 border-b border-gray-200 dark:border-gray-700">
                                    <dt class="text-sm font-medium text-gray-500">Phone</dt>
                                    <dd class="text-sm text-gray-900 dark:text-white">{{ $artisan->user->phone ?: 'Not provided' }}</dd>
                                </div>
                                <div class="flex justify-between py-3 border-b border-gray-200 dark:border-gray-700">
                                    <dt class="text-sm font-medium text-gray-500">NIN Number</dt>
                                    <dd class="text-sm text-gray-900 dark:text-white">{{ $artisan->nin_number }}</dd>
                                </div>
                                <div class="flex justify-between py-3">
                                    <dt class="text-sm font-medium text-gray-500">Application Date</dt>
                                    <dd class="text-sm text-gray-900 dark:text-white">{{ $artisan->created_at->format('M j, Y g:i A') }}</dd>
                                </div>
                            </dl>
                        </div>

                        <!-- Business Information -->
                        <div>
                            <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Business Information</h3>
                            <dl class="space-y-3">
                                <div class="flex justify-between py-3 border-b border-gray-200 dark:border-gray-700">
                                    <dt class="text-sm font-medium text-gray-500">Business Name</dt>
                                    <dd class="text-sm text-gray-900 dark:text-white">{{ $artisan->business_name ?: 'Not set' }}</dd>
                                </div>
                                <div class="flex justify-between py-3 border-b border-gray-200 dark:border-gray-700">
                                    <dt class="text-sm font-medium text-gray-500">Location</dt>
                                    <dd class="text-sm text-gray-900 dark:text-white">{{ $artisan->location }}</dd>
                                </div>
                                <div class="py-3">
                                    <dt class="text-sm font-medium text-gray-500 mb-2 block">Bio</dt>
                                    <dd class="text-sm text-gray-900 dark:text-white">{{ $artisan->bio ?: 'No bio provided' }}</dd>
                                </div>
                            </dl>
                        </div>
                    </div>

                    <!-- Professional Bio -->
                    @if($artisan->bio)
                        <div class="mt-6">
                            <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Professional Bio</h3>
                            <p class="text-gray-600 dark:text-gray-400 bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">{{ $artisan->bio }}</p>
                        </div>
                    @endif

                    <!-- Skills & Services -->
                    @if($artisan->artisanSkills->count() > 0)
                        <div class="mt-6">
                            <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Skills & Services</h3>
                            <div class="space-y-3">
                                @foreach($artisan->artisanSkills as $artisanSkill)
                                    <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-4">
                                        <div class="flex justify-between items-start">
                                            <div class="flex-1">
                                                <h4 class="text-base font-medium text-gray-900 dark:text-white">{{ $artisanSkill->skill->name }}</h4>
                                                <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">{{ $artisanSkill->description ?: 'No description' }}</p>
                                                <div class="flex items-center mt-2 text-sm text-gray-500">
                                                    <span>{{ $artisanSkill->experience_years }} years experience</span>
                                                    @if($artisanSkill->is_active)
                                                        <span class="ml-3 px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Active</span>
                                                    @else
                                                        <span class="ml-3 px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800">Inactive</span>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="ml-4 text-right">
                                                <p class="text-lg font-bold text-indigo-600">₦{{ number_format($artisanSkill->price_per_service, 2) }}</p>
                                                <p class="text-xs text-gray-500">per service</p>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Actions -->
                <div class="px-4 py-5 sm:p-6 border-t border-gray-200 dark:border-gray-700">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-medium text-gray-900 dark:text-white">Verification Status</h3>
                            <div class="mt-2">
                                <span class="px-3 py-2 text-sm font-semibold rounded-full 
                                    @if($artisan->status === 'pending') bg-yellow-100 text-yellow-800
                                    @elseif($artisan->status === 'approved') bg-green-100 text-green-800
                                    @elseif($artisan->status === 'rejected') bg-red-100 text-red-800
                                    @endif
                                ">
                                    {{ ucfirst($artisan->status) }}
                                </span>
                            </div>
                            @if($artisan->status === 'rejected' && $artisan->rejection_reason)
                                <div class="mt-3 p-3 bg-red-50 border border-red-200 rounded-lg">
                                    <h4 class="text-sm font-medium text-red-800">Rejection Reason</h4>
                                    <p class="text-sm text-red-700 mt-1">{{ $artisan->rejection_reason }}</p>
                                </div>
                            @endif
                        </div>

                        <!-- Approval Actions -->
                        @if($artisan->status === 'pending')
                            <div class="flex space-x-3">
                                <!-- Approve Button -->
                                <form method="POST" action="{{ route('admin.artisan.approve', $artisan->id) }}" class="inline">
                                    @csrf
                                    <div class="space-y-3">
                                        <textarea name="message" rows="2" placeholder="Optional approval message..." 
                                                  class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white"></textarea>
                                        <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                                            <svg class="h-4 w-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                            </svg>
                                            Approve
                                        </button>
                                    </div>
                                </form>

                                <!-- Reject Button -->
                                <form method="POST" action="{{ route('admin.artisan.reject', $artisan->id) }}" class="inline">
                                    @csrf
                                    <div class="space-y-3">
                                        <textarea name="rejection_reason" rows="2" placeholder="Reason for rejection..." required
                                                  class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-red-500 focus:border-red-500 sm:text-sm dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white"></textarea>
                                        <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                                            <svg class="h-4 w-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                            </svg>
                                            Reject
                                        </button>
                                    </div>
                                </form>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>