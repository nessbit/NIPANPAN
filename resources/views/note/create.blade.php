@extends('layouts.app')

@section('title', 'Crear Nota')

@section('content')

<div class="container">

    <a href="{{ route('note.index') }}" class="back">← Volver</a>

    <h2>Crear Nota</h2>

    <form method="POST" action="{{ route('note.store') }}">
        @csrf

        <div class="form-group">
            <label>Título</label>
            <input type="text" name="title" required>
        </div>

        <div class="form-group">
            <label>Descripción</label>
            <input type="text" name="description" required>
        </div>

        <div class="form-group">
            <label>Estado</label>
            <select name="done">
                <option value="0">Pendiente</option>
                <option value="1">Completado</option>
            </select>
        </div>

        <div class="form-group">
            <label>Autor</label>
            <input type="text" name="author" required>
        </div>

        <button type="submit" class="btn">Crear</button>

    </form>

</div>

@endsection