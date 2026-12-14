@extends('layouts.app')

@section('title', 'SiMEP - Avances')

@section('content')
    <section class="contact">
        <div class="container">
            <div class="titlepage text_align_center">
                <h1>{{ $project->titulo }}</h1>
                <p>Cargas de avances realizadas</p>
            </div>

            <div class="content-panel">
                @if (session('status'))
                    <p class="status-message">{{ session('status') }}</p>
                @endif
                @if ($canEdit)
                    <a class="read_more" href="{{ route('projects.advances.create', $project->id) }}">Cargar avances</a>
                @endif
                <div class="table-responsive mt-4">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>Fecha</th>
                                <th>Actividad</th>
                                <th>Estado</th>
                                <th>Observaciones / justificación</th>
                                <th>Fuente de verificación</th>
                                @if ($canEdit)
                                    <th>Acción</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($advances as $advance)
                                <tr>
                                    <td>{{ \Illuminate\Support\Carbon::parse($advance->fecha)->format('d/m/Y') }}</td>
                                    <td>{{ $advance->actividad }}</td>
                                    <td>{{ $advance->estado }}</td>
                                    <td>
                                        {{ $advance->observaciones }}
                                        @if ($advance->justificacion)
                                            <p><strong>Justificación:</strong> {{ $advance->justificacion }}</p>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($advance->fuenteValidacion)
                                            @if ($advance->archivoDisponible)
                                                <a href="{{ route('projects.advances.file', [$project->id, $advance->id]) }}">Descargar archivo</a>
                                            @else
                                                <span class="text-muted">Archivo histórico no disponible</span>
                                            @endif
                                        @endif
                                    </td>
                                    @if ($canEdit)
                                        <td>
                                            <form method="POST" action="{{ route('projects.advances.destroy', [$project->id, $advance->id]) }}" onsubmit="return confirm('¿Eliminar este avance?')">
                                                @csrf
                                                <button class="btn btn-danger btn-sm" type="submit">Eliminar</button>
                                            </form>
                                        </td>
                                    @endif
                                </tr>
                            @empty
                                <tr><td colspan="{{ $canEdit ? 6 : 5 }}">Todavía no hay avances cargados.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
@endsection
