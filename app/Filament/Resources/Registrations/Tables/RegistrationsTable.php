<?php

namespace App\Filament\Resources\Registrations\Tables;

use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Columns\SelectColumn;
use Filament\Tables\Columns\ToggleColumn;

class RegistrationsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('photo_path')
                    ->label('Photo')
                    ->circular()
                    ->disk('public'),
                TextColumn::make('reg_no')
                    ->label('Registration #')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('name')
                    ->label('Name')
                    ->searchable(),
                TextColumn::make('batch')
                    ->label('Batch')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('mobile')
                    ->label('Mobile')
                    ->searchable(),
                SelectColumn::make('payment_status')
                    ->label('Status')
                    ->options([
                        'pending' => 'Pending',
                        'paid' => 'Paid',
                        'verified' => 'Verified',
                        'rejected' => 'Rejected',
                    ])
                    ->sortable(),
                TextColumn::make('payment_trx_id')
                    ->label('TrxID')
                    ->searchable(),
                ToggleColumn::make('is_active')
                    ->label('Active'),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('payment_status')
                    ->options([
                        'pending' => 'Pending',
                        'paid' => 'Paid',
                        'verified' => 'Verified',
                        'rejected' => 'Rejected',
                    ]),
                SelectFilter::make('batch')
                    ->options(fn () => \App\Models\Registration::whereNotNull('batch')->distinct()->pluck('batch', 'batch')->toArray()),
            ])
            ->actions([
                Action::make('view_card')
                    ->label('ID Card')
                    ->icon('heroicon-o-identification')
                    ->url(fn ($record) => route('register.card', $record->reg_no))
                    ->openUrlInNewTab()
                    ->color('info'),
                ViewAction::make(),
                EditAction::make(),
            ])
            ->headerActions([
                Action::make('export_all_csv')
                    ->label('Download All CSV')
                    ->icon('heroicon-o-document-arrow-down')
                    ->color('success')
                    ->action(function () {
                        $records = \App\Models\Registration::all();
                        
                        $filename = "all-registrations-" . now()->format('Y-m-d-H-i-s') . ".csv";
                        $headers = array(
                            "Content-type"        => "text/csv",
                            "Content-Disposition" => "attachment; filename=$filename",
                            "Pragma"              => "no-cache",
                            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
                            "Expires"             => "0"
                        );

                        $callback = function() use($records) {
                            $file = fopen('php://output', 'w');
                            fputcsv($file, [
                                'ID', 'Reg No', 'Name', 'Name (BN)', 'Type', 'Gender', 'Qualification', 'Batch', 
                                'Mobile', 'Email', 'NID', 'Blood Group', 'Address', 'T-Shirt Size', 
                                'Accompany Count', 'Fee', 'Payment Method', 'Sender Number', 'Trx ID', 
                                'Status', 'Paid Amount', 'Payment Date', 'Verified At', 'Created At'
                            ]);

                            foreach ($records as $record) {
                                fputcsv($file, [
                                    $record->id,
                                    $record->reg_no,
                                    $record->name,
                                    $record->name_bn,
                                    $record->registration_type,
                                    $record->gender,
                                    $record->latest_qualification,
                                    $record->batch,
                                    $record->mobile,
                                    $record->email,
                                    $record->nid,
                                    $record->blood_group,
                                    $record->address,
                                    $record->tshirt_size,
                                    $record->accompany_count,
                                    $record->registration_fee,
                                    $record->payment_method,
                                    $record->sender_number,
                                    $record->payment_trx_id,
                                    $record->payment_status,
                                    $record->payment_amount,
                                    $record->payment_date,
                                    $record->verified_at,
                                    $record->created_at,
                                ]);
                            }

                            fclose($file);
                        };

                        return response()->stream($callback, 200, $headers);
                    }),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    BulkAction::make('export_csv')
                        ->label('Export CSV')
                        ->icon('heroicon-m-document-arrow-down')
                        ->action(function ($records) {
                            $filename = "registrations-" . now()->format('Y-m-d-H-i-s') . ".csv";
                            $headers = array(
                                "Content-type"        => "text/csv",
                                "Content-Disposition" => "attachment; filename=$filename",
                                "Pragma"              => "no-cache",
                                "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
                                "Expires"             => "0"
                            );

                            $callback = function() use($records) {
                                $file = fopen('php://output', 'w');
                                fputcsv($file, [
                                    'ID', 'Reg No', 'Name', 'Name (BN)', 'Type', 'Gender', 'Qualification', 'Batch', 
                                    'Mobile', 'Email', 'NID', 'Blood Group', 'Address', 'T-Shirt Size', 
                                    'Accompany Count', 'Fee', 'Payment Method', 'Sender Number', 'Trx ID', 
                                    'Status', 'Paid Amount', 'Payment Date', 'Verified At', 'Created At'
                                ]);

                                foreach ($records as $record) {
                                    fputcsv($file, [
                                        $record->id,
                                        $record->reg_no,
                                        $record->name,
                                        $record->name_bn,
                                        $record->registration_type,
                                        $record->gender,
                                        $record->latest_qualification,
                                        $record->batch,
                                        $record->mobile,
                                        $record->email,
                                        $record->nid,
                                        $record->blood_group,
                                        $record->address,
                                        $record->tshirt_size,
                                        $record->accompany_count,
                                        $record->registration_fee,
                                        $record->payment_method,
                                        $record->sender_number,
                                        $record->payment_trx_id,
                                        $record->payment_status,
                                        $record->payment_amount,
                                        $record->payment_date,
                                        $record->verified_at,
                                        $record->created_at,
                                    ]);
                                }

                                fclose($file);
                            };

                            return response()->stream($callback, 200, $headers);
                        }),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
