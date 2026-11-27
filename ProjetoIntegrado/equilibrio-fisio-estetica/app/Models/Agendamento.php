<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Agendamento extends Model
{
    use HasFactory;

    protected $fillable = [
        'paciente_id',
        'data',
        'hora_inicio',
        'hora_fim',
        'status',
        'valor_total',
        'observacoes',
    ];

    public function paciente(): BelongsTo
    {
        return $this->belongsTo(Paciente::class);
    }

    public function itens(): HasMany
    {
        return $this->hasMany(AgendamentoItem::class);
    }
}