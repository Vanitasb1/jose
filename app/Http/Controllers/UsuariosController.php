<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;

class UsuariosController extends Controller
{
    /**
     * Display a listing of usuarios.
     */
    public function index()
    {
        $usuarios = Usuario::orderBy('id', 'desc')->get();
        return view('usuarios.usuario', compact('usuarios'));
    }
    
    /**
     * Show the form for creating a new usuario.
     */
    public function create()
    {
        return view('usuarios.create');
    }
    
    /**
     * Store a newly created usuario in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:255',
            'paterno' => 'required|string|max:255',
        ]);
        
        $usuario = Usuario::create($data);

        // If the request expects JSON (AJAX), return the created resource
        if ($request->wantsJson() || $request->ajax()) {
            return response()->json($usuario, 201);
        }

        return redirect()->route('usuarios')->with('success', 'Usuario creado correctamente');
    }
}
