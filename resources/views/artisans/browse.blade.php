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
                    <h1 class="text-2xl md:text-3xl font-bold">Browse Verified Artisans</h1>
                    <p class="mt-2 text-indigo-100">Find the right professional by skill, location, rating, or price.</p>

                    <form action="{{ route('artisans.index') }}" method="GET" class="mt-6 grid grid-cols-1 md:grid-cols-2 xl:grid-cols-5 gap-3">
                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Search artisan name"
                            class="xl:col-span-2 w-full px-4 py-3 border border-white/30 bg-white text-gray-900 rounded-lg focus:ring-2 focus:ring-indigo-200"
                        >

                        <select name="skill" class="w-full px-4 py-3 border border-white/30 bg-white text-gray-900 rounded-lg focus:ring-2 focus:ring-indigo-200">
                            <option value="">All Skills</option>
                            @foreach($skills as $skill)
                                <option value="{{ $skill->id }}" {{ (string) request('skill') === (string) $skill->id ? 'selected' : '' }}>
                                    {{ $skill->name }} ({{ $skill->artisans_count }})
                                </option>
                            @endforeach
                        </select>

                        <select name="location" class="w-full px-4 py-3 border border-white/30 bg-white text-gray-900 rounded-lg focus:ring-2 focus:ring-indigo-200">
                            <option value="">All Locations</option>
                            @foreach($locations as $location)
                                <option value="{{ $location }}" {{ request('location') == $location ? 'selected' : '' }}>
                                    {{ $location }}
                                </option>
                            @endforeach
                        </select>

                        <select name="sort" class="w-full px-4 py-3 border border-white/30 bg-white text-gray-900 rounded-lg focus:ring-2 focus:ring-indigo-200">
                            <option value="rating_desc" {{ request('sort', 'rating_desc') === 'rating_desc' ? 'selected' : '' }}>Top Rated</option>
                            <option value="rating_asc" {{ request('sort') === 'rating_asc' ? 'selected' : '' }}>Lowest Rated</option>
                            <option value="experience_desc" {{ request('sort') === 'experience_desc' ? 'selected' : '' }}>Most Experienced</option>
                            <option value="price_asc" {{ request('sort') === 'price_asc' ? 'selected' : '' }}>Lowest Price</option>
                            <option value="price_desc" {{ request('sort') === 'price_desc' ? 'selected' : '' }}>Highest Price</option>
                        </select>

                        <button type="submit" class="px-6 py-3 bg-emerald-500 text-white rounded-lg hover:bg-emerald-600 transition-colors font-semibold">
                            Apply Filters
                        </button>
                    </form>
                </div>

                <div class="grid grid-cols-1 xl:grid-cols-4 gap-6">
                    <aside class="xl:col-span-1">
                        <div class="bg-white rounded-xl shadow-sm p-5 space-y-6">
                            <div>
                                <h3 class="text-base font-semibold text-gray-900">Minimum Rating</h3>
                                <div class="mt-3 space-y-2 text-sm">
                                    <a href="{{ route('artisans.index', array_merge(request()->except('page'), ['min_rating' => '4.5'])) }}" class="block px-3 py-2 rounded {{ request('min_rating') == '4.5' ? 'bg-indigo-100 text-indigo-700 font-medium' : 'hover:bg-gray-100 text-gray-700' }}">4.5+ stars</a>
                                    <a href="{{ route('artisans.index', array_merge(request()->except('page'), ['min_rating' => '4'])) }}" class="block px-3 py-2 rounded {{ request('min_rating') == '4' ? 'bg-indigo-100 text-indigo-700 font-medium' : 'hover:bg-gray-100 text-gray-700' }}">4.0+ stars</a>
                                    <a href="{{ route('artisans.index', array_merge(request()->except('page'), ['min_rating' => '3.5'])) }}" class="block px-3 py-2 rounded {{ request('min_rating') == '3.5' ? 'bg-indigo-100 text-indigo-700 font-medium' : 'hover:bg-gray-100 text-gray-700' }}">3.5+ stars</a>
                                </div>
                            </div>

                            @if(request()->anyFilled(['search', 'skill', 'location', 'min_rating']) || request('sort'))
                                <a href="{{ route('artisans.index') }}" class="inline-flex items-center px-4 py-2 text-sm bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200">
                                    Clear all filters
                                </a>
                            @endif
                        </div>
                    </aside>

                    <main class="xl:col-span-3 space-y-4">
                        <div class="bg-white rounded-xl shadow-sm p-5 flex items-center justify-between">
                            <div>
                                <h2 class="text-xl font-semibold text-gray-900">{{ $artisans->total() }} artisans found</h2>
                                <p class="text-sm text-gray-600 mt-1">
                                    Showing {{ $artisans->firstItem() ?? 0 }} to {{ $artisans->lastItem() ?? 0 }} of {{ $artisans->total() }}
                                </p>
                            </div>
                        </div>

                        @if($artisans->count() > 0)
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

                            <div class="pt-2">
                                {{ $artisans->withQueryString()->links() }}
                            </div>
                        @else
                            <div class="bg-white rounded-xl shadow-sm p-10 text-center">
                                <h3 class="text-lg font-semibold text-gray-900">No artisans found</h3>
                                <p class="text-gray-600 mt-2">Try adjusting your filters.</p>
                                <a href="{{ route('artisans.index') }}" class="inline-block mt-4 px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                                    Browse all artisans
                                </a>
                            </div>
                        @endif
                    </main>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
