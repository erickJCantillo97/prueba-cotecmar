<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBloqueRequest;
use App\Http\Requests\UpdateBloqueRequest;
use App\Models\Bloque;
use App\Models\Project;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Http\RedirectResponse;

class BloqueController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $bloques = Bloque::with('project')->latest()->get();
        
        return Inertia::render('Bloques/Index', [
            'bloques' => $bloques,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $projects = Project::all();
        
        return Inertia::render('Bloques/Create', [
            'projects' => $projects,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreBloqueRequest $request)
    {
        Bloque::create($request->validated());
        
        return redirect()->route('bloques.index')
            ->with('success', 'Bloque creado exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Bloque $bloque)
    {
        $bloque->load('project');
        
        return Inertia::render('Bloques/Show', [
            'bloque' => $bloque,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Bloque $bloque)
    {
        $bloque->load('project');
        $projects = Project::all();
        
        return Inertia::render('Bloques/Edit', [
            'bloque' => $bloque,
            'projects' => $projects,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateBloqueRequest $request, Bloque $bloque)
    {
        $bloque->update($request->validated());
        
        return redirect()->route('bloques.index')
            ->with('success', 'Bloque actualizado exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Bloque $bloque)
    {
        $bloque->delete();
        
        return redirect()->route('bloques.index')
            ->with('success', 'Bloque eliminado exitosamente.');
    }

    /**
     * Get piezas pendientes by bloque for API.
     */
    public function getPiezasByBloque(Bloque $bloque)
    {
        return response()->json(
            $bloque->piezas()->where('estado', 'pendiente')->get()
        );
    }
}
