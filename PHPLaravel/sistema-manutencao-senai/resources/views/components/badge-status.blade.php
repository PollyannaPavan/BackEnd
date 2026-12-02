@props(['status'])

@php
    $situacao = strtoupper((string)$status);

    $classe = match($situacao) {
        'OPERANDO', 'CONCLUIDA' => 'badge-operando',
        'EM_ANDAMENTO', 'ALERTA' => 'badge-andamento',
        'MANUTENCAO', 'PARADO', 'CRITICA' => 'badge-critica',
        default => 'badge-padrao',
    };

    $label = match($situacao) {
        'EM_ANDAMENTO', 'ALERTA' => 'EM ANDAMENTO',
        default => $status,
    };
@endphp

<span class="badge-status {{ $classe }}">
    {{ $label }}
</span>
