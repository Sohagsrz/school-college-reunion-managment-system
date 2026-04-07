<?php

namespace App\Filament\Resources\HelplineContacts\Pages;

use App\Filament\Resources\HelplineContacts\HelplineContactResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditHelplineContact extends EditRecord
{
    protected static string $resource = HelplineContactResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
