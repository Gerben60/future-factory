<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Detailplanning voor Voertuig: ') . $plannedVehicle->vehicle->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    <div class="mb-6">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">{{ __('Geplande Details') }}</h3>
                        <p><strong>{{ __('Voertuig:') }}</strong> {{ $plannedVehicle->vehicle->name }}</p>
                        <p><strong>{{ __('Klant:') }}</strong> {{ $plannedVehicle->vehicle->customer_name ?: 'N.v.t.' }}</p>
                        <p><strong>{{ __('Geplande Datum:') }}</strong> {{ \Carbon\Carbon::parse($plannedVehicle->planned_date)->format('d-m-Y') }}</p>
                        <p><strong>{{ __('Tijdslot:') }}</strong> {{ $plannedVehicle->time_slot }} ({{ $slotDurationHours }} uur)</p>
                        <p><strong>{{ __('Status Voertuig:') }}</strong>
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                                @if($plannedVehicle->vehicle->status === 'concept') bg-gray-100 text-gray-800
                                @elseif($plannedVehicle->vehicle->status === 'in_samenstelling') bg-yellow-100 text-yellow-800
                                @elseif($plannedVehicle->vehicle->status === 'gereed_voor_planning') bg-blue-100 text-blue-800
                                @else bg-green-100 text-green-800 @endif">
                                {{ ucfirst(str_replace('_', ' ', $plannedVehicle->vehicle->status)) }}
                            </span>
                        </p>
                        @if ($totalModuleLeadTime)
                            <p><strong>{{ __('Totale doorlooptijd modules:') }}</strong> {{ $totalModuleLeadTime }} minuten</p>
                            @if ($totalModuleLeadTime > ($slotDurationHours * 60))
                                <p class="text-red-500 text-sm mt-1">{{ __('Let op: De totale doorlooptijd van de modules is langer dan het geplande tijdslot!') }}</p>
                            @endif
                        @endif
                    </div>

                    {{-- Succes/Error meldingen voor module updates --}}
                    @if (session('module_success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                            <span class="block sm:inline">{{ session('module_success') }}</span>
                        </div>
                    @endif
                    @if (session('module_error'))
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                            <span class="block sm:inline">{{ session('module_error') }}</span>
                        </div>
                    @endif


                    <div class="mb-6">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">{{ __('Modules in dit Voertuig (Volgorde van Montage)') }}</h3>

                        @forelse ($plannedVehicle->vehicle->modules as $module)
                            <div class="mb-4 p-4 border border-gray-200 dark:border-gray-700 rounded-lg shadow-sm flex flex-col md:flex-row md:items-center md:justify-between">
                                <div class="mb-2 md:mb-0">
                                    <p class="text-lg font-semibold">{{ $module->pivot->order }}. {{ $module->name }}</p>
                                    <p class="text-sm text-gray-600 dark:text-gray-400">{{ $module->description }}</p>
                                    <p class="text-sm text-gray-600 dark:text-gray-400">Doorlooptijd: {{ $module->lead_time }} minuten</p>
                                    <p class="text-sm text-gray-600 dark:text-gray-400">Kosten: &euro;{{ number_format($module->cost, 2, ',', '.') }}</p>
                                </div>

                                <div class="mt-3 md:mt-0 flex items-center">
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full
                                        @if($module->pivot->status === 'pending') bg-gray-200 text-gray-800 dark:bg-gray-700 dark:text-gray-200
                                        @elseif($module->pivot->status === 'in_progress') bg-yellow-100 text-yellow-800
                                        @elseif($module->pivot->status === 'completed') bg-green-100 text-green-800
                                        @endif mr-2">
                                        {{ ucfirst(str_replace('_', ' ', $module->pivot->status)) }}
                                    </span>

                                    {{-- Formulier om status te wijzigen --}}
                                    {{-- Alleen planners en monteurs mogen de status wijzigen --}}
                                    @canany(['isPlanner', 'isMonteur'])
                                        <form action="{{ route('planner.update_module_status') }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="vehicle_id" value="{{ $plannedVehicle->vehicle->id }}">
                                            <input type="hidden" name="module_id" value="{{ $module->id }}">
                                            <select name="status" class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm text-xs">
                                                <option value="pending" {{ $module->pivot->status === 'pending' ? 'selected' : '' }}>{{ __('Nog niet begonnen') }}</option>
                                                <option value="in_progress" {{ $module->pivot->status === 'in_progress' ? 'selected' : '' }}>{{ __('In voortgang') }}</option>
                                                <option value="completed" {{ $module->pivot->status === 'completed' ? 'selected' : '' }}>{{ __('Voltooid') }}</option>
                                            </select>
                                            <button type="submit" class="ml-2 px-3 py-1 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-md shadow-sm">
                                                {{ __('Update') }}
                                            </button>
                                        </form>
                                    @endcanany
                                </div>
                            </div>
                        @empty
                            <p>{{ __('Geen modules gevonden voor dit voertuig.') }}</p>
                        @endforelse
                    </div>

                    <div class="flex mt-6">
                        <a href="{{ route('planner.calendar.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-500 focus:bg-gray-500 active:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                            {{ __('Terug naar Kalender') }}
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>