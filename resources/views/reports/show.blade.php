@extends('layouts.app')

@section('title', 'SiMEP - Informe de avance')

@section('content')
    <section class="contact">
        <div class="container">
            <div class="titlepage text_align_center">
                <h1>{{ $project->titulo }}</h1>
                <p>Informe de avance de UEPEP</p>
            </div>
            <article class="content-panel">
                @if ($report)
                    <p><strong>Fecha:</strong> {{ \Illuminate\Support\Carbon::parse($report->fecha)->format('d/m/Y') }}</p>
                    <p>{{ $report->informe }}</p>
                @else
                    <p>No hay un informe de avance cargado para este proyecto.</p>
                @endif
            </article>
        </div>
    </section>
@endsection
