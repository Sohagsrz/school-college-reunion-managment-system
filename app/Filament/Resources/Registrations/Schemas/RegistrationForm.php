<?php

namespace App\Filament\Resources\Registrations\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class RegistrationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Basic Information')
                    ->columns(2)
                    ->schema([
                        TextInput::make('reg_no')
                            ->required()
                            ->disabled()
                            ->dehydrated(),
                        TextInput::make('name_bn')
                            ->label('Name (Bengali)')
                            ->required(),
                        Select::make('gender')
                            ->options([
                                'Male' => 'Male',
                                'Female' => 'Female',
                                'Other' => 'Other',
                            ])
                            ->required(),
                        TextInput::make('mobile')
                            ->required(),
                        TextInput::make('email')
                            ->email(),
                        Select::make('blood_group')
                            ->options([
                                'A+' => 'A+', 'A-' => 'A-', 'B+' => 'B+', 'B-' => 'B-',
                                'AB+' => 'AB+', 'AB-' => 'AB-', 'O+' => 'O+', 'O-' => 'O-',
                            ])
                            ->required(),
                        Select::make('tshirt_size')
                            ->options(['M' => 'M', 'L' => 'L', 'XL' => 'XL', 'XXL' => 'XXL', 'XXXL' => 'XXXL'])
                            ->required(),
                    ]),

                Section::make('Academic Information')
                    ->columns(2)
                    ->schema([
                        Select::make('latest_qualification')
                            ->options([
                                'School' => 'School',
                                'College' => 'College',
                            ])
                            ->required(),
                        TextInput::make('batch')
                            ->required(),
                    ]),

                Section::make('Address & Media')
                    ->columns(2)
                    ->schema([
                        Textarea::make('address')
                            ->required()
                            ->columnSpanFull(),
                        FileUpload::make('photo_path')
                            ->image()
                            ->disk('public') // Explicitly set disk to avoid path issues
                            ->label('Member Photo')
                            ->required(),
                        Toggle::make('is_active')
                            ->required()
                            ->default(true),
                    ]),

                Section::make('Payment Information')
                    ->columns(2)
                    ->schema([
                        TextInput::make('registration_fee')
                            ->numeric()
                            ->default(500.0)
                            ->required(),
                        Select::make('payment_method')
                            ->options([
                                'bkash' => 'Bkash',
                                'nagad' => 'Nagad',
                                'rocket' => 'Rocket',
                                'bank' => 'Bank',
                                'cash' => 'Cash'
                            ])
                            ->required(),
                        TextInput::make('payment_trx_id')
                            ->required(),
                        Select::make('payment_status')
                            ->options([
                                'pending' => 'Pending',
                                'paid' => 'Paid',
                                'verified' => 'Verified',
                                'rejected' => 'Rejected'
                            ])
                            ->required(),
                        TextInput::make('payment_amount')
                            ->numeric(),
                        DateTimePicker::make('payment_date'),
                        DateTimePicker::make('verified_at'),
                    ]),

                Section::make('Others')
                    ->schema([
                        Textarea::make('remarks')
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
