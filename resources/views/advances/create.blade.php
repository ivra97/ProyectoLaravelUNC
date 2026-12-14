@extends('layouts.app')

@section('title', 'SiMEP - Cargar avances')

@section('content')
    <section class="contact">
        <div class="container">
            <div class="titlepage text_align_center">
                <h1>{{ $project->titulo }}</h1>
                <p>Carga de avances por actividades</p>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form class="main_form content-panel" method="POST" action="{{ route('projects.advances.store', $project->id) }}" enctype="multipart/form-data">
                @csrf
                <h2>Seleccione una o varias actividades</h2>
                @forelse ($activities as $activity)
                    <label class="activity-option">
                        <input type="checkbox" name="activity_ids[]" value="{{ $activity->id }}" @checked(in_array((string) $activity->id, $selectedActivityIds, true))>
                        {{ $activity->nombre }}
                    </label>
                @empty
                    <p>No hay actividades disponibles para este proyecto.</p>
                @endforelse
                @error('activity_ids')
                    <p class="alert alert-danger">{{ $message }}</p>
                @enderror

                <label class="label" for="estado">Estado de la actividad</label>
                <select class="form-control" id="estado" name="estado" required>
                    @foreach ($statuses as $status)
                        <option value="{{ $status }}" @selected(old('estado', 'En ejecución') === $status)>{{ $status }}</option>
                    @endforeach
                </select>

                <div id="start-field">
                    <label class="label" for="inicio">Fecha de inicio</label>
                    <input class="form-control" id="inicio" name="inicio" type="date" value="{{ old('inicio') }}">
                </div>
                <div id="end-field">
                    <label class="label" for="fin">Fecha de finalización</label>
                    <input class="form-control" id="fin" name="fin" type="date" value="{{ old('fin') }}">
                </div>
                <div id="justification-field">
                    <label class="label" for="justificacion">Justificación</label>
                    <textarea class="form-control" id="justificacion" name="justificacion" rows="4">{{ old('justificacion') }}</textarea>
                </div>

                <label class="label" for="observaciones">Observaciones (opcional)</label>
                <textarea class="form-control" id="observaciones" name="observaciones" rows="4">{{ old('observaciones') }}</textarea>

                <label class="label" for="fuente">Fuente de verificación (PDF, imágenes, Word, Excel, ZIP o RAR; máximo 20 MB)</label>
                <input class="form-control-file" id="fuente" name="fuente" type="file" accept=".jpg,.jpeg,.png,.pdf,.doc,.docx,.xls,.xlsx,.zip,.rar">

                <button class="send_btn" type="submit" @disabled($activities->isEmpty())>Informar</button>
            </form>
        </div>
    </section>
@endsection

@push('scripts')
    <script src="{{ asset('js/advance-form.js') }}" defer></script>
@endpush
