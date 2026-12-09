{{-- Variable attendue : $a (tableau : titre, type, annee, img) --}}
<figure class="card" data-type="{{ $a['type'] }}" data-title="{{ $a['titre'] }}" data-year="{{ $a['annee'] }}"
        data-img="{{ asset($a['img']) }}" tabindex="0">
    <div class="poster">
        <img src="{{ asset($a['img']) }}" alt="Affiche de {{ $a['titre'] }}" loading="lazy" onerror="this.remove()">
        <span class="fallback">{{ $a['titre'] }}</span>
    </div>
    <figcaption><strong>{{ $a['titre'] }}</strong><span>{{ $a['annee'] }}</span></figcaption>
</figure>
