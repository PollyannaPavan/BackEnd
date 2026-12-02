@props([
    'titulo',
    'valor',
    'subtitulo' => '',
    'cor' => '#38bdf8'
])

<div class="card-kpi">

    <span class="card-kpi-titulo">
        {{ $titulo }}
    </span>

    <strong class="card-kpi-valor" @style(['color' => $cor])>
        {{ $valor }}
    </strong>

    @if(!empty($subtitulo))
        <small class="card-kpi-subtitulo">
            {{ $subtitulo }}
        </small>
    @endif

</div>
