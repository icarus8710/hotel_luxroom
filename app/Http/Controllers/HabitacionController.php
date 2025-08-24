<?php

namespace App\Http\Controllers;

use App\Models\Habitacion;
use Illuminate\Http\Request;

class HabitacionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(Habitacion::all(), 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'numero' => 'required|string|max:10|unique:habitacions,numero',
            'tipo' => 'required|string|max:50',
            'precio' => 'required|numeric|min:0',
            'disponible' => 'boolean',
            'hotel_id' => 'required|exists:hotels,id',
        ]);

        $habitacion = Habitacion::create($validated);

        return response()->json($habitacion, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $habitacion = Habitacion::find($id);

        if (!$habitacion) {
            return response()->json(['message' => 'Habitación no encontrada'], 404);
        }

        return response()->json($habitacion, 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $habitacion = Habitacion::find($id);

        if (!$habitacion) {
            return response()->json(['message' => 'Habitación no encontrada'], 404);
        }

        $validated = $request->validate([
            'numero' => 'string|max:10|unique:habitacions,numero,' . $habitacion->id,
            'tipo' => 'string|max:50',
            'precio' => 'numeric|min:0',
            'disponible' => 'boolean',
            'hotel_id' => 'exists:hotels,id',
        ]);

        $habitacion->update($validated);

        return response()->json($habitacion, 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $habitacion = Habitacion::find($id);

        if (!$habitacion) {
            return response()->json(['message' => 'Habitación no encontrada'], 404);
        }

        $habitacion->delete();

        return response()->json(['message' => 'Habitación eliminada correctamente'], 200);
    }
}
