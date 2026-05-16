<?php

namespace App\Http\Controllers;

use App\Models\Module;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule; // Importeer Rule voor unieke validatie

class ModuleController extends Controller
{
    /**
     * Display a listing of the resource.
     * Toont een lijst van alle modules, inclusief soft-deleted modules voor inkopers.
     */
    public function index(Request $request)
    {
        $modules = Module::query();

        // Als de request 'show_deleted' bevat, toon ook soft-deleted modules
        if ($request->has('show_deleted')) {
            $modules->withTrashed();
        }

        $modules = $modules->latest()->paginate(10); // Sorteer op laatste aanmaakdatum

        return view('modules.index', compact('modules'));
    }

    /**
     * Show the form for creating a new resource.
     * Toont het formulier om een nieuwe module aan te maken.
     */
    public function create()
    {
        // We sturen de mogelijke module types mee naar de view
        $moduleTypes = ['chassis', 'aandrijving', 'wielen', 'stuur', 'stoelen_zadel'];
        return view('modules.create', compact('moduleTypes'));
    }

    /**
     * Store a newly created resource in storage.
     * Slaat een nieuwe module op in de database.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255|unique:modules,name',
            'type' => ['required', Rule::in(['chassis', 'aandrijving', 'wielen', 'stuur', 'stoelen_zadel'])],
            'description' => 'nullable|json', // Moet valid JSON zijn als het is ingevuld
            'assembly_time_blocks' => 'required|integer|min:1',
            'cost' => 'required|numeric|min:0',
            'image_path' => 'nullable|string|max:255', // Later uitbreiden met file upload
        ]);

        // Zorg ervoor dat de description een JSON string is, zelfs als het als array binnenkomt
        if (isset($validatedData['description']) && is_array($validatedData['description'])) {
            $validatedData['description'] = json_encode($validatedData['description']);
        }

        Module::create($validatedData);

        return redirect()->route('modules.index')->with('success', 'Module succesvol aangemaakt!');
    }

    /**
     * Display the specified resource.
     * Toont de details van een specifieke module.
     */
    public function show(Module $module)
    {
        return view('modules.show', compact('module'));
    }

    /**
     * Show the form for editing the specified resource.
     * Toont het formulier om een bestaande module te bewerken.
     */
    public function edit(Module $module)
    {
        // We sturen de mogelijke module types mee naar de view
        $moduleTypes = ['chassis', 'aandrijving', 'wielen', 'stuur', 'stoelen_zadel'];
        return view('modules.edit', compact('module', 'moduleTypes'));
    }

    /**
     * Update the specified resource in storage.
     * Werkt een bestaande module bij in de database.
     */
    public function update(Request $request, Module $module)
    {
        $validatedData = $request->validate([
            // 'unique' regel: negeer de huidige module's naam bij het controleren op uniekheid
            'name' => ['required', 'string', 'max:255', Rule::unique('modules')->ignore($module->id)],
            'type' => ['required', Rule::in(['chassis', 'aandrijving', 'wielen', 'stuur', 'stoelen_zadel'])],
            'description' => 'nullable|json',
            'assembly_time_blocks' => 'required|integer|min:1',
            'cost' => 'required|numeric|min:0',
            'image_path' => 'nullable|string|max:255',
        ]);

        // Zorg ervoor dat de description een JSON string is, zelfs als het als array binnenkomt
        if (isset($validatedData['description']) && is_array($validatedData['description'])) {
            $validatedData['description'] = json_encode($validatedData['description']);
        }

        $module->update($validatedData);

        return redirect()->route('modules.index')->with('success', 'Module succesvol bijgewerkt!');
    }

    /**
     * Remove the specified resource from storage.
     * Soft-verwijdert een module.
     */
    public function destroy(Module $module)
    {
        $module->delete(); // Dit stelt de 'deleted_at' timestamp in

        return redirect()->route('modules.index')->with('success', 'Module succesvol verwijderd!');
    }

    /**
     * Restore a soft-deleted module.
     * Herstelt een eerder soft-verwijderde module.
     */
    public function restore(Module $module)
    {
        // De 'withTrashed()' scope in de route model binding zorgt ervoor dat we
        // ook soft-deleted modules kunnen ophalen met {module}
        $module->restore(); // Dit zet 'deleted_at' op NULL

        return redirect()->route('modules.index')->with('success', 'Module succesvol hersteld!');
    }
}
