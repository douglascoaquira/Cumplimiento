@extends('layouts.app')
@section('title', 'Registrar Cumplimiento')

@section('styles')
    <style>
        .trasparente {
            background-color: rgba(12, 83, 76, 0.8) !important;
            border-bottom: none !important;
            color: white !important;
        }
    </style>
@endsection

@section('content')

    <div class="card shadow-sm mb-3 trasparente">
        <div class="card-header text-center">
            <h3 class="">Registrar Cumplimiento</h3>
        </div>
    </div>
    <div class="card shadow-sm trasparente">
        <div class="card-body">

            <div class="d-flex justify-content-end mb-3">
                <a href="{{ route('cumplimiento.create2') }}" class="btn" style="background-color: #C5E86C; color: #000;">
                    Siguiente <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <h4 class="mb-5">1. ¿Se realizó la premiación del operador del mes?</h4>

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $e)
                            <li>{{ $e }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('cumplimiento.store') }}" method="POST" class="row g-3">
                @csrf

                <div class="col-md-6">
                    <label class="form-label">Realizado Por</label>
                    <select name="RealizadoPor" class="form-select" required>
                        <option value="" disabled selected>Seleccione un nombre</option>
                        <option value="Adrian Holguin" @selected(old('RealizadoPor') === 'Adrian Holguin')>Adrian Holguin</option>
                        <option value="Junior Vasquez" @selected(old('RealizadoPor') === 'Junior Vasquez')>Junior Vasquez</option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Fecha</label>
                    <input type="date" name="Fecha" class="form-control" required
                           value="{{ old('Fecha') }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Completado</label>
                    <select name="Completado" class="form-select" required>
                        <option value="" disabled selected>Selecciona un opcion</option>
                        <option value="1" @selected(old('Completado')==='1')>Sí</option>
                        <option value="0" @selected(old('Completado')==='0')>No</option>
                    </select>
                </div>

                <div class="col-12">
                    <label class="form-label">Comentario</label>
                    <textarea name="Comentario" rows="3" class="form-control">{{ old('Comentario') }}</textarea>
                </div>

                <div class="col-12">
                    <button class="btn" style="background-color: #C5E86C; color: #000;">
                        <i class="bi bi-save"></i> Guardar</button>
                </div>
            </form>
        </div>
    </div>

@endsection

