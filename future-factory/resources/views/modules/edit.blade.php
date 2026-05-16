<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Module Bewerken: ') . $module->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    <form method="POST" action="{{ route('modules.update', $module->id) }}" class="mt-6 space-y-6">
                        @csrf
                        @method('PATCH') {{-- Of @method('PUT') --}}

                        <div>
                            <x-input-label for="name" :value="__('Naam Module')" />
                            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $module->name)" required autofocus />
                            <x-input-error class="mt-2" :messages="$errors->get('name')" />
                        </div>

                        <div>
                            <x-input-label for="type" :value="__('Type Module')" />
                            <select id="type" name="type" class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm mt-1 block w-full" required>
                                <option value="">{{ __('Kies een type') }}</option>
                                @foreach($moduleTypes as $type)
                                    <option value="{{ $type }}" {{ old('type', $module->type) == $type ? 'selected' : '' }}>{{ ucfirst(str_replace('_', ' ', $type)) }}</option>
                                @endforeach
                            </select>
                            <x-input-error class="mt-2" :messages="$errors->get('type')" />
                        </div>

                        <div>
                            <x-input-label for="description" :value="__('Beschrijving (JSON)')" />
                            <textarea id="description" name="description" class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm mt-1 block w-full" rows="5">{{ old('description', is_array($module->description) ? json_encode($module->description) : $module->description) }}</textarea>
                            <x-input-error class="mt-2" :messages="$errors->get('description')" />
                            <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                                {{ __('Voer een geldige JSON string in, bijv. {"materiaal": "staal", "gewicht": 150}.') }}
                            </p>
                        </div>

                        <div>
                            <x-input-label for="assembly_time_blocks" :value="__('Montagetijd (blokken)')" />
                            <x-text-input id="assembly_time_blocks" name="assembly_time_blocks" type="number" class="mt-1 block w-full" :value="old('assembly_time_blocks', $module->assembly_time_blocks)" required min="1" />
                            <x-input-error class="mt-2" :messages="$errors->get('assembly_time_blocks')" />
                        </div>

                        <div>
                            <x-input-label for="cost" :value="__('Kosten (€)')" />
                            <x-text-input id="cost" name="cost" type="number" step="0.01" class="mt-1 block w-full" :value="old('cost', $module->cost)" required min="0" />
                            <x-input-error class="mt-2" :messages="$errors->get('cost')" />
                        </div>

                        <div>
                            <x-input-label for="image_path" :value="__('Afbeeldingspad (URL of pad)')" />
                            <x-text-input id="image_path" name="image_path" type="text" class="mt-1 block w-full" :value="old('image_path', $module->image_path)" />
                            <x-input-error class="mt-2" :messages="$errors->get('image_path')" />
                            <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                                {{ __('Dit is een pad naar de afbeelding van de module (bijv. modules/chassis.png).') }}
                            </p>
                        </div>

                        <div class="flex items-center gap-4">
                            <x-primary-button>{{ __('Module Bijwerken') }}</x-primary-button>
                            <a href="{{ route('modules.index') }}" class="inline-flex items-center px-4 py-2 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-500 rounded-md font-semibold text-xs text-gray-700 dark:text-gray-300 uppercase tracking-widest shadow-sm hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 disabled:opacity-25 transition ease-in-out duration-150">
                                {{ __('Annuleer') }}
                            </a>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>