<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Parqueo;

class ParqueoController extends Controller
{
    /**
     * Constructor - Requiere autenticación
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Mostrar dashboard de parqueos
     */
    public function dashboard()
    {
        $user = Auth::user();
        
        // Si es admin, mostrar todos los parqueos
        if ($user->isAdmin()) {
            $parqueos = Parqueo::with('user')
                ->orderBy('fecha_entrada', 'desc')
                ->paginate(10);
            $estadisticas = [
                'total' => Parqueo::count(),
                'activos' => Parqueo::where('estado', 'activo')->count(),
                'inactivos' => Parqueo::where('estado', 'inactivo')->count(),
            ];
        } else {
            // Si es usuario normal, solo mostrar sus parqueos
            $parqueos = $user->parqueos()
                ->orderBy('fecha_entrada', 'desc')
                ->paginate(10);
            $estadisticas = [
                'total' => $user->parqueos()->count(),
                'activos' => $user->parqueos()->where('estado', 'activo')->count(),
                'inactivos' => $user->parqueos()->where('estado', 'inactivo')->count(),
            ];
        }

        return view('parqueos.dashboard', compact('parqueos', 'estadisticas'));
    }

    /**
     * Mostrar formulario de crear parqueo
     */
    public function create()
    {
        return view('parqueos.create');
    }

    /**
     * Guardar nuevo parqueo
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'placa' => 'required|string|max:20|unique:parqueos,placa',
            'marca' => 'required|string|max:100',
            'modelo' => 'required|string|max:100',
            'color' => 'required|string|max:50',
            'numero_piso' => 'nullable|string|max:10',
            'numero_espacio' => 'nullable|string|max:10',
            'fecha_entrada' => 'required|date_format:Y-m-d H:i',
        ]);

        $validated['user_id'] = Auth::id();
        $validated['estado'] = 'activo';

        Parqueo::create($validated);

        if ($request->wantsJson()) {
            return response()->json(['message' => 'Parqueo registrado exitosamente'], 201);
        }

        return redirect()->route('parqueos.dashboard')->with('success', 'Parqueo registrado exitosamente');
    }

    /**
     * Mostrar formulario de editar parqueo
     */
    public function edit(Parqueo $parqueo)
    {
        // Verificar permisos
        $user = Auth::user();
        if ($parqueo->user_id !== $user->id && !$user->isAdmin()) {
            abort(403, 'No tienes permiso para editar este parqueo');
        }

        return view('parqueos.edit', compact('parqueo'));
    }

    /**
     * Actualizar parqueo
     */
    public function update(Request $request, Parqueo $parqueo)
    {
        // Verificar permisos
        $user = Auth::user();
        if ($parqueo->user_id !== $user->id && !$user->isAdmin()) {
            abort(403, 'No tienes permiso para editar este parqueo');
        }

        $validated = $request->validate([
            'placa' => 'required|string|max:20|unique:parqueos,placa,' . $parqueo->id,
            'marca' => 'required|string|max:100',
            'modelo' => 'required|string|max:100',
            'color' => 'required|string|max:50',
            'numero_piso' => 'nullable|string|max:10',
            'numero_espacio' => 'nullable|string|max:10',
            'fecha_entrada' => 'required|date_format:Y-m-d H:i',
            'fecha_salida' => 'nullable|date_format:Y-m-d H:i',
            'estado' => 'required|in:activo,inactivo',
        ]);

        $parqueo->update($validated);

        if ($request->wantsJson()) {
            return response()->json(['message' => 'Parqueo actualizado exitosamente']);
        }

        return redirect()->route('parqueos.dashboard')->with('success', 'Parqueo actualizado exitosamente');
    }

    /**
     * Eliminar parqueo
     */
    public function destroy(Parqueo $parqueo)
    {
        // Verificar permisos (solo admin puede eliminar)
        if (!Auth::user()->isAdmin()) {
            abort(403, 'No tienes permiso para eliminar parqueos');
        }

        $parqueo->delete();

        return redirect()->route('parqueos.dashboard')->with('success', 'Parqueo eliminado exitosamente');
    }

    /**
     * Registrar salida de parqueo
     */
    public function registrarSalida(Request $request, Parqueo $parqueo)
    {
        $user = Auth::user();
        if ($parqueo->user_id !== $user->id && !$user->isAdmin()) {
            abort(403, 'No tienes permiso para modificar este parqueo');
        }

        $parqueo->update([
            'fecha_salida' => now(),
            'estado' => 'inactivo',
        ]);

        if ($request->wantsJson()) {
            return response()->json(['message' => 'Salida registrada exitosamente']);
        }

        return redirect()->route('parqueos.dashboard')->with('success', 'Salida registrada exitosamente');
    }

    /**
     * Listar todos los parqueos (API para AJAX)
     */
    public function listar()
    {
        $user = Auth::user();

        if ($user->isAdmin()) {
            $parqueos = Parqueo::with('user')->get();
        } else {
            $parqueos = $user->parqueos()->get();
        }

        return response()->json($parqueos);
    }
}
