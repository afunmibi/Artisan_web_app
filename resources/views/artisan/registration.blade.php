<x-app-layout>
    <div class="max-w-4xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <div class="mb-6">
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                        Complete Your Artisan Profile
                    </h1>
                    <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
                        Help customers find you by providing your professional information.
                    </p>
                </div>

                <form method="POST" action="{{ route('artisan.profile.store') }}" enctype="multipart/form-data">
                    @csrf
                    
                    <!-- Business Name -->
                    <div class="mb-4">
                        <x-input-label for="business_name" :value="__('Business Name')" />
                        <x-text-input id="business_name" class="block mt-1 w-full" type="text" name="business_name" :value="old('business_name')" required />
                        <x-input-error :messages="$errors->get('business_name')" class="mt-2" />
                    </div>

                    <!-- NIN Number -->
                    <div class="mb-4">
                        <x-input-label for="nin_number" :value="__('NIN Number')" />
                        <x-text-input id="nin_number" class="block mt-1 w-full" type="text" name="nin_number" :value="old('nin_number')" required />
                        <x-input-error :messages="$errors->get('nin_number')" class="mt-2" />
                    </div>

                    <!-- Bio -->
                    <div class="mb-4">
                        <x-input-label for="bio" :value="__('Professional Bio')" />
                        <textarea id="bio" name="bio" rows="4" class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">{{ old('bio') }}</textarea>
                        <x-input-error :messages="$errors->get('bio')" class="mt-2" />
                    </div>

                    <!-- Location -->
                    <div class="mb-4">
                        <x-input-label for="location" :value="__('Location in Abeokuta')" />
                        <select id="location" name="location" class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" required>
                            <option value="">Select your area</option>
                            <option value="Abeokuta North">Abeokuta North</option>
                            <option value="Abeokuta South">Abeokuta South</option>
                            <option value="Abeokuta East">Abeokuta East</option>
                            <option value="Abeokuta West">Abeokuta West</option>
                            <option value="Oke-Ile">Oke-Ile</option>
                            <option value="Obantoko">Obantoko</option>
                            <option value="Kemta">Kemta</option>
                            <option value="Olapa">Olapa</option>
                            <option value="Adatan">Adatan</option>
                        </select>
                        <x-input-error :messages="$errors->get('location')" class="mt-2" />
                    </div>

                    <!-- Profile Image -->
                    <div class="mb-6">
                        <x-input-label for="profile_image" :value="__('Profile Image')" />
                        <input type="file" id="profile_image" name="profile_image" accept="image/*" class="block mt-1 w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer dark:text-gray-400 focus:outline-none dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400">
                        <x-input-error :messages="$errors->get('profile_image')" class="mt-2" />
                    </div>

                    <div class="flex items-center justify-end">
                        <x-primary-button class="ms-3">
                            {{ __('Submit Profile') }}
                        </x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>