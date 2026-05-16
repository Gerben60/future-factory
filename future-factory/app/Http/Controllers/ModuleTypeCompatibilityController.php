<?php

namespace App\Http\Controllers;

use App\Models\Module; // Nodig om de beschikbare module types op te halen
use App\Models\ModuleTypeCompatibility;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ModuleTypeCompatibilityController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $compatibilities = ModuleTypeCompatibility::all();
        return view('module_type_compatibilities.index', compact('compatibilities'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Haal alle unieke module types op die in de modules tabel bestaan
        $moduleTypes = Module::select('type')->distinct()->pluck('type')->sort();

        // Als je een hardcoded lijst van types hebt, kun je die hier gebruiken:
        // $moduleTypes = ['chassis', 'wielen', 'stuur', 'stoelen', 'motor', 'carrosserie', 'interieur'];

        return view('module_type_compatibilities.create', compact('moduleTypes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $request->validate([
            'type_a' => [
                'required',
                'string',
                Rule::in(Module::select('type')->distinct()->pluck('type')), // Zorg dat type_a een bestaand module type is
            ],
            'type_b' => [
                'required',
                'string',
                Rule::in(Module::select('type')->distinct()->pluck('type')), // Zorg dat type_b een bestaand module type is
                // Voorkom dat een type met zichzelf compatibel wordt verklaard, tenzij dit expliciet gewenst is.
                // Logisch gezien is A met A compatibel overbodig, tenzij je specifieke regels daarvoor hebt.
                Rule::notIn([$request->input('type_a')]),
            ],
        ], [
            'type_b.not_in' => 'Een module type kan niet compatibel zijn met zichzelf.',
        ]);

        // Sorteer de types om duplicaten (chassis-wielen vs wielen-chassis) te voorkomen in de database
        $types = [$request->type_a, $request->type_b];
        sort($types); // Sorteer alfabetisch

        // Controleer of de compatibiliteit al bestaat, ongeacht de volgorde
        $existingCompatibility = ModuleTypeCompatibility::where(function ($query) use ($types) {
            $query->where('type_a', $types[0])
                  ->where('type_b', $types[1]);
        })->orWhere(function ($query) use ($types) {
            $query->where('type_a', $types[1])
                  ->where('type_b', $types[0]);
        })->first();


        if ($existingCompatibility) {
            return back()->withErrors(['type_a' => 'Deze compatibiliteitsregel bestaat al.'])->withInput();
        }

        ModuleTypeCompatibility::create([
            'type_a' => $types[0],
            'type_b' => $types[1],
        ]);

        return redirect()->route('module-type-compatibilities.index')->with('success', 'Compatibiliteitsregel succesvol toegevoegd.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ModuleTypeCompatibility $moduleTypeCompatibility)
    {
         $moduleTypeCompatibility->delete();
        return redirect()->route('module-type-compatibilities.index')->with('success', 'Compatibiliteitsregel succesvol verwijderd.');
    }
}
