<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use App\Models\Module;
use App\Models\User;
use App\Models\ModuleTypeCompatibility; // <-- Importeer het compatibiliteitsmodel
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB; // Nodig voor de compatibiliteitscontrole

class VehicleController extends Controller
{
    /**
     * Display a listing of the resource.
     * Toont een lijst van alle voertuigen.
     */
    public function index()
    {
        $vehicles = Vehicle::latest()->paginate(10);
        return view('vehicles.index', compact('vehicles'));
    }

    /**
     * Show the form for creating a new resource.
     * Toont het formulier om een nieuw voertuig aan te maken.
     */
    public function create()
    {
        $customers = User::where('role', 'klant')->orderBy('name')->get();
        return view('vehicles.create', compact('customers'));
    }

    /**
     * Store a newly created resource in storage.
     * Slaat een nieuw voertuig op in de database.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255|unique:vehicles,name',
            'customer_name' => 'nullable|string|max:255',
            'user_id' => 'nullable|exists:users,id',
            'status' => ['required', Rule::in(['samengesteld', 'in_productie', 'gereed_voor_levering', 'geleverd'])],
        ]);

        $vehicle = Vehicle::create([
            'name' => $validatedData['name'],
            'customer_name' => $validatedData['customer_name'] ?? null,
            'user_id' => $validatedData['user_id'] ?? null,
            'status' => $validatedData['status'],
        ]);

        return redirect()->route('vehicles.configure_modules', $vehicle->id)->with('success', 'Voertuig succesvol aangemaakt! Configureer nu de modules.');
    }

    /**
     * Display the specified resource.
     * Toont de details van een specifiek voertuig.
     */
    public function show(Vehicle $vehicle)
    {
        $vehicle->load(['modules' => function ($query) {
            $query->orderBy('pivot_order');
        }]);

        $vehicle->load('user');

        return view('vehicles.show', compact('vehicle'));
    }

    /**
     * Show the form for editing the specified resource.
     * Toont het formulier om een bestaand voertuig te bewerken.
     */
    public function edit(Vehicle $vehicle)
    {
        $customers = User::where('role', 'klant')->orderBy('name')->get();
        $vehicle->load('modules');
        $selectedModules = $vehicle->modules->pluck('id')->toArray();

        return view('vehicles.edit', compact('vehicle', 'customers', 'selectedModules'));
    }

