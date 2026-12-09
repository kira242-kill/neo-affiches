@extends('corps')
@section('title', 'Néo Affiches : contact')
@section('page', 'contact')

@section('content')
<section class="page-head"><h1>Contact</h1><p>Une question ou une suggestion d'affiche ? Écrivez-nous.</p></section>

<section class="text-block">
    @if (session('success'))
        <p class="notice">{{ session('success') }}</p>
    @endif

    <form class="form" id="contactForm" action="{{ url('/contact') }}" method="POST" novalidate>
        @csrf
        <label>Nom
            <input type="text" name="nom" required minlength="2" value="{{ old('nom') }}">
            <small class="err"></small>
        </label>
        <label>Adresse e-mail
            <input type="email" name="email" required value="{{ old('email') }}">
            <small class="err"></small>
        </label>
        <label>Message
            <textarea name="message" rows="5" required minlength="10">{{ old('message') }}</textarea>
            <small class="err"></small>
        </label>
        <button class="btn" type="submit">Envoyer le message</button>
    </form>
</section>
@endsection