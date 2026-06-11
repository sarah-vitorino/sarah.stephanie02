<?php

namespace App\Filament\Resources\Produtos\Tables;

use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;

class ProdutosTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->sortable(),

                TextColumn::make('nome')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('preco')
                    ->money('BRL')
                    ->sortable(),

                TextColumn::make('estoque')
                    ->sortable(),
            ]);
    }
}