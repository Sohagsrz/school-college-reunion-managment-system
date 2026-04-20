<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Schema;
use Filament\Pages\Page;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use BackedEnum;
use Filament\Support\Icons\Heroicon;

class ManageSettings extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected string $view = 'filament.pages.manage-settings';

    protected static ?string $navigationLabel = 'Site Settings';
    
    protected static ?string $title = 'Site Settings';

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill([
            'registration_open' => Setting::get('registration_open', 'no'),
            'event_date'        => Setting::get('event_date', '2026-04-05 10:00:00'),
            'event_date_text'   => Setting::get('event_date_text', 'ঈদুল ফিতরের তৃতীয় দিন (২০২৬)'),
            'bkash_number'      => Setting::get('bkash_number', '+88 01712 203055'),
            'nagad_number'       => Setting::get('nagad_number', '+88 01712 203055'),
            'rocket_number'      => Setting::get('rocket_number', '+88 01712 203055'),
            'bank_account_name'  => Setting::get('bank_account_name', 'DAKSHIN SRIPUR KUSHLIA HIGHER SECONDARY SCHOOL'),
            'bank_account_no'    => Setting::get('bank_account_no', '20507770232860116'),
            'bank_account_type'  => Setting::get('bank_account_type', 'Islami Bank Bangladesh PLC'),
            'bank_branch'        => Setting::get('bank_branch', '186-Kaligonj Br Satkhira (JIRONGACHA BAZAR)'),
            'show_notice'        => Setting::get('show_notice', 'no'),
            'notice_title'       => Setting::get('notice_title', 'বিশেষ ঘোষণা'),
            'notice_content'     => Setting::get('notice_content', 'পুনর্মিলনী ২০২৬ এর রেজিস্ট্রেশন চলছে!'),
            'notice_cta_text'    => Setting::get('notice_cta_text', 'রেজিস্ট্রেশন করুন'),
            'notice_cta_link'    => Setting::get('notice_cta_link', '/register'),
            'school_image'       => Setting::get('school_image'),
            'hero_image'         => Setting::get('hero_image'),
            'fee_alumni'         => Setting::get('fee_alumni', '600'),
            'fee_others'         => Setting::get('fee_others', '500'),
        ]);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Registration & Event')
                    ->columns(2)
                    ->schema([
                        Select::make('registration_open')
                            ->label('Registration Status')
                            ->options([
                                'yes' => 'Open',
                                'no'  => 'Closed',
                            ])
                            ->required(),
                        DateTimePicker::make('event_date')
                            ->label('Reunion Event Date (for Countdown)')
                            ->required(),
                        TextInput::make('event_date_text')
                            ->label('Reunion Date Display Text (e.g. ঈদুল ফিতরের তৃতীয় দিন)')
                            ->required(),
                        TextInput::make('fee_alumni')
                            ->label('Registration Fee (Alumni)')
                            ->numeric()
                            ->prefix('৳')
                            ->required(),
                        TextInput::make('fee_others')
                            ->label('Registration Fee (Others/Family)')
                            ->numeric()
                            ->prefix('৳')
                            ->required(),
                    ]),

                Section::make('Home Page Media')
                    ->schema([
                        FileUpload::make('school_image')
                            ->label('Our School Section Image')
                            ->image()
                            ->disk('public')
                            ->directory('settings')
                            ->visibility('public'),
                        FileUpload::make('hero_image')
                            ->label('Hero Section Background Image')
                            ->image()
                            ->disk('public')
                            ->directory('settings')
                            ->visibility('public'),
                    ]),

                Section::make('Mobile Banking Numbers')
                    ->columns(3)
                    ->schema([
                        TextInput::make('bkash_number')
                            ->label('bKash Number'),
                        TextInput::make('nagad_number')
                            ->label('Nagad Number'),
                        TextInput::make('rocket_number')
                            ->label('Rocket Number'),
                    ]),

                Section::make('Bank Account Details')
                    ->columns(2)
                    ->schema([
                        TextInput::make('bank_account_type')
                            ->label('Bank Name / Type')
                            ->placeholder('e.g. Islami Bank Bangladesh PLC'),
                        TextInput::make('bank_account_name')
                            ->label('Account Name'),
                        TextInput::make('bank_account_no')
                            ->label('Account Number'),
                        TextInput::make('bank_branch')
                            ->label('Branch / Area Information'),
                    ]),

                Section::make('Notice Section (Home Page)')
                    ->columns(2)
                    ->schema([
                        Select::make('show_notice')
                            ->label('Show Notice?')
                            ->options([
                                'yes' => 'Show',
                                'no'  => 'Hide',
                            ])
                            ->required(),
                        TextInput::make('notice_title')
                            ->label('Notice Title'),
                        \Filament\Forms\Components\Textarea::make('notice_content')
                            ->label('Notice Content')
                            ->columnSpanFull(),
                        TextInput::make('notice_cta_text')
                            ->label('CTA Button Text'),
                        TextInput::make('notice_cta_link')
                            ->label('CTA Button Link (URL)'),
                    ]),
            ])
            ->statePath('data');
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label('Save Settings')
                ->submit('save'),
        ];
    }

    public function save(): void
    {
        try {
            $data = $this->form->getState();

            foreach ($data as $key => $value) {
                Setting::set($key, $value);
            }

            Notification::make()
                ->title('Settings saved successfully!')
                ->success()
                ->send();
        } catch (\Exception $e) {
            Notification::make()
                ->title('Error saving settings')
                ->danger()
                ->send();
        }
    }
}
