<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ModuleController;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\PlannerController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ModuleTypeCompatibilityController;

// ... (bestaande routes, zoals de welkomstpagina)

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Modulebeheer voor Inkopers
    // Gebruik 'can' middleware met de gedefinieerde Gate
    Route::middleware('can:isInkoper')->group(function () { // <-- HIER AANPASSEN
        Route::resource('modules', ModuleController::class);
        Route::patch('/modules/{module}/restore', [ModuleController::class, 'restore'])->name('modules.restore')->withTrashed();;
        Route::resource('module-type-compatibilities', ModuleTypeCompatibilityController::class);
    });

    // Voertuigbeheer voor Monteurs
    // Gebruik 'can' middleware met de gedefineerde Gate
    Route::middleware('can:isMonteur')->group(function () { // <-- HIER AANPASSEN
        Route::resource('vehicles', VehicleController::class);
        Route::match(['get', 'post'], '/vehicles/{vehicle}/configure-modules', [VehicleController::class, 'configureModules'])->name('vehicles.configure_modules');
        Route::put('/vehicles/{vehicle}/save-modules', [VehicleController::class, 'saveModules'])->name('vehicles.save_modules');
        Route::get('/vehicles/{vehicle}/configure-modules', [VehicleController::class, 'configureModules'])->name('vehicles.configure_modules');
        Route::put('/vehicles/{vehicle}/update-modules', [VehicleController::class, 'updateModules'])->name('vehicles.updateModules');
    });

        // Planner Routes
    Route::middleware('can:isPlanner')->group(function () {
        Route::get('/planner/calendar', [PlannerController::class, 'index'])->name('planner.calendar.index');
        Route::post('/planner/plan-vehicle', [PlannerController::class, 'planVehicle'])->name('planner.plan_vehicle');
        Route::delete('/planner/unplan-vehicle', [PlannerController::class, 'unplanVehicle'])->name('planner.unplan_vehicle');
        Route::get('/planner/planning/{plannedVehicle}', [PlannerController::class, 'showPlannedVehicleDetails'])->name('planner.planned_vehicle.show');
        Route::put('/planner/update-module-status', [PlannerController::class, 'updateModuleStatus'])->name('planner.update_module_status');
        Route::get('/planner/completed-vehicles', [PlannerController::class, 'completedVehiclesOverview'])->name('planner.completed_vehicles.index');
    });

        Route::middleware('can:isCustomer')->group(function () {
        Route::get('/customer/vehicles', [CustomerController::class, 'index'])->name('customer.vehicles.index');
        Route::get('/customer/vehicles/{vehicle}', [CustomerController::class, 'show'])->name('customer.vehicles.show');
    });
});

require __DIR__.'/auth.php';