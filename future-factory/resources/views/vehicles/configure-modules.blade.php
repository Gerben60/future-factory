@php
    use App\Models\Module;
@endphp
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Modules configureren voor: ') . $vehicle->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    @if (session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                            <span class="block sm:inline">{{ session('success') }}</span>
                        </div>
                    @endif
                    @if (session('error'))
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                            <span class="block sm:inline">{{ session('error') }}</span>
                        </div>
                    @endif

                    {{-- NIEUW: Weergave van algemene module-fouten (voor compatibiliteit) --}}
                    @if ($errors->has('modules'))
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                            <span class="font-bold">{{ __('Compatibiliteitsproblemen:') }}</span>
                            <ul class="mt-2 list-disc list-inside">
                                @foreach ($errors->get('modules') as $message)
                                    <li>{{ $message }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('vehicles.save_modules', $vehicle->id) }}" class="space-y-6">
                        @csrf
                        @method('PUT') {{-- We gebruiken PUT voor de update van modules --}}

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            {{-- Kolom 1: Geselecteerde Modules (en hun volgorde) --}}
                            <div>
                                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">{{ __('Geselecteerde Modules en Volgorde') }}</h3>
                                <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">{{ __('Geef hieronder de gewenste volgorde aan (1 voor de eerste, 2 voor de tweede, etc.).') }}</p>

                                {{-- BELANGRIJKE AANPASSING HIER: Toon old('selected_module_ids') indien aanwezig --}}
                                @php
                                    $modulesToDisplayInSelectedList = collect();
                                    if (old('selected_module_ids')) {
                                        // Haal de module-objecten op basis van de old input
                                        $ids = old('selected_module_ids');
                                        $modulesToDisplayInSelectedList = Module::whereIn('id', $ids)->get()->map(function($module) use ($ids) {
                                            // Voeg een tijdelijk 'pivot' object toe voor de 'order'
                                            $order = old('module_order.' . $module->id, 9999);
                                            $module->pivot = (object)['order' => $order];
                                            return $module;
                                        })->sortBy('pivot.order');
                                    } else {
                                        // Als er geen old input is, gebruik de modules die al aan het voertuig zijn gekoppeld
                                        $modulesToDisplayInSelectedList = $attachedModules;
                                    }
                                @endphp


                                @if($modulesToDisplayInSelectedList->isNotEmpty())
                                    <div id="selected-modules-list" class="bg-gray-50 dark:bg-gray-700 p-4 rounded-md shadow-inner space-y-3">
                                        @foreach($modulesToDisplayInSelectedList as $selectedModuleItem)
                                            <div class="flex items-center space-x-3 bg-white dark:bg-gray-800 p-3 rounded-md shadow">
                                                <input type="hidden" name="selected_module_ids[]" value="{{ $selectedModuleItem->id }}">
                                                <x-text-input type="number" name="module_order[{{ $selectedModuleItem->id }}]" value="{{ old('module_order.' . $selectedModuleItem->id, $selectedModuleItem->pivot->order ?? 9999) }}" min="1" class="w-16 text-center" required />
                                                <span class="font-semibold text-gray-900 dark:text-gray-100">{{ $selectedModuleItem->name }}</span>
                                                <span class="text-sm text-gray-600 dark:text-gray-400">({{ ucfirst(str_replace('_', ' ', $selectedModuleItem->type)) }})</span>
                                                <span class="text-sm font-semibold text-green-600 dark:text-green-400 ml-auto">€{{ number_format($selectedModuleItem->cost, 2, ',', '.') }}</span>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <p class="text-gray-500 dark:text-gray-400">{{ __('Nog geen modules geselecteerd voor dit voertuig.') }}</p>
                                @endif
                                {{-- Aangepaste foutweergave voor de module_order inputs --}}
                                @foreach($errors->get('module_order.*') as $message)
                                    <x-input-error class="mt-2" :messages="$message" />
                                @endforeach
                            </div>

                            {{-- Kolom 2: Beschikbare Modules --}}
                            <div>
                                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">{{ __('Beschikbare Modules') }}</h3>
                                <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">{{ __('Selecteer de modules die aan dit voertuig moeten worden gekoppeld.') }}</p>

                                <div class="space-y-4">
                                    @forelse($modulesByType as $type => $modules)
                                        <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded-md shadow">
                                            <h4 class="font-bold text-gray-900 dark:text-gray-100 mb-2">{{ ucfirst(str_replace('_', ' ', $type)) }}</h4>
                                            <div class="space-y-2">
                                                @foreach($modules as $module)
                                                    @php
                                                        // Controleer of deze module al geselecteerd is (houdt rekening met old input)
                                                        $isSelected = in_array($module->id, old('selected_module_ids', $attachedModules->pluck('id')->toArray()));
                                                    @endphp
                                                    <div class="flex items-center">
                                                        <input id="module-{{ $module->id }}" name="selected_module_ids[]" type="checkbox" value="{{ $module->id }}"
                                                               class="rounded dark:bg-gray-900 border-gray-300 dark:border-gray-700 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:focus:ring-indigo-600 dark:focus:ring-offset-gray-800"
                                                               {{ $isSelected ? 'checked' : '' }}>
                                                        <label for="module-{{ $module->id }}" class="ml-2 block text-sm text-gray-900 dark:text-gray-100">
                                                            {{ $module->name }} (&#8364;{{ number_format($module->cost, 2, ',', '.') }}, {{ $module->assembly_time_blocks }} blokken)
                                                        </label>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @empty
                                        <p class="text-gray-500 dark:text-gray-400">{{ __('Geen beschikbare modules gevonden.') }}</p>
                                    @endforelse
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center gap-4 mt-6">
                            <x-primary-button>{{ __('Modules Opslaan en Volgorde Bepalen') }}</x-primary-button>
                            <a href="{{ route('vehicles.show', $vehicle->id) }}" class="inline-flex items-center px-4 py-2 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-500 rounded-md font-semibold text-xs text-gray-700 dark:text-gray-300 uppercase tracking-widest shadow-sm hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 disabled:opacity-25 transition ease-in-out duration-150">
                                {{ __('Annuleer') }}
                            </a>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>