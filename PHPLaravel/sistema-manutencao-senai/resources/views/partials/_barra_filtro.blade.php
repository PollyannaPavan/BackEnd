
<div class="barra-filtro">

    <span class="barra-filtro-titulo">
        Filtrar por Status:
    </span>

    <a href="{{ route('ordens.index') }}"
       class="btn filtro-link {{ $filtroAtual === '' ? 'filtro-ativo' : 'filtro-inativo' }}">
        Todas
    </a>

    <a href="{{ route('ordens.index', ['status' => 'aberta']) }}"
       class="btn filtro-link {{ $filtroAtual === 'aberta' ? 'filtro-ativo' : 'filtro-inativo' }}">
        Abertas
    </a>

    <a href="{{ route('ordens.index', ['status' => 'em_andamento']) }}"
       class="btn filtro-link {{ $filtroAtual === 'em_andamento' ? 'filtro-ativo' : 'filtro-inativo' }}">
        Em Andamento
    </a>

    <a href="{{ route('ordens.index', ['status' => 'concluida']) }}"
       class="btn filtro-link {{ $filtroAtual === 'concluida' ? 'filtro-ativo' : 'filtro-inativo' }}">
        Concluídas
    </a>

</div>