    /**
     * Update the specified resource in storage.
     * Werkt een bestaand voertuig bij in de database.
     */
    public function update(Request $request, Vehicle $vehicle)
    {
        $validatedData = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('vehicles')->ignore($vehicle->id)],
            'customer_name' => 'nullable|string|max:255',
            'user_id' => 'nullable|exists:users,id',
            'status' => ['required', Rule::in(['samengesteld', 'in_productie', 'gereed_voor_levering', 'geleverd'])],
        ]);

        $vehicle->update([
            'name' => $validatedData['name'],
            'customer_name' => $validatedData['customer_name'] ?? null,
            'user_id' => $validatedData['user_id'] ?? null,
            'status' => $validatedData['status'],
        ]);

        return redirect()->route('vehicles.index')->with('success', 'Voertuig succesvol bijgewerkt!');
    }

    /**
     * Remove the specified resource from storage.
     * Verwijdert een voertuig.
     */
    public function destroy(Vehicle $vehicle)
    {
        $vehicle->delete();

        return redirect()->route('vehicles.index')->with('success', 'Voertuig succesvol verwijderd!');
    }

    /**
     * Show the form for configuring modules for a vehicle.
     */
    public function configureModules(Request $request, Vehicle $vehicle)
    {
        $availableModules = Module::all();

        // Als het een POST request is (bijv. van een formulier op deze pagina zelf voor tijdelijke updates),
        // dan gebruiken we de geselecteerde modules uit de request.
        // Anders laden we de modules die al aan het voertuig gekoppeld zijn.
        if ($request->isMethod('post') && $request->has('selected_module_ids')) {
            $selectedModuleIds = $request->input('selected_module_ids', []);
            $tempAttachedModules = Module::whereIn('id', $selectedModuleIds)->get();

            foreach ($tempAttachedModules as $module) {
                if (!isset($module->pivot)) {
                    $module->pivot = new \stdClass();
                }
                $order = $request->input('module_order.' . $module->id, 0);
                $module->pivot->order = (int)$order > 0 ? (int)$order : 9999;
            }

            $attachedModules = $tempAttachedModules;

            session()->flash('success', 'Selectie bijgewerkt. Pas de volgorde aan en sla definitief op.');

        } else {
            $attachedModules = $vehicle->modules()->get();
        }

        $attachedModules = $attachedModules->sortBy(function($module) {
            return $module->pivot->order ?? PHP_INT_MAX;
        })->values();

        $modulesByType = $availableModules->groupBy('type');

        return view('vehicles.configure-modules', compact('vehicle', 'modulesByType', 'attachedModules'));
    }

    /**
     * Save the configured modules for a vehicle, including compatibility checks.
     */
    public function saveModules(Request $request, Vehicle $vehicle)
    {
        $validated = $request->validate([
            'selected_module_ids' => 'nullable|array',
            'selected_module_ids.*' => 'exists:modules,id',
            'module_order' => 'nullable|array',
            'module_order.*' => 'integer|min:1',
        ]);

        $selectedModuleIds = $validated['selected_module_ids'] ?? [];
        $selectedModules = Module::whereIn('id', $selectedModuleIds)->get();
        $errors = [];

        // Haal alle compatibiliteitsregels op voor snelle lookup
        $compatibleTypePairs = ModuleTypeCompatibility::all()->map(function($comp) {
            $types = [$comp->type_a, $comp->type_b];
            sort($types); // Zorgt voor consistente volgorde
            return $types[0] . '-' . $types[1];
        })->unique()->toArray();

        // --- Specifieke Compatibiliteitscontrole: Chassis en Aandrijving ---

        $chassisModules = $selectedModules->where('type', 'chassis');
        $aandrijvingModules = $selectedModules->where('type', 'aandrijving'); // Veronderstel dat 'aandrijving' het type is voor motoren/aandrijvingen

        // 1. Controleer of er precies één chassis is geselecteerd
        if ($chassisModules->count() === 0) {
            $errors[] = 'Er moet exact één chassis module geselecteerd zijn.';
        } elseif ($chassisModules->count() > 1) {
            $errors[] = 'Er kan slechts één chassis module geselecteerd zijn.';
        }

        // 2. Controleer of er precies één aandrijving is geselecteerd
        if ($aandrijvingModules->count() === 0) {
            $errors[] = 'Er moet exact één aandrijving module geselecteerd zijn.';
        } elseif ($aandrijvingModules->count() > 1) {
            $errors[] = 'Er kan slechts één aandrijving module geselecteerd zijn.';
        }

        // Voer de compatibiliteitscheck pas uit als er exact één van elk is geselecteerd
        if (empty($errors) && $chassisModules->count() === 1 && $aandrijvingModules->count() === 1) {
            $chassis = $chassisModules->first();
            $aandrijving = $aandrijvingModules->first();

            // 3. Controleer de compatibiliteit tussen het geselecteerde chassis en de aandrijving
            $sortedTypes = [$chassis->type, $aandrijving->type];
            sort($sortedTypes);
            $pairKey = $sortedTypes[0] . '-' . $sortedTypes[1];

            if (!in_array($pairKey, $compatibleTypePairs)) {
                $errors[] = 'Het geselecteerde chassis (type: "' . ucfirst(str_replace('_', ' ', $chassis->type)) . '") is niet compatibel met de geselecteerde aandrijving (type: "' . ucfirst(str_replace('_', ' ', $aandrijving->type)) . '").';
            }
        }
        // --- Einde Specifieke Compatibiliteitscontrole ---


        // --- NIEUW: Afhankelijkheidscontrole (US8) ---
        // Haal de ID's van de momenteel geselecteerde modules op voor snelle lookup
        $currentlySelectedModuleIds = $selectedModules->pluck('id')->toArray();

        foreach ($selectedModules as $module) {
            // Haal de modules op waarvan deze module afhankelijk is
            $dependencies = $module->dependsOn; // Gebruikt de 'dependsOn' relatie gedefinieerd in Module model

            foreach ($dependencies as $dependency) {
                // Controleer of de afhankelijke module (dependency) OOK geselecteerd is
                if (!in_array($dependency->id, $currentlySelectedModuleIds)) {
                    $errors[] = 'De module "' . $module->name . '" (Type: ' . ucfirst(str_replace('_', ' ', $module->type)) . ') kan niet worden gemonteerd, omdat de afhankelijke module "' . $dependency->name . '" (Type: ' . ucfirst(str_replace('_', ' ', $dependency->type)) . ') niet is geselecteerd.';
                }
            }
        }
        // --- Einde Afhankelijkheidscontrole ---


        // Stuur fouten terug als die er zijn
        if (!empty($errors)) {
            return back()->withErrors(['modules' => $errors])->withInput();
        }

        // Als alle controles succesvol zijn, synchroniseer de modules
        $modulesToAttach = [];
        if (isset($validated['selected_module_ids'])) {
            foreach ($validated['selected_module_ids'] as $moduleId) {
                $order = $validated['module_order'][$moduleId] ?? 0;
                if ($order < 1) {
                    $order = 9999;
                }
                $modulesToAttach[$moduleId] = ['order' => $order];
            }
        }

        $vehicle->modules()->sync($modulesToAttach);

        // Update de status van het voertuig
        $vehicle->update(['status' => 'in_productie']);
        // Update de totale kosten
        $vehicle->update(['total_cost' => $vehicle->modules->sum('cost')]);

        return redirect()->route('vehicles.show', $vehicle->id)->with('success', 'Modules succesvol gekoppeld en volgorde opgeslagen!');
    }
}