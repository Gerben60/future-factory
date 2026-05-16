<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Module Details: ') . $module->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">{{ __('Algemene Informatie') }}</h3>

                            <div class="mb-4">
                                <p class="text-sm text-gray-500 dark:text-gray-400">{{ __('Naam:') }}</p>
                                <p class="text-base text-gray-900 dark:text-gray-100">{{ $module->name }}</p>
                            </div>

                            <div class="mb-4">
                                <p class="text-sm text-gray-500 dark:text-gray-400">{{ __('Type:') }}</p>
                                <p class="text-base text-gray-900 dark:text-gray-100">{{ ucfirst(str_replace('_', ' ', $module->type)) }}</p>
                            </div>

                            <div class="mb-4">
                                <p class="text-sm text-gray-500 dark:text-gray-400">{{ __('Kosten:') }}</p>
                                <p class="text-base text-gray-900 dark:text-gray-100">€{{ number_format($module->cost, 2, ',', '.') }}</p>
                            </div>

                            <div class="mb-4">
                                <p class="text-sm text-gray-500 dark:text-gray-400">{{ __('Montagetijd (blokken):') }}</p>
                                <p class="text-base text-gray-900 dark:text-gray-100">{{ $module->assembly_time_blocks }}</p>
                            </div>

                            <div class="mb-4">
                                <p class="text-sm text-gray-500 dark:text-gray-400">{{ __('Afbeeldingspad:') }}</p>
                                <p class="text-base text-gray-900 dark:text-gray-100">{{ $module->image_path ?: 'N.v.t.' }}</p>
                                @if($module->image_path)
                                    <img src="{{ asset('storage/' . $module->image_path) }}" alt="{{ $module->name }}" class="mt-2 max-w-xs h-auto rounded shadow">
                                @endif
                            </div>

                            <div class="mb-4">
                                <p class="text-sm text-gray-500 dark:text-gray-400">{{ __('Status:') }}</p>
                                <p class="text-base text-gray-900 dark:text-gray-100">
                                    @if ($module->trashed())
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                            {{ __('Verwijderd') }} ({{ $module->deleted_at->format('d-m-Y H:i') }})
                                        </span>
                                    @else
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                            {{ __('Actief') }}
                                        </span>
                                    @endif
                                </p>
                            </div>
                        </div>

                        <div>
                            <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">{{ __('Details Beschrijving') }}</h3>
                            @if(is_array($module->description) && !empty($module->description))
                                <dl class="divide-y divide-gray-200 dark:divide-gray-700">
                                    @foreach($module->description as $key => $value)
                                        <div class="py-3 flex justify-between text-sm font-medium">
                                            <dt class="text-gray-500 dark:text-gray-400">{{ ucfirst(str_replace('_', ' ', $key)) }}:</dt>
                                            <dd class="text-gray-900 dark:text-gray-100">{{ is_array($value) ? implode(', ', $value) : $value }}</dd>
                                        </div>
                                    @endforeach
                                </dl>
                            @else
                                <p class="text-gray-500 dark:text-gray-400">{{ __('Geen specifieke beschrijving beschikbaar.') }}</p>
                            @endif
                        </div>
                    </div>

                    <div class="mt-6 flex items-center gap-4">
                        <a href="{{ route('modules.edit', $module->id) }}">
                            <x-primary-button>{{ __('Bewerk Module') }}</x-primary-button>
                        </a>
                        <a href="{{ route('modules.index') }}" class="inline-flex items-center px-4 py-2 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-500 rounded-md font-semibold text-xs text-gray-700 dark:text-gray-300 uppercase tracking-widest shadow-sm hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 disabled:opacity-25 transition ease-in-out duration-150">
                            {{ __('Terug naar Overzicht') }}
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>