@props(['nivel'])

@php
    $classe = match(strtoupper((string)$nivel)) {
        'CRITICA' => 'badge-critica',
        'ALTA'    => 'badge-alta',
        'MEDIA'   => 'badge-media',
        default   => 'badge-baixa',
    };

    $label = match(strtoupper((string)$nivel)) {
        'CRITICA' => 'CRÍTICA',
        'ALTA'    => 'ALTA',
        'MEDIA'   => 'MÉDIA',
        default   => 'BAIXA',
    };
@endphp

<span class="badge-prioridade {{ $classe }}">
    {{ $label }}
</span>
