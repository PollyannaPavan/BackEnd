@props(['tipo' => 'info'])

@php
    $classe = match($tipo) {
        'danger'  => 'alert-danger',
        'warning' => 'alert-warning',
        'success' => 'alert-success',
        default   => 'alert-info',
    };
@endphp

<div class="alert {{ $classe }}">
    {{ $slot }}
</div>
