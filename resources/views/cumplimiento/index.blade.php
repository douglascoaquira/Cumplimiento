@extends('layouts.app')
@section('title', 'Últimos registros')

@section('content')
    <div class="card shadow-sm">
        <div class="card-body">
            <h4 class="mb-3">Últimos 10 registros</h4>
            <div class="table-responsive">
                <table class="table table-striped align-middle">
                    <thead>
                    <tr>
                        <th>Id</th>
                        <th>RealizadoPor</th>
                        <th>Fecha</th>
                        <th>Completado</th>
                        <th>Comentario</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($rows as $r)
                        <tr>
                            <td>{{ $r->Id }}</td>
                            <td>{{ $r->RealizadoPor }}</td>
                            <td>{{ optional($r->Fecha)->format('Y-m-d H:i') }}</td>
                            <td>{{ $r->Completado ? 'Sí' : 'No' }}</td>
                            <td>{{ $r->Comentario }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5">Sin registros</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

