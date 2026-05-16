<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Nieuw Voertuig Aanmaken') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    <form method="POST" action="{{ route('vehicles.store') }}" class="mt-6 space-y-6">
                        @csrf

                        <div>
                            <x-input-label for="name" :value="__('Naam Voertuig')" />
                            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name')" required autofocus />
                            <x-input-error class="mt-2" :messages="$errors->get('name')" />
                        </div>

                        {{-- Klantnaam (Optioneel) --}}
                        <div>
                            <x-input-label for="customer_name" :value="__('Klantnaam (Handmatig invoeren)')" />
                            <x-text-input id="customer_name" name="customer_name" type="text" class="mt-1 block w-full" :value="old('customer_name')" />
                            <x-input-error class="mt-2" :messages="$errors->get('customer_name')" />
                            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">{{ __('Dit veld is voor een vrije tekst invoer van de klantnaam.') }}</p>
                        </div>

                        {{-- Selecteer Geregistreerde Klant (user_id) --}}
                        <div>
                            <x-input-label for="user_id" :value="__('Koppel aan Geregistreerde Klant')" />
                            <select id="user_id" name="user_id" class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm mt-1 block w-full">
                                <option value="">{{ __('Geen geregistreerde klant koppelen') }}</option>
                                @foreach ($customers as $customer)
                                    <option value="{{ $customer->id }}" {{ (old('user_id') == $customer->id) ? 'selected' : '' }}>
                                        {{ $customer->name }} ({{ $customer->email }})
                                    </option>
                                @endforeach
                            </select>
                            <x-input-error class="mt-2" :messages="$errors->get('user_id')" />
                            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">{{ __('Selecteer een geregistreerde klant om dit voertuig aan te koppelen. Dit overschrijft de handmatige klantnaam niet, maar koppelt het voertuig aan een gebruikersaccount.') }}</p>
                        </div>

                        <div>
                            <x-input-label for="status" :value="__('Status')" />
                                <select id="status" name="status" class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm mt-1 block w-full" required>
                                    {{-- Aanpassen naar de waarden in je ENUM in de migratie --}}
                                    <option value="samengesteld" {{ old('status') == 'samengesteld' ? 'selected' : '' }}>{{ __('Samengesteld') }}</option>
                                    <option value="in_productie" {{ old('status') == 'in_productie' ? 'selected' : '' }}>{{ __('In Productie') }}</option>
                                    <option value="gereed_voor_levering" {{ old('status') == 'gereed_voor_levering' ? 'selected' : '' }}>{{ __('Gereed voor Levering') }}</option>
                                    <option value="geleverd" {{ old('status') == 'geleverd' ? 'selected' : '' }}>{{ __('Geleverd') }}</option>
                                </select>
                            <x-input-error class="mt-2" :messages="$errors->get('status')" />
                        </div>

                        <div class="flex items-center gap-4">
                            <x-primary-button>{{ __('Voertuig Aanmaken') }}</x-primary-button>
                            <a href="{{ route('vehicles.index') }}" class="inline-flex items-center px-4 py-2 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-500 rounded-md font-semibold text-xs text-gray-700 dark:text-gray-300 uppercase tracking-widest shadow-sm hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 disabled:opacity-25 transition ease-in-out duration-150">
                                {{ __('Annuleer') }}
                            </a>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>