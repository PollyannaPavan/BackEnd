<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProdutoServico extends Model
{
    use HasFactory;
    
    protected $table = 'produtos_servicos';

    protected $fillable = [
        'nome',
        'descricao',
        'tipo',
        'categoria',
        'preco',
        'status',
        'duracao',
        'quantidade_estoque',
    ];

    public function agendamentoItens(): HasMany
    {
        return $this->hasMany(AgendamentoItem::class);
    }
}