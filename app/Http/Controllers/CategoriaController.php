<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    //lista de categorías
    public function index()
    {
        $categorias = Categoria::all();
        return view('categorias.index', compact('categorias'));
    }

    //guarda nueva categoría
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|unique:categorias|max:255'
        ]);

        Categoria::create([
            'nombre' => $request->nombre
        ]);

        return redirect()->route('categorias.index')
                         ->with('success', 'Categoría creada exitosamente');
    }

    //detalle cwtegoría
    public function show(Categoria $categoria)
    {
        return view('categorias.show', compact('categoria'));
    }
}

