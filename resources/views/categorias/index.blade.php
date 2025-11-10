@extends('layouts.app')

@section('title', 'Lista de Categorías')

@section('content')
    <h1>Gestión de Categorías</h1>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <h2>Crear Nueva Categoría</h2>
    <form action="{{ route('categorias.store') }}" method="POST">
        @csrf
        <input type="text" 
               name="nombre" 
               placeholder="Nombre de la categoría" 
               value="{{ old('nombre') }}"
               required>
        
        @error('nombre')
            <div style="color: rgb(255, 0, 0); margin-bottom: 10px;">{{ $message }}</div>
        @enderror
        
        <button type="submit" class="btn">Crear Categoría</button>
    </form>

    <h2>Lista de Categorías</h2>
    @if($categorias->isEmpty())
        <p>No hay categorías registradas.</p>
    @else
        <ul>
            @foreach($categorias as $categoria)
                <li>
                    <a href="{{ route('categorias.show', $categoria->id) }}">
                        {{ $categoria->nombre }}
                    </a>
                </li>
            @endforeach
        </ul>
    @endif
@endsection

