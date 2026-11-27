<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('senai:status', function () {
    $this->info('SENAI Asset Manager');
    $this->line('Ambiente: ' . app()->environment());
    $this->line('Ativos operacionais: 25');
});