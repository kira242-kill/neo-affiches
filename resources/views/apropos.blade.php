@extends('corps')
@section('title', 'Néo Affiches : à propos')
@section('page', 'apropos')

@section('content')
<section class="page-head"><h1>À propos</h1></section>
<section class="text-block">
    <p>Néo Affiches est un site statique qui présente des affiches de films, de séries et de mangas. Il sert de projet d'entraînement pour travailler avec Laravel, le moteur Blade et les assets (images, CSS, JavaScript).</p>
    <ul class="facts">
        <li><strong>Blade</strong> pour le layout, les partials et les boucles.</li>
        <li><strong>asset()</strong> pour charger les images, le CSS et le JS depuis le dossier public.</li>
        <li><strong>CSS et JS</strong> pour l'ambiance futuriste : carrousel 3D, filtres, agrandissement des affiches.</li>
    </ul>
</section>
@endsection