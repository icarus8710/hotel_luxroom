<?php

namespace App\Http\Controllers;

use App\Models\Reserva;
use Illuminate\Http\Request;

class ReservaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $reservas = Reserva::with(['habitacion', 'huesped'])->get();
        return response()->json($reservas, 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'numeroReserva' => 'required|unique:reservas',
            'fechaEntrada' => 'required|date|after_or_equal:today',
            'fechaSalida' => 'required|date|after:fechaEntrada',
            'habitacion_id' => 'required|exists:habitacions,id',
            'huesped_id' => 'required|exists:huespeds,id',
        ]);

        // Validar que la habitación no esté ocupada en ese rango de fechas
        $ocupada = Reserva::where('habitacion_id', $request->habitacion_id)
            ->where(function ($query) use ($request) {
                $query->whereBetween('fechaEntrada', [$request->fechaEntrada, $request->fechaSalida])
                    ->orWhereBetween('fechaSalida', [$request->fechaEntrada, $request->fechaSalida]);
            })
            ->exists();

        if ($ocupada) {
            return response()->json(['message' => 'La habitación ya está ocupada en esas fechas'], 400);
        }

        $reserva = Reserva::create($request->all());

        return response()->json([
            'message' => 'Reserva creada con éxito',
            'data' => $reserva
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $reserva = Reserva::with(['habitacion', 'huesped'])->find($id);

        if (!$reserva) {
            return response()->json(['message' => 'Reserva no encontrada'], 404);
        }

        return response()->json($reserva, 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request,  $id)
    {
        $reserva = Reserva::find($id);

        if (!$reserva) {
            return response()->json(['message' => 'Reserva no encontrada'], 404);
        }

        $request->validate([
            'fechaEntrada' => 'sometimes|date',
            'fechaSalida' => 'sometimes|date|after:fechaEntrada',
            'habitacion_id' => 'sometimes|exists:habitacions,id',
            'huesped_id' => 'sometimes|exists:huespeds,id',
        ]);

        $reserva->update($request->all());

        return response()->json([
            'message' => 'Reserva actualizada con éxito',
            'data' => $reserva
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $reserva = Reserva::find($id);

        if (!$reserva) {
            return response()->json(['message' => 'Reserva no encontrada'], 404);
        }

        $reserva->delete();

        return response()->json(['message' => 'Reserva eliminada con éxito'], 200);
    }
}
