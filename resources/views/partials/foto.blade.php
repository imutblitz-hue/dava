@if ($foto)
    <a href="{{ asset('storage/' . $foto) }}" target="_blank">
        <img class="thumb" src="{{ asset('storage/' . $foto) }}" alt="Foto aspirasi">
    </a>
@else
    <span style="color:var(--muted)">-</span>
@endif