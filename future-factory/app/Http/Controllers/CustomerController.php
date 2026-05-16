<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Nodig om de ingelogde gebruiker op te halen
use App\Models\Vehicle; // Nodig om de Vehicle modellen te gebruiken

class CustomerController extends Controller
{
    /**
     * Display a listing of the vehicles belonging to the authenticated customer.
     *
     * @return \Illuminate\View\View
     */
        public function index()
    {
        /** @var \App\Models\User $customer */ // <-- VOEG DEZE DOCBLOCK TOE
        $customer = Auth::user();

        $vehicles = $customer->vehicles()
                            ->with(['plannedVehicle', 'modules' => function ($query) {
                                $query->orderBy('vehicle_module.order');
                            }])
                            ->get();

        return view('customer.vehicles.index', compact('vehicles'));
    }

    /**
     * Display the specified vehicle's details for the customer.
     * Klant kan alleen zijn eigen voertuigen zien.
     *
     * @param  \App\Models\Vehicle  $vehicle
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function show(Vehicle $vehicle)
    {
        // Controleer of het voertuig daadwerkelijk van de ingelogde klant is
        if ($vehicle->user_id !== Auth::id()) {
            // Als het voertuig niet van deze klant is, stuur terug met een foutmelding of abort.
            return redirect()->route('customer.vehicles.index')->with('error', 'U heeft geen toegang tot dit voertuig.');
            // Of: abort(403, 'Unauthorized access to this vehicle.');
        }

        // Eager-load modules en plannedVehicle voor detailweergave
        $vehicle->load(['modules' => function ($query) {
            $query->orderBy('vehicle_module.order');
        }, 'plannedVehicle']);

        return view('customer.vehicles.show', compact('vehicle'));
    }
}
