<x-app-layout>
    <div class="max-w-4xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <!-- Profile Header -->
                <div class="flex items-center justify-between mb-6">
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                        My Artisan Profile
                    </h1>
                    <div class="flex items-center space-x-2">
                        <a href="{{ route('artisan.profile.edit', $artisan->id) }}" class="text-indigo-600 hover:text-indigo-500">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5h-1v5a1 1 0 01-1 1h-3v-5z" />
                            </svg>
                        </a>
                    </div>
                </div>

                <!-- Profile Image and Basic Info -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                    <div class="md:col-span-1">
                        @if($artisan->profile_image)
                            <img src="{{ asset('storage/' . $artisan->profile_image) }}" alt="{{ $artisan->business_name }}" class="h-32 w-32 rounded-full object-cover border-4 border-gray-200">
                        @else
                            <div class="h-32 w-32 rounded-full bg-gray-300 flex items-center justify-center">
                                <svg class="h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                            </div>
                        @endif
                    </div>
                    
                    <div class="md:col-span-2">
                        <div class="space-y-4">
                            <div>
                                <h3 class="text-lg font-medium text-gray-900 dark:text-white">{{ $artisan->business_name }}</h3>
                                <p class="text-sm text-gray-500">Business Name</p>
                            </div>
                            
                            <div>
                                <p class="text-sm text-gray-900 dark:text-white">{{ $artisan->location }}</p>
                                <p class="text-xs text-gray-500">Location</p>
                            </div>
                            
                            <div>
                                <p class="text-sm text-gray-900 dark:text-white">{{ $artisan->nin_number }}</p>
                                <p class="text-xs text-gray-500">NIN Number</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Bio -->
                <div class="mb-6">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-2">Professional Bio</h3>
                    <p class="text-gray-600 dark:text-gray-400">{{ $artisan->bio ?: 'No bio provided yet.' }}</p>
                </div>

                <!-- Verification Status -->
                <div class="mb-6">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Verification Status</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="flex items-center p-4 rounded-lg @if($artisan->nin_verified) bg-green-50 border-green-200 @else bg-red-50 border-red-200 @endif">
                            <svg class="h-5 w-5 @if($artisan->nin_verified) text-green-400 @else text-red-400 @endif" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 00016zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 0l-2 2a1 1 0 001.414 1.414L8 12.586l2.293 2.293a1 1 0 001.414-1.414l-2-2z" clip-rule="evenodd" />
                            </svg>
                            <div class="ml-3">
                                <p class="text-sm font-medium @if($artisan->nin_verified) text-green-800 @else text-red-800 @endif">
                                    NIN Verification
                                </p>
                                <p class="text-xs @if($artisan->nin_verified) text-green-600 @else text-red-600 @endif">
                                    @if($artisan->nin_verified) Verified @else Not Verified @endif
                                </p>
                            </div>
                        </div>
                        
                        <div class="flex items-center p-4 rounded-lg @if($artisan->phone_verified) bg-green-50 border-green-200 @else bg-red-50 border-red-200 @endif">
                            <svg class="h-5 w-5 @if($artisan->phone_verified) text-green-400 @else text-red-400 @endif" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74-4.435a1 1 0 01.54-1.06l1.548-.773a11.037 11.037 0 006.105.001 1.981 1.981 0 002.185 1.416l1.548.773a1 1 0 01.894.553l.74 4.435a1 1 0 001.986.836H17a1 1 0 001-1V4z" />
                            </svg>
                            <div class="ml-3">
                                <p class="text-sm font-medium @if($artisan->phone_verified) text-green-800 @else text-red-800 @endif">
                                    Phone Verification
                                </p>
                                <p class="text-xs @if($artisan->phone_verified) text-green-600 @else text-red-600 @endif">
                                    @if($artisan->phone_verified) Verified @else Not Verified @endif
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Profile Status -->
                    <div class="mt-4 p-4 rounded-lg @if($artisan->status === 'approved') bg-green-50 border-green-200 @elseif($artisan->status === 'pending') bg-yellow-50 border-yellow-200 @else bg-red-50 border-red-200 @endif">
                        <p class="text-sm font-medium @if($artisan->status === 'approved') text-green-800 @elseif($artisan->status === 'pending') text-yellow-800 @else text-red-800 @endif">
                            Profile Status: {{ ucfirst($artisan->status) }}
                        </p>
                        @if($artisan->status === 'rejected' && $artisan->rejection_reason)
                            <p class="text-xs @if($artisan->status === 'approved') text-green-600 @elseif($artisan->status === 'pending') text-yellow-600 @else text-red-600 @endif mt-2">
                                Reason: {{ $artisan->rejection_reason }}
                            </p>
                        @endif
                    </div>
                </div>

                <!-- Skills Summary -->
                <div>
                    <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Skills & Services</h3>
                    @if($artisan->artisanSkills->count() > 0)
                        <div class="space-y-3">
                            @foreach($artisan->artisanSkills as $artisanSkill)
                                <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-4">
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <h4 class="text-base font-medium text-gray-900 dark:text-white">{{ $artisanSkill->skill->name }}</h4>
                                            <p class="text-sm text-gray-600 dark:text-gray-400">{{ $artisanSkill->description }}</p>
                                        </div>
                                        <div class="text-right">
                                            <p class="text-lg font-bold text-indigo-600">₦{{ number_format($artisanSkill->price_per_service, 2) }}</p>
                                            <p class="text-xs text-gray-500">{{ $artisanSkill->experience_years }} years experience</p>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 002 2H6a2 2 0 002-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 00-.707.293l-1.586 1.586a1 1 0 00-.707.293H5a1 1 0 00-1 1v11a1 1 0 001 1h12a1 1 0 001-1v-5z" />
                            </svg>
                            <p class="mt-2 text-gray-500">No skills added yet.</p>
                            <a href="{{ route('artisan.skills') }}" class="text-indigo-600 hover:text-indigo-500">Add Your Skills</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>