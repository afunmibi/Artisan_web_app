@php
    $user = auth()->user();
    $role = $user?->role;

    $links = match ($role) {
        'admin' => [
            ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'active' => 'admin.dashboard'],
            ['label' => 'Pending Artisans', 'route' => 'admin.pending-artisans', 'active' => 'admin.pending-artisans'],
            ['label' => 'All Artisans', 'route' => 'admin.artisans', 'active' => 'admin.artisans'],
            ['label' => 'Customers', 'route' => 'admin.customers', 'active' => 'admin.customers'],
            ['label' => 'Bookings', 'route' => 'admin.bookings', 'active' => 'admin.bookings'],
        ],
        'artisan' => [
            ['label' => 'Dashboard', 'route' => 'artisan.dashboard', 'active' => 'artisan.dashboard'],
            ['label' => 'My Profile', 'route' => 'artisan.profile', 'active' => 'artisan.profile'],
            ['label' => 'Skills', 'route' => 'artisan.skills', 'active' => 'artisan.skills'],
            ['label' => 'Bookings', 'route' => 'artisan.bookings', 'active' => 'artisan.bookings'],
        ],
        'customer' => [
            ['label' => 'Dashboard', 'route' => 'customer.dashboard', 'active' => 'customer.dashboard'],
            ['label' => 'My Bookings', 'route' => 'customer.bookings', 'active' => 'customer.bookings'],
            ['label' => 'Browse Artisans', 'route' => 'artisans.index', 'active' => 'artisans.index'],
            ['label' => 'Profile', 'route' => 'profile.edit', 'active' => 'profile.edit'],
        ],
        default => [
            ['label' => 'Dashboard', 'route' => 'dashboard', 'active' => 'dashboard'],
            ['label' => 'Profile', 'route' => 'profile.edit', 'active' => 'profile.edit'],
        ],
    };
@endphp

<aside class="w-full lg:w-64 lg:shrink-0">
    <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg p-4">
        <p class="text-xs uppercase tracking-wide text-gray-500 dark:text-gray-400">{{ ucfirst($role ?? 'user') }} panel</p>
        <nav class="mt-4 space-y-1">
            @foreach ($links as $link)
                <a
                    href="{{ route($link['route']) }}"
                    class="block rounded-md px-3 py-2 text-sm font-medium transition-colors {{ request()->routeIs($link['active']) ? 'bg-indigo-100 text-indigo-700 dark:bg-indigo-900/40 dark:text-indigo-300' : 'text-gray-700 hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-gray-700' }}"
                >
                    {{ $link['label'] }}
                </a>
            @endforeach
        </nav>
    </div>
</aside>
