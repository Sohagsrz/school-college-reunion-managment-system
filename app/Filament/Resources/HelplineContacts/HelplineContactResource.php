<?php

namespace App\Filament\Resources\HelplineContacts;

use App\Filament\Resources\HelplineContacts\Pages\CreateHelplineContact;
use App\Filament\Resources\HelplineContacts\Pages\EditHelplineContact;
use App\Filament\Resources\HelplineContacts\Pages\ListHelplineContacts;
use App\Filament\Resources\HelplineContacts\Schemas\HelplineContactForm;
use App\Filament\Resources\HelplineContacts\Tables\HelplineContactsTable;
use App\Models\HelplineContact;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class HelplineContactResource extends Resource
{
    protected static ?string $model = HelplineContact::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return HelplineContactForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return HelplineContactsTable::configure($table);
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
            'index' => ListHelplineContacts::route('/'),
            'create' => CreateHelplineContact::route('/create'),
            'edit' => EditHelplineContact::route('/{record}/edit'),
        ];
    }
}
