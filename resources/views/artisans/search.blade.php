<x-app-layout>
    <div class="py-8 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 lg:flex lg:gap-8">
            @auth
                @if(auth()->user()->role === 'customer')
                    <x-dashboard-sidebar />
                @endif
            @endauth

            <div class="mt-6 lg:mt-0 flex-1 space-y-6">
                <div class="bg-gradient-to-r from-indigo-600 to-blue-600 text-white rounded-xl p-6 md:p-8">
                    <h1 class="text-2xl md:text-3xl font-bold">Search Results</h1>
                    <p class="mt-2 text-indigo-100">Found {{ $artisans->total() }} artisans for "{{ $searchTerm }}".</p>

                    <form action="{{ route('artisans.search') }}" method="GET" class="mt-5 flex flex-col sm:flex-row gap-3">
                        <input
                            type="text"
                            name="q"
                            value="{{ $searchTerm }}"
                            placeholder="Search by name, skill, bio, or location"
                            class="w-full px-4 py-3 border border-white/30 bg-white text-gray-900 rounded-lg focus:ring-2 focus:ring-indigo-200"
                        >
                        <button type="submit" class="px-6 py-3 bg-emerald-500 text-white rounded-lg hover:bg-emerald-600 font-semibold">
                            Search
                        </button>
                    </form>
                </div>

                @if($artisans->count() > 0)
                    <div class="bg-white rounded-xl shadow-sm p-5">
                        <h3 class="text-sm font-semibold text-gray-900 mb-3">Related searches</h3>
                        <div class="flex flex-wrap gap-2">
                            @foreach($skills->take(8) as $skill)
                                <a href="{{ route('artisans.search', ['q' => $skill->name]) }}" class="px-3 py-1.5 bg-indigo-50 text-indigo-700 text-sm rounded-full hover:bg-indigo-100">
                                    {{ $skill->name }}
                                </a>
                            @endforeach
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        @foreach($artisans as $artisan)
                            <article class="bg-white rounded-xl shadow-sm hover:shadow-md transition-shadow p-5">
                                <div class="flex items-start justify-between gap-3">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <img src="{{ $artisan->user->profile_image_url }}" alt="{{ $artisan->user->name }}" class="w-14 h-14 rounded-full object-cover">
                                        <div class="min-w-0">
                                            <h3 class="font-semibold text-gray-900 truncate">{{ $artisan->user->name }}</h3>
                                            <p class="text-sm text-gray-600">{{ $artisan->location }}</p>
                                        </div>
                                    </div>
                                    <span class="text-sm font-semibold text-amber-600">{{ number_format($artisan->average_rating, 1) }}</span>
                                </div>

                                <div class="mt-3 flex flex-wrap gap-2">
                                    @foreach($artisan->skills->take(3) as $skill)
                                        <span class="px-2 py-1 text-xs bg-indigo-50 text-indigo-700 rounded">{{ $skill->name }}</span>
                                    @endforeach
                                </div>

                                <p class="mt-3 text-sm text-gray-600 line-clamp-2">
                                    {{ $artisan->bio ?: 'Experienced artisan committed to quality service.' }}
                                </p>

                                <div class="mt-4 pt-4 border-t flex items-center justify-between">
                                    <div>
                                        @if($artisan->hourly_rate)
                                            <span class="text-base font-semibold text-emerald-600">NGN {{ number_format($artisan->hourly_rate) }}</span>
                                            <span class="text-xs text-gray-500">/hour</span>
                                        @else
                                            <span class="text-sm text-gray-500">Contact for pricing</span>
                                        @endif
                                    </div>
                                    <a href="{{ route('artisans.show', $artisan->id) }}" class="px-3 py-2 text-sm bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                                        View Profile
                                    </a>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    <div>
                        {{ $artisans->withQueryString()->links() }}
                    </div>
                @else
                    <div class="bg-white rounded-xl shadow-sm p-10 text-center">
                        <h3 class="text-lg font-semibold text-gray-900">No artisans found</h3>
                        <p class="text-gray-600 mt-2">Try another keyword or browse by skill.</p>
                        <div class="mt-5 flex flex-wrap gap-2 justify-center">
                            @foreach($skills->take(8) as $skill)
                                <a href="{{ route('artisans.by-skill', $skill->slug) }}" class="px-3 py-1.5 bg-indigo-50 text-indigo-700 text-sm rounded-full hover:bg-indigo-100">
                                    {{ $skill->name }}
                                </a>
                            @endforeach
                        </div>
                        <a href="{{ route('artisans.index') }}" class="inline-block mt-6 px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                            Browse all artisans
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
