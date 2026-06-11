<?php

namespace App\Filament\Resources\Testes;

use App\Filament\Resources\Testes\Pages\CreateTeste;
use App\Filament\Resources\Testes\Pages\EditTeste;
use App\Filament\Resources\Testes\Pages\ListTestes;
use App\Filament\Resources\Testes\Schemas\TesteForm;
use App\Filament\Resources\Testes\Tables\TestesTable;
use App\Models\Teste;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class TesteResource extends Resource
{
    protected static ?string $model = Teste::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return TesteForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TestesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListTestes::route('/'),
            'create' => CreateTeste::route('/create'),
            'edit' => EditTeste::route('/{record}/edit'),
        ];
    }
}
