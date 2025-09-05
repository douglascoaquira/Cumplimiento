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
            <div class="d-flex justify-content-between mb-3">
                <a href="{{ route('cumplimiento.create') }}" class="btn" style="background-color: #C5E86C; color: #000;">
                    <i class="bi bi-arrow-left"></i> Anterior
                </a>
                <a href="{{ route('cumplimiento.create3') }}" class="btn" style="background-color: #C5E86C; color: #000;">
                    Siguiente <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <h4 class="mb-5">2. ¿Qué actividades se realizaron en el mes?</h4>

            @if(session('success2'))
                <div class="alert alert-success">{{ session('success2') }}</div>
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

            <form action="{{ route('cumplimiento.store2') }}" method="POST" class="row g-3">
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
                    <label class="form-label">Tipo de Tarea</label>
                    <select name="TipoArea" class="form-select" required>
                        <option value="" disabled selected>Selecciona un tipo</option>
                        <option value="evaluacion" @selected(old('TipoArea') === 'evaluacion')>Evaluación Ing. Producto</option>
                        <option value="capacitacion" @selected(old('TipoArea') === 'capacitacion')>Capacitación</option>
                        <option value="demostracion" @selected(old('TipoArea') === 'demostracion')>Demostración</option>
                        <option value="encuesta" @selected(old('TipoArea') === 'encuesta')>Encuesta</option>
                        <option value="otros" @selected(old('TipoArea') === 'otros')>Otros</option>
                    </select>
                </div>

                <div class="col-12">
                    <label class="form-label">Comentario</label>
                    <textarea name="Comentario" rows="3" class="form-control">{{ old('Comentario') }}</textarea>
                </div>

                <div class="col-12">
                    <button class="btn" style="background-color: #C5E86C; color: #000;">
                        <i class="bi bi-save"></i> Guardar
                    </button>
                </div>
            </form>

        </div>
    </div>
@endsection


