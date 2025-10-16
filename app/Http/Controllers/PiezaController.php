<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePiezaRequest;
use App\Http\Requests\UpdatePiezaRequest;
use App\Models\Pieza;
use App\Models\Bloque;
use App\Models\User;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Http\RedirectResponse;

class PiezaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $piezas = Pieza::with(['bloque', 'user'])->latest()->get();
        
        return Inertia::render('Piezas/Index', [
            'piezas' => $piezas,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $bloques = Bloque::all();
        $users = User::all();
        
        return Inertia::render('Piezas/Create', [
            'bloques' => $bloques,
            'users' => $users,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePiezaRequest $request)
    {
        Pieza::create($request->validated());
        
        return redirect()->route('piezas.index')
            ->with('success', 'Pieza creada exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Pieza $pieza)
    {
        $pieza->load(['bloque', 'user']);
        
        return Inertia::render('Piezas/Show', [
            'pieza' => $pieza,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pieza $pieza)
    {
        $pieza->load(['bloque', 'user']);
        $bloques = Bloque::all();
        $users = User::all();
        
        return Inertia::render('Piezas/Edit', [
            'pieza' => $pieza,
            'bloques' => $bloques,
            'users' => $users,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePiezaRequest $request, Pieza $pieza)
    {
        $pieza->update($request->validated());
        
        return redirect()->route('piezas.index')
            ->with('success', 'Pieza actualizada exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pieza $pieza)
    {
        $pieza->delete();
        
        return redirect()->route('piezas.index')
            ->with('success', 'Pieza eliminada exitosamente.');
    }

    /**
     * Update peso real and mark as completado for API.
     */
    public function updatePeso()
    {
        $validated = request()->validate([
            'pieza_id' => 'required|exists:piezas,id',
            'peso_real' => 'required|numeric|min:0',
        ]);
        
        $pieza = Pieza::findOrFail($validated['pieza_id']);
        $pieza->update([
            'peso_real' => $validated['peso_real'],
            'estado' => 'completado',
        ]);
        
        return response()->json([
            'success' => true,
            'message' => 'Peso actualizado exitosamente',
            'pieza' => $pieza,
        ]);
    }
}
