<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AgendamentoItem extends Model
{
    use HasFactory;

    protected $table = 'agendamento_itens';

    protected $fillable = [
        'agendamento_id',
        'produto_servico_id',
        'quantidade',
        'preco_unitario',
        'subtotal',
    ];

    public function agendamento(): BelongsTo
    {
        return $this->belongsTo(Agendamento::class);
    }

    public function produtoServico(): BelongsTo
    {
        return $this->belongsTo(ProdutoServico::class);
    }
}