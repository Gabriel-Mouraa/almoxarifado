<?php

namespace App\Filament\Resources\Movimentos\Pages;

use App\Models\Produto;
use App\Filament\Resources\Movimentos\MovimentoResource;
use Filament\Resources\Pages\CreateRecord;

class CreateMovimento extends CreateRecord
{
    protected static string $resource = MovimentoResource::class;

    protected function beforeCreate(): void
    {
        $data = $this->data;

        $produto = Produto::find($data['produto_id']);
        $quantidade = $data['quantidade'];
        $tipo = $data['tipo'];

        if ($tipo === 's' && $quantidade > $produto->estoque) {

            Notification::make()
                ->danger()
                ->title('Estoque insuficiente!')
                ->body("O estoque de '{$produto->nome}' é de apenas {$produto->estoque}, mas você tentou retirar {$quantidade}.")
                ->send();

            $this->halt();
        }
    }
}