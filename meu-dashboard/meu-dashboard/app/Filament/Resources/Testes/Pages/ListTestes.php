<?php

namespace App\Filament\Resources\Testes\Pages;

use App\Filament\Resources\Testes\TesteResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListTestes extends ListRecords
{
    protected static string $resource = TesteResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
