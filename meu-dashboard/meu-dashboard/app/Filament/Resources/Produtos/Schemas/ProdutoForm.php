<?php

namespace App\Filament\Resources\Produtos\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ProdutoForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nome')
                    ->required()
                    ->maxLength(255),

                TextInput::make('preco')
                    ->numeric()
                    ->required(),

                TextInput::make('estoque')
                    ->numeric()
                    ->required(),
            ]);
    }
}