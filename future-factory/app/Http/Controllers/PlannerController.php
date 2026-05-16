<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\Vehicle; // Importeer Vehicle model
use App\Models\PlannedVehicle; // Importeer PlannedVehicle model
use Illuminate\Validation\Rule; // Voor de validatie
use App\Models\Module; // Importeer Module model, nodig voor updateModuleStatus
use Illuminate\Support\Facades\Log; // Importeer Log facade


class PlannerController extends Controller
{
    /**
     * Display the planner calendar.
     */
    public function index()
    {
        $startDay = Carbon::today()->startOfWeek(Carbon::MONDAY);
        $days = [];
        $timeSlots = [
            '08:00-10:00',
            '10:00-12:00',
            '13:00-15:00',
            '15:00-17:00',
        ];

        // Haal alle geplande voertuigen op voor de komende 7 dagen
        $endDate = $startDay->copy()->addDays(6)->endOfDay();
        $plannedVehicles = PlannedVehicle::with('vehicle')
            ->whereBetween('planned_date', [$startDay->toDateString(), $endDate->toDateString()])
            ->get()
            ->groupBy(function($plan) {
                return $plan->planned_date . '-' . $plan->time_slot; // Groepeer per dag en tijdslot
            });

        // Haal voertuigen op die nog niet ingepland zijn
        // OPMERKING: Deze query haalt *alle* voertuigen op die nog *nooit* ingepland zijn geweest.
        // Als een voertuig ontpland wordt, zal het hier weer verschijnen.
        $unplannedVehicles = Vehicle::whereNotIn('id', PlannedVehicle::select('vehicle_id')->get())
            ->get();

        for ($i = 0; $i < 7; $i++) {
            $day = $startDay->copy()->addDays($i);
            $daySlots = [];
            foreach ($timeSlots as $slot) {
                $key = $day->toDateString() . '-' . $slot;
                // Controleer of er al een voertuig gepland is voor dit specifieke tijdslot
                $existingPlan = $plannedVehicles->get($key);
                $daySlots[] = [
                    'time_slot' => $slot,
                    'vehicle_id' => $existingPlan ? $existingPlan->first()->vehicle_id : null,
                    'vehicle_name' => $existingPlan ? $existingPlan->first()->vehicle->name : null,
                    'planned_vehicle_id' => $existingPlan ? $existingPlan->first()->id : null, // Voeg deze toe!
                ];
            }

            $days[] = [
                'date' => $day->toDateString(),
                'display_date' => $day->format('D d-m'),
                'slots' => $daySlots,
            ];
        }

        return view('planner.calendar.index', compact('days', 'unplannedVehicles'));
    }

