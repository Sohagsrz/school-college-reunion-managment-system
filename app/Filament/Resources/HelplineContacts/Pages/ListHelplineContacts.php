<?php

namespace App\Filament\Resources\HelplineContacts\Pages;

use App\Filament\Resources\HelplineContacts\HelplineContactResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListHelplineContacts extends ListRecords
{
    protected static string $resource = HelplineContactResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
