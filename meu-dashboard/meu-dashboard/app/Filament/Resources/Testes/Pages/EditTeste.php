<?php

namespace App\Filament\Resources\Testes\Pages;

use App\Filament\Resources\Testes\TesteResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditTeste extends EditRecord
{
    protected static string $resource = TesteResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
