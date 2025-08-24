<?php

namespace App\Http\Controllers;

use App\Models\Huesped;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class HuespedController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(Huesped::all(), 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombreCompleto' => 'required|string|max:255',
            'correo' => 'required|string|email|max:255|unique:huespeds',
            'direccion' => 'nullable|string|max:255',
            'telefono' => 'nullable|string|max:20',
            'password' => 'required|string|min:6',
        ]);

        $huesped = Huesped::create([
            'nombreCompleto' => $request->nombreCompleto,
            'correo' => $request->correo,
            'direccion' => $request->direccion,
            'telefono' => $request->telefono,
            'password' => Hash::make($request->password), // encripta la clave
        ]);

        return response()->json([
            'message' => 'Huésped registrado correctamente',
            'data' => $huesped
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $huesped = Huesped::find($id);

        if (!$huesped) {
            return response()->json(['message' => 'Huésped no encontrado'], 404);
        }

        return response()->json($huesped, 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $huesped = Huesped::find($id);

        if (!$huesped) {
            return response()->json(['message' => 'Huésped no encontrado'], 404);
        }

        $request->validate([
            'nombreCompleto' => 'nullable|string|max:255',
            'correo' => 'nullable|string|email|max:255|unique:huespeds,correo,' . $id,
            'direccion' => 'nullable|string|max:255',
            'telefono' => 'nullable|string|max:20',
            'password' => 'nullable|string|min:6',
        ]);

        $huesped->update([
            'nombreCompleto' => $request->nombreCompleto ?? $huesped->nombreCompleto,
            'correo' => $request->correo ?? $huesped->correo,
            'direccion' => $request->direccion ?? $huesped->direccion,
            'telefono' => $request->telefono ?? $huesped->telefono,
            'password' => $request->password ? Hash::make($request->password) : $huesped->password,
        ]);

        return response()->json([
            'message' => 'Huésped actualizado correctamente',
            'data' => $huesped
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $huesped = Huesped::find($id);

        if (!$huesped) {
            return response()->json(['message' => 'Huésped no encontrado'], 404);
        }

        $huesped->delete();

        return response()->json(['message' => 'Huésped eliminado correctamente'], 200);
    }

    // Inicio de sesión (consulta sencilla)
    public function login(Request $request)
    {
        $request->validate([
            'correo' => 'required|string|email',
            'password' => 'required|string',
        ]);

        $huesped = Huesped::where('correo', $request->correo)->first();

        if ($huesped && Hash::check($request->password, $huesped->password)) {
            return response()->json([
                'message' => 'Inicio de sesión exitoso',
                'huesped' => $huesped
            ], 200);
        }

        return response()->json(['message' => 'Credenciales incorrectas'], 401);
    }
}
