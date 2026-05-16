<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Voertuig Details: ') . $vehicle->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    <div class="mb-6">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">{{ __('Voertuiginformatie') }}</h3>
                        <p><strong>{{ __('Naam:') }}</strong> {{ $vehicle->name }}</p>
                        {{-- NIEUW: Toon de gekoppelde klant als deze bestaat --}}
                        @if ($vehicle->user)
                            <p><strong>{{ __('Gekoppelde Klant:') }}</strong> {{ $vehicle->user->name }} ({{ $vehicle->user->email }})</p>
                        @endif
                        <p><strong>{{ __('Klantnaam (handmatig):') }}</strong> {{ $vehicle->customer_name ?: 'N.v.t.' }}</p>
                        <p><strong>{{ __('Status:') }}</strong>
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                                @if($vehicle->status === 'samengesteld') bg-blue-100 text-blue-800
                                @elseif($vehicle->status === 'in_productie') bg-yellow-100 text-yellow-800
                                @elseif($vehicle->status === 'gereed_voor_levering') bg-green-100 text-green-800
                                @elseif($vehicle->status === 'geleverd') bg-gray-100 text-gray-800
                                @else bg-gray-100 text-gray-800 @endif"> {{-- Fallback voor onbekende statussen --}}
                                {{ ucfirst(str_replace('_', ' ', $vehicle->status)) }}
                            </span>
                        </p>
                        <p><strong>{{ __('Aangemaakt op:') }}</strong> {{ $vehicle->created_at->format('d-m-Y H:i') }}</p>
                        <p><strong>{{ __('Laatst bijgewerkt:') }}</strong> {{ $vehicle->updated_at->format('d-m-Y H:i') }}</p>
                        {{-- NIEUW: Toon de totale kosten van het voertuig --}}
                        <p class="mt-4 text-lg font-bold text-gray-900 dark:text-gray-100">
                            <strong>{{ __('Totale Kosten Voertuig:') }}</strong> <span class="text-green-600 dark:text-green-400">€{{ number_format($vehicle->total_cost, 2, ',', '.') }}</span>
                        </p>
                    </div>

                    <div class="mb-6">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">{{ __('Gekoppelde Modules') }}</h3>

                        @forelse ($vehicle->modules as $module)
                            <div class="mb-2 p-3 border border-gray-200 dark:border-gray-700 rounded-md">
                                <p><strong>{{ __('Naam:') }}</strong> {{ $module->name }}</p>
                                <p><strong>{{ __('Volgorde:') }}</strong> {{ $module->pivot->order }}</p>
                                {{-- NIEUW: Toon kosten van de individuele module --}}
                                <p><strong>{{ __('Kosten:') }}</strong> <span class="text-green-600 dark:text-green-400">€{{ number_format($module->cost, 2, ',', '.') }}</span></p>
                                <p><strong>{{ __('Montagetijd:') }}</strong> {{ $module->assembly_time_blocks }} blokken</p>
                                <p class="text-sm text-gray-600 dark:text-gray-400">{{ $module->description }}</p>
                            </div>
                        @empty
                            <p>{{ __('Er zijn nog geen modules gekoppeld aan dit voertuig.') }}</p>
                        @endforelse
                    </div>

                    <div class="flex mt-6">
                        <a href="{{ route('vehicles.edit', $vehicle->id) }}" class="inline-flex items-center px-4 py-2 bg-gray-800 dark:bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-white dark:text-gray-800 uppercase tracking-widest hover:bg-gray-700 dark:hover:bg-white focus:bg-gray-700 dark:focus:bg-white active:bg-gray-900 dark:active:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150 mr-4">
                            {{ __('Bewerk Voertuig') }}
                        </a>
                        <a href="{{ route('vehicles.configure_modules', $vehicle->id) }}" class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-500 focus:bg-green-500 active:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150 mr-4">
                            {{ __('Configureer Modules') }}
                        </a>
                        <a href="{{ route('vehicles.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-500 focus:bg-gray-500 active:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                            {{ __('Terug naar Overzicht') }}
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>