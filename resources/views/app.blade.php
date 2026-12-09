@extends('corps')
@section('title', 'Néo Affiches : accueil')
@section('page', 'home')

@section('content')
@php
    $ring = [
        ['titre'=>'Interstellar','img'=>'gojo2.jpg'],
        ['titre'=>'Arcane','img'=>'itachi2.jpg'],
        ['titre'=>'Naruto','img'=>'itachi4.jpg'],
        ['titre'=>'Blade Runner 2049','img'=>'naruto2.jpg'],
        ['titre'=>'Stranger Things','img'=>'parasite.jpg'],
        ['titre'=>'Berserk','img'=>'uchiwa.jpg'],
    ];
@endphp


{{-- Écran d'entrée : affiché une seule fois par session (voir app.js) --}}
<div class="boot" id="boot" aria-hidden="true">
    <div class="boot-line"></div>
    <p>Initialisation de la galerie</p>
</div>

<section class="hero">
    <div class="floor" aria-hidden="true"></div>
    <div class="hero-text">
        <h1 class="glitch" data-text="Des affiches venues du futur">Des affiches venues du futur</h1>
        <p>Films, séries, mangas : parcourez les affiches, filtrez par type et ouvrez-les en grand.</p>
        <a class="btn" href="{{ url('/galerie') }}">Entrer dans la galerie</a>
    </div>

    <div class="stage" id="stage" aria-label="Carrousel d'affiches en rotation">
        <div class="tilt" id="tilt">
            <div class="ring" style="--n: {{ count($ring) }}">
                @foreach ($ring as $i => $r)
                    <div class="slide" style="--i: {{ $i }}">
                        <img src="{{ asset('images/'.$r['img']) }}" alt="Affiche de {{ $r['titre'] }}" onerror="this.remove()">
                        <span class="fallback">{{ $r['titre'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
@endsection