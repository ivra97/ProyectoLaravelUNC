@extends('layouts.app')

@section('title', 'SiMEP - Proyectos')

@section('content')
    <section class="guarantee">
        <div class="container">
            <div class="titlepage text_align_center">
                <h1>Bienvenido <span class="blue_light">{{ session('nombre_completo') }}</span></h1>
                <p>Eres responsable de los siguientes proyectos</p>
            </div>
            <div class="row">
                @forelse ($projects as $project)
                    <div class="col-lg-3 col-md-6">
                        <article class="guarantee-box_main project-card">
                            <div class="guarantee-box text_align_center">
                                <i>
                                    <a href="{{ route('projects.show', $project->id) }}">
                                        <img src="{{ asset('images/proyectos.png') }}" width="120" alt="">
                                    </a>
                                </i>
                                <h3>
                                    <a href="{{ route('projects.show', $project->id) }}">{{ $project->titulo }}</a>
                                </h3>
                            </div>
                            <a class="read_more" href="{{ route('projects.show', $project->id) }}">Ver más</a>
                        </article>
                    </div>
                @empty
                    <div class="col-12 text_align_center">
                        <p>No tienes proyectos asignados.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
@endsection
