<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Details van Voertuig') }}: {{ $vehicle->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    <div class="mb-4">
                        <a href="{{ route('customer.vehicles.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-500 focus:bg-gray-500 active:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                            {{ __('Terug naar Overzicht') }}
                        </a>
                    </div>

                    <h3 class="text-xl font-semibold text-gray-900 dark:text-gray-100 mb-6">{{ $vehicle->name }}</h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <h4 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">{{ __('Algemene Informatie') }}</h4>
                            {{-- Klantnaam is overbodig in klantweergave --}}
                            {{-- <p class="text-sm text-gray-600 dark:text-gray-400"><strong>{{ __('Klantnaam:') }}</strong> {{ $vehicle->customer_name }}</p> --}}
                            <p class="text-base text-gray-900 dark:text-gray-100 mb-2"><strong>{{ __('Huidige Status:') }}</strong>
                                <span class="px-2 inline-flex text-sm leading-5 font-semibold rounded-full
                                    @if($vehicle->status === 'concept') bg-gray-100 text-gray-800
                                    @elseif($vehicle->status === 'in_samenstelling') bg-yellow-100 text-yellow-800
                                    @elseif($vehicle->status === 'gereed_voor_planning') bg-blue-100 text-blue-800
                                    @else bg-green-100 text-green-800 @endif">
                                    {{ ucfirst(str_replace('_', ' ', $vehicle->status)) }}
                                </span>
                            </p>
                            <p class="text-base text-gray-900 dark:text-gray-100 mb-2"><strong>{{ __('Voltooiing Assemblage:') }}</strong>
                                <span class="px-2 inline-flex text-sm leading-5 font-semibold rounded-full
                                    @if($vehicle->is_completed) bg-green-100 text-green-800
                                    @else bg-yellow-100 text-yellow-800 @endif">
                                    {{ $vehicle->is_completed ? __('Voltooid') : __('In bewerking') }}
                                </span>
                            </p>
                            @if($vehicle->expected_delivery_date)
                                <p class="text-base text-gray-900 dark:text-gray-100 mb-2"><strong>{{ __('Geplande Opleverdatum:') }}</strong> {{ $vehicle->expected_delivery_date->format('d-m-Y') }}</p>
                                <p class="text-base text-gray-900 dark:text-gray-100 mb-2"><strong>{{ __('Gepland Tijdslot:') }}</strong> {{ $vehicle->plannedVehicle ? $vehicle->plannedVehicle->time_slot : 'N.v.t.' }}</p>
                            @else
                                <p class="text-base text-gray-900 dark:text-gray-100 mb-2"><strong>{{ __('Geplande Opleverdatum:') }}</strong> {{ __('Nog niet gepland.') }}</p>
                            @endif
                            <p class="text-base text-gray-900 dark:text-gray-100 mt-4 font-bold"><strong>{{ __('Totaalprijs Voertuig:') }}</strong> <span class="text-green-600 dark:text-green-400">&euro;{{ number_format($vehicle->total_cost, 2, ',', '.') }}</span></p>
                        </div>

                        <div>
                            <h4 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">{{ __('Gekoppelde Modules') }}</h4>
                            @if ($vehicle->modules->isEmpty())
                                <p class="text-gray-600 dark:text-gray-400">{{ __('Geen modules gekoppeld aan dit voertuig.') }}</p>
                            @else
                                <div class="space-y-3"> {{-- Gebruik space-y voor afstand tussen modules --}}
                                    @foreach ($vehicle->modules->sortBy('pivot.order') as $module)
                                        <div class="p-3 border border-gray-200 dark:border-gray-700 rounded-md shadow-sm flex justify-between items-center">
                                            <div>
                                                <p class="font-semibold text-gray-900 dark:text-gray-100">{{ $module->name }}</p>
                                                <p class="text-sm text-gray-600 dark:text-gray-400">Volgorde: {{ $module->pivot->order }}</p>
                                                <p class="text-sm text-gray-600 dark:text-gray-400">Status:
                                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                                                        @if($module->pivot->status === 'completed') bg-green-100 text-green-800
                                                        @elseif($module->pivot->status === 'in_progress') bg-blue-100 text-blue-800
                                                        @else bg-gray-100 text-gray-800 @endif">
                                                        {{ ucfirst(str_replace('_', ' ', $module->pivot->status)) }}
                                                    </span>
                                                </p>
                                            </div>
                                            <div class="text-right">
                                                <p class="font-bold text-green-600 dark:text-green-400">€{{ number_format($module->cost, 2, ',', '.') }}</p>
                                                <p class="text-sm text-gray-500 dark:text-gray-400">({{ $module->assembly_time_blocks }} blokken)</p>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>