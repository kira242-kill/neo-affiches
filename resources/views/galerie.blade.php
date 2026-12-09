@extends('corps')
@section('title', 'Néo Affiches : galerie')
@section('page', 'galerie')

@section('content')
@php
    // Remplace ce tableau par $affiches envoyé depuis ton contrôleur si tu le souhaites.
    $affiches = $affiches ?? [
        ['titre'=>'Gojo','type'=>'film','annee'=>2014,'img'=>'gojo1.jpg'],
        ['titre'=>'Gojo','type'=>'film','annee'=>2014,'img'=>'gojo2.jpg'],
        ['titre'=>'Gojo','type'=>'film','annee'=>2014,'img'=>'gojo3.jpg'],
        ['titre'=>'Gojo','type'=>'film','annee'=>2014,'img'=>'itachi1.jpg'],
        ['titre'=>'Blade Runner 2049','type'=>'film','annee'=>2017,'img'=>'itachi2.jpg'],
        ['titre'=>'1917','type'=>'film','annee'=>2019,'img'=>'itachi3.jpg'],
        ['titre'=>'Breaking Bad','type'=>'serie','annee'=>2008,'img'=>'itachi4.jpg'],
        ['titre'=>'Stranger Things','type'=>'serie','annee'=>2016,'img'=>'itachi5.jpg'],
        ['titre'=>'Arcane','type'=>'serie','annee'=>2021,'img'=>'kanaki.jpg'],
        ['titre'=>'Naruto','type'=>'manga','annee'=>1999,'img'=>'naruto1.jpg'],
        ['titre'=>'One Piece','type'=>'manga','annee'=>1997,'img'=>'naruto2.jpg'],
        ['titre'=>"L'Attaque des Titans",'type'=>'manga','annee'=>2009,'img'=>'naruto3.jpeg'],
        ['titre'=>'Berserk','type'=>'manga','annee'=>1989,'img'=>'parasite.jpg'],
        ['titre'=>'Uchiha','type'=>'manga','annee'=>1989,'img'=>'uchiwa1.png'],
    ];
@endphp

<section class="page-head">
    <h1>Galerie</h1>
    <p>{{ count($affiches) }} affiches. Cliquez sur l'une d'elles pour l'agrandir.</p>
</section>

<section class="gallery">
    <div class="filters" aria-label="Filtrer par type">
        <button class="chip on" data-filter="all">Tout</button>
        <button class="chip" data-filter="film">Films</button>
        <button class="chip" data-filter="serie">Séries</button>
        <button class="chip" data-filter="manga">Mangas</button>
    </div>

    <div class="grid" id="grid">
        @foreach ($affiches as $a)
            @include('card', ['a' => $a])
        @endforeach
    </div>
</section>

<dialog class="lightbox" id="lightbox">
    <button class="close" id="lbClose" aria-label="Fermer">✕</button>
    <img id="lbImg" src="" alt="">
    <p id="lbCaption"></p>
</dialog>
@endsection