    /**
     * Plan a vehicle for a specific time slot.
     */
    public function planVehicle(Request $request)
    {
        $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'planned_date' => 'required|date_format:Y-m-d',
            'time_slot' => ['required', Rule::in([ // Zorg dat dit overeenkomt met de slots in index()
                '08:00-10:00',
                '10:00-12:00',
                '13:00-15:00',
                '15:00-17:00',
            ])],
        ]);

        // Controleer of dit tijdslot al bezet is
        $existingPlan = PlannedVehicle::where('planned_date', $request->planned_date)
                                      ->where('time_slot', $request->time_slot)
                                      ->first();

        if ($existingPlan) {
            return back()->with('error', 'Dit tijdslot is al bezet.');
        }

        // Controleer of dit voertuig al gepland is (voor een ander tijdslot)
        // Dit voorkomt dat hetzelfde voertuig op meerdere plekken tegelijk wordt gepland.
        $existingVehiclePlan = PlannedVehicle::where('vehicle_id', $request->vehicle_id)->first();
        if ($existingVehiclePlan) {
             return back()->with('error', 'Dit voertuig is al ingepland.');
        }

        PlannedVehicle::create([
            'vehicle_id' => $request->vehicle_id,
            'planned_date' => $request->planned_date,
            'time_slot' => $request->time_slot,
        ]);

        return back()->with('success', 'Voertuig succesvol ingepland!');
    }

    /**
     * Remove a vehicle from a specific time slot.
     */
    public function unplanVehicle(Request $request)
    {
        $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'planned_date' => 'required|date_format:Y-m-d',
            'time_slot' => ['required', Rule::in([
                '08:00-10:00',
                '10:00-12:00',
                '13:00-15:00',
                '15:00-17:00',
            ])],
        ]);

        // Zoek en verwijder de specifieke planning
        PlannedVehicle::where('vehicle_id', $request->vehicle_id)
                      ->where('planned_date', $request->planned_date)
                      ->where('time_slot', $request->time_slot)
                      ->delete();

        return back()->with('success', 'Voertuig succesvol uit de planning verwijderd!');
    }

    /**
     * Display the detailed planning for a specific planned vehicle (its modules).
     */
    public function showPlannedVehicleDetails(PlannedVehicle $plannedVehicle)
    {
        // Laad het voertuig en zijn gekoppelde modules
        // Sorteer de modules op hun 'order' in de pivot tabel
        // Zorg ervoor dat 'pivot_order' wordt gebruikt als de order kolom in de pivot tabel zo heet.
        // Als de kolom in de pivot tabel daadwerkelijk 'order' heet en niet 'pivot_order',
        // dan moet je hier 'order' gebruiken. De Vehicle model relatie specificeert 'vehicle_module.order'.
        $plannedVehicle->load(['vehicle.modules' => function ($query) {
            $query->orderBy('vehicle_module.order'); // Gebruik de expliciete tabelnaam.kolomnaam
        }]);

        // De tijdslots om te kunnen zien hoe lang het duurt
        $timeSlots = [
            '08:00-10:00',
            '10:00-12:00',
            '13:00-15:00',
            '15:00-17:00',
        ];

        // Bereken het 'slot nummer' om te bepalen hoeveel uren dit slot representeert
        $slotDurationHours = 0;
        foreach ($timeSlots as $index => $slot) {
            if ($slot === $plannedVehicle->time_slot) {
                $slotDurationHours = 2; // Elk slot is 2 uur
                break;
            }
        }

        // Bereken de verwachte totale doorlooptijd van alle modules
        $totalModuleLeadTime = $plannedVehicle->vehicle->modules->sum('lead_time');

        return view('planner.planned_vehicles.show', compact('plannedVehicle', 'totalModuleLeadTime', 'slotDurationHours'));
    }

    /**
     * Update the status of a specific module for a vehicle.
     */
    public function updateModuleStatus(Request $request)
    {
        $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'module_id' => 'required|exists:modules,id',
            'status' => ['required', Rule::in(['pending', 'in_progress', 'completed'])],
        ]);

        try {
            $vehicle = Vehicle::findOrFail($request->vehicle_id);
            // Je hoeft de module niet apart op te halen via $vehicle->modules()->where,
            // updateExistingPivot() handelt dit af.
            // De regel hieronder is overbodig, maar geen fout:
            // $module = $vehicle->modules()->where('module_id', $request->module_id)->first();

            // if (!$module) {
            //    return back()->with('module_error', 'Module niet gevonden voor dit voertuig.');
            // }

            // Update de pivot tabel. Laravel's updateExistingPivot zoekt de juiste rij.
            $vehicle->modules()->updateExistingPivot($request->module_id, [
                'status' => $request->status,
            ]);

            return back()->with('module_success', 'Status van module succesvol bijgewerkt!');

        } catch (\Exception $e) {
            // Log de fout voor debugging doeleinden (optioneel, maar aanbevolen)
            Log::error("Fout bij het bijwerken van module status: " . $e->getMessage() . " | Request: " . json_encode($request->all()));
            return back()->with('module_error', 'Fout bij het bijwerken van de module status: ' . $e->getMessage());
        }
    }

     public function completedVehiclesOverview()
    {
        // Haal alle voertuigen op die gekoppeld zijn aan een PlannedVehicle.
        // We eager-loaden 'plannedVehicle' en 'modules.pivot' om N+1 queries te voorkomen
        // en direct toegang te hebben tot de status van de modules.
        $vehicles = Vehicle::has('plannedVehicle') // Haal alleen voertuigen op die gepland zijn
            ->with(['plannedVehicle', 'modules' => function ($query) {
                // Sorteer de modules ook hier voor consistentie, al is het voor dit overzicht minder cruciaal
                $query->orderBy('vehicle_module.order');
            }])
            ->get();

        return view('planner.completed_vehicles.index', compact('vehicles'));
    }
}