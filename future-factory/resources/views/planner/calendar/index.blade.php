<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Planning Kalender') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-6">{{ __('Productieplanning') }}</h3>

                    {{-- Succes- en foutmeldingen --}}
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

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        {{ __('Tijdslot') }}
                                    </th>
                                    @foreach ($days as $day)
                                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                            {{ $day['display_date'] }}
                                        </th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200 dark:bg-gray-800 dark:divide-gray-700">
                                @foreach ($days[0]['slots'] as $slotIndex => $slotConfig) {{-- Let op: $slotConfig is nu een array --}}
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-gray-100">
                                            {{ $slotConfig['time_slot'] }}
                                        </td>
                                        @foreach ($days as $day)
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-300 border border-gray-200 dark:border-gray-700">
                                                <div class="h-16 flex flex-col items-center justify-center text-center">
                                                    @php
                                                        // Zoek het specifieke slot voor deze dag en index
                                                        $currentSlot = $day['slots'][$slotIndex];
                                                    @endphp

                                                    @if ($currentSlot['vehicle_name'])
                                                        {{-- Voertuig is gepland, maak er een link van --}}
                                                        <a href="{{ route('planner.planned_vehicle.show', $currentSlot['planned_vehicle_id']) }}" class="font-semibold text-lg text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-200 underline">
                                                            {{ $currentSlot['vehicle_name'] }}
                                                        </a>
                                                        <form action="{{ route('planner.unplan_vehicle') }}" method="POST" class="mt-2">
                                                            @csrf
                                                            @method('DELETE')
                                                            <input type="hidden" name="vehicle_id" value="{{ $currentSlot['vehicle_id'] }}">
                                                            <input type="hidden" name="planned_date" value="{{ $day['date'] }}">
                                                            <input type="hidden" name="time_slot" value="{{ $currentSlot['time_slot'] }}">
                                                            <button type="submit" class="text-xs text-red-500 hover:text-red-700 underline">
                                                                {{ __('Verwijder') }}
                                                            </button>
                                                        </form>
                                                    @else
                                                        {{-- Tijdslot is beschikbaar --}}
                                                        <form action="{{ route('planner.plan_vehicle') }}" method="POST" class="w-full">
                                                            @csrf
                                                            <input type="hidden" name="planned_date" value="{{ $day['date'] }}">
                                                            <input type="hidden" name="time_slot" value="{{ $currentSlot['time_slot'] }}">
                                                            <select name="vehicle_id" class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm w-full text-xs">
                                                                <option value="">{{ __('Selecteer Voertuig') }}</option>
                                                                @foreach ($unplannedVehicles as $vehicle)
                                                                    <option value="{{ $vehicle->id }}">{{ $vehicle->name }}</option>
                                                                @endforeach
                                                            </select>
                                                            <button type="submit" class="mt-2 px-3 py-1 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-md shadow-sm">
                                                                {{ __('Plan') }}
                                                            </button>
                                                        </form>
                                                    @endif
                                                </div>
                                            </td>
                                        @endforeach
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>