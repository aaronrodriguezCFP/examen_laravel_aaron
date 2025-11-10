@extends('layouts.app')

@section('title', 'Detalle de Categoría')

@section('content')
    <h1>Detalle de Categoría</h1>

    <div style="background-color: #f8f9fa; padding: 20px; border-radius: 4px; margin-bottom: 20px;">
        <h2>{{ $categoria->nombre }}</h2>
        <p><strong>ID:</strong> {{ $categoria->id }}</p>
        <p><strong>Creada:</strong> {{ $categoria->created_at->format('d/m/Y H:i') }}</p>
        <p><strong>Actualizada:</strong> {{ $categoria->updated_at->format('d/m/Y H:i') }}</p>
    </div>

    <a href="{{ route('categorias.index') }}" class="btn">Volver a la lista</a>
@endsection
