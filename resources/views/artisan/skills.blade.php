<x-app-layout>
    <div class="max-w-4xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <div class="mb-6">
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                        Add Your Skills & Services
                    </h1>
                    <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
                        Tell customers what services you offer and your pricing.
                    </p>
                </div>

                @if(session('success'))
                    <div class="mb-4 p-4 bg-green-50 border border-green-200 rounded-md">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <svg class="h-5 w-5 text-green-400" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 00016zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 0l-2 2a1 1 0 001.414 1.414L8 12.586l2.293 2.293a1 1 0 001.414-1.414l-2-2z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm text-green-800">{{ session('success') }}</p>
                            </div>
                        </div>
                    </div>
                    {{ session()->forget('success') }}
                @endif

                <div id="skills-container">
                    <!-- Initial Skill Form -->
                    <div class="skill-form border border-gray-200 dark:border-gray-700 rounded-lg p-6 mb-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- Skill Selection -->
                            <div>
                                <x-input-label for="skill_id_0" :value="__('Service/Skill')" />
                                <select id="skill_id_0" name="skill_id[]" class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" required>
                                    <option value="">Select a service</option>
                                    <option value="1">Plumbing</option>
                                    <option value="2">Electrical Work</option>
                                    <option value="3">Carpentry</option>
                                    <option value="4">Painting</option>
                                    <option value="5">Welding</option>
                                    <option value="6">Tailoring</option>
                                    <option value="7">Hair Styling</option>
                                    <option value="8">Phone Repair</option>
                                    <option value="9">Auto Repair</option>
                                    <option value="10">Cleaning Services</option>
                                </select>
                            </div>

                            <!-- Price per Service -->
                            <div>
                                <x-input-label for="price_per_service_0" :value="__('Price per Service (₦)')" />
                                <x-text-input id="price_per_service_0" class="block mt-1 w-full" type="number" name="price_per_service[]" step="0.01" min="0" required />
                            </div>

                            <!-- Experience Years -->
                            <div>
                                <x-input-label for="experience_years_0" :value="__('Years of Experience')" />
                                <x-text-input id="experience_years_0" class="block mt-1 w-full" type="number" name="experience_years[]" min="0" max="50" required />
                            </div>

                            <!-- Remove Button -->
                            <div class="flex items-end">
                                <button type="button" onclick="removeSkillForm(this)" class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 hidden remove-skill-btn">
                                    Remove
                                </button>
                            </div>
                        </div>

                        <!-- Service Description -->
                        <div class="mt-4">
                            <x-input-label for="description_0" :value="__('Service Description')" />
                            <textarea id="description_0" name="description[]" rows="3" class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" placeholder="Describe your service and what customers can expect..."></textarea>
                        </div>

                        <!-- Active Status -->
                        <div class="mt-4">
                            <label class="flex items-center">
                                <input type="checkbox" name="is_active[]" value="1" checked class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                                <span class="ml-2 text-sm text-gray-600 dark:text-gray-400">Make this service active</span>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Add More Skills Button -->
                <button type="button" onclick="addSkillForm()" class="w-full py-2 px-4 border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-md text-gray-600 dark:text-gray-400 hover:border-gray-400 dark:hover:border-gray-500 hover:text-gray-900 dark:hover:text-white focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    <svg class="mx-auto h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Add Another Service
                </button>

                <form method="POST" action="{{ route('artisan.skills.store') }}" class="space-y-6">
                    @csrf
                    <div id="skills-container">
                        <!-- Initial Skill Form will be inserted here by JavaScript -->
                    </div>

                    <div class="flex items-center justify-end mt-6">
                        <a href="{{ route('artisan.dashboard') }}" class="ms-3 text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white">
                            Skip for now
                        </a>
                        <x-primary-button class="ms-3">
                            {{ __('Save Skills') }}
                        </x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        let skillCounter = 0;

        function addSkillForm() {
            skillCounter++;
            const container = document.getElementById('skills-container');
            const newForm = document.createElement('div');
            newForm.className = 'skill-form border border-gray-200 dark:border-gray-700 rounded-lg p-6 mb-4';
            newForm.innerHTML = `
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="skill_id_${skillCounter}" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Service/Skill</label>
                        <select id="skill_id_${skillCounter}" name="skill_id[]" class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" required>
                            <option value="">Select a service</option>
                            <option value="1">Plumbing</option>
                            <option value="2">Electrical Work</option>
                            <option value="3">Carpentry</option>
                            <option value="4">Painting</option>
                            <option value="5">Welding</option>
                            <option value="6">Tailoring</option>
                            <option value="7">Hair Styling</option>
                            <option value="8">Phone Repair</option>
                            <option value="9">Auto Repair</option>
                            <option value="10">Cleaning Services</option>
                        </select>
                    </div>
                    <div>
                        <label for="price_per_service_${skillCounter}" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Price per Service (₦)</label>
                        <input type="number" id="price_per_service_${skillCounter}" name="price_per_service[]" step="0.01" min="0" class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" required>
                    </div>
                    <div>
                        <label for="experience_years_${skillCounter}" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Years of Experience</label>
                        <input type="number" id="experience_years_${skillCounter}" name="experience_years[]" min="0" max="50" class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" required>
                    </div>
                    <div class="flex items-end">
                        <button type="button" onclick="removeSkillForm(this)" class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                            Remove
                        </button>
                    </div>
                </div>
                <div class="mt-4">
                    <label for="description_${skillCounter}" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Service Description</label>
                    <textarea id="description_${skillCounter}" name="description[]" rows="3" class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" placeholder="Describe your service and what customers can expect..."></textarea>
                </div>
                <div class="mt-4">
                    <label class="flex items-center">
                        <input type="checkbox" name="is_active[]" value="1" checked class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                        <span class="ml-2 text-sm text-gray-600 dark:text-gray-400">Make this service active</span>
                    </label>
                </div>
            `;
            container.appendChild(newForm);
            updateRemoveButtons();
        }

        function removeSkillForm(button) {
            button.closest('.skill-form').remove();
            updateRemoveButtons();
        }

        function updateRemoveButtons() {
            const skillForms = document.querySelectorAll('.skill-form');
            const removeButtons = document.querySelectorAll('.remove-skill-btn');
            
            removeButtons.forEach(btn => btn.classList.add('hidden'));
            
            if (skillForms.length > 1) {
                skillForms.forEach((form, index) => {
                    if (index > 0) {
                        const removeBtn = form.querySelector('button[type="button"]');
                        if (removeBtn) {
                            removeBtn.classList.remove('hidden');
                            removeBtn.classList.add('remove-skill-btn');
                        }
                    }
                });
            }
        }

        // Initialize page
        document.addEventListener('DOMContentLoaded', function() {
            updateRemoveButtons();
        });
    </script>
</x-app-layout>