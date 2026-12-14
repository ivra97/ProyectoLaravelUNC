@extends('layouts.app')

@section('title', 'SiMEP - '.$project->titulo)

@section('content')
    <section class="contact">
        <div class="container">
            <div class="titlepage text_align_center">
                <h1>{{ $project->titulo }}</h1>
                <p>{{ $project->programa }}</p>
            </div>

            <section class="content-panel">
                <h2>Objetivo general</h2>
                <p>{{ $project->objetivoGeneral }}</p>
            </section>

            <section class="content-panel">
                <h2>Acciones del proyecto</h2>
                @if ((int) session('tipo') !== 6)
                    <a class="action-link" href="{{ route('projects.advances.create', $project->id) }}">Cargar avances</a>
                @endif
                <a class="action-link" href="{{ route('projects.advances.index', $project->id) }}">Ver avances cargados</a>
                <a class="action-link" href="{{ route('projects.report', $project->id) }}">Ver informe de avance</a>
            </section>

            <section class="content-panel">
                <h2>Objetivos específicos y actividades</h2>
                @forelse ($objectives as $objective)
                    <h3>{{ $objective->nombre }}</h3>
                    <ol>
                        @forelse ($activities->get($objective->id, collect()) as $activity)
                            <li>
                                <strong>{{ $activity->nombre }}</strong>
                                <span class="text-muted"> · {{ $activity->tipo }}</span>
                                <div>Estado: {{ $activity->estado ?: 'No informado' }}</div>
                                <div class="text-muted">Período reprogramado: {{ $activity->inicio2_humano }} — {{ $activity->fin2_humano }}</div>
                                @if ((int) session('tipo') !== 6)
                                    <a class="action-link" href="{{ route('projects.advances.create', ['projectId' => $project->id, 'activity' => $activity->id]) }}">Cargar avance de esta actividad</a>
                                @endif
                            </li>
                        @empty
                            <li class="text-muted">No hay actividades registradas para este objetivo.</li>
                        @endforelse
                    </ol>
                @empty
                    <p class="text-muted">No hay objetivos específicos cargados.</p>
                @endforelse
            </section>

            <section class="content-panel">
                <h2>Indicadores</h2>
                <ul>
                    @forelse ($indicators as $indicator)
                        <li>{{ $indicator->nombre }}</li>
                    @empty
                        <li class="text-muted">No hay indicadores cargados.</li>
                    @endforelse
                </ul>
            </section>

            <section class="content-panel">
                <h2>Recursos humanos</h2>
                <p>{{ $project->recursosHumanos }}</p>
                <h2>Responsable</h2>
                <p>{{ $project->responsable }}</p>
                <h2>Impacto</h2>
                <p>{{ $project->impacto }}</p>
            </section>
        </div>
    </section>
@endsection
