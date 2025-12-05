<?php

namespace App\Filament\Resources\Prescriptions\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Tables\Filters\Filter;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Table;

class PrescriptionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('Customer.full_name')->searchable(),
                TextColumn::make('Customer.phone')->label('Phone')->searchable(),
                TextColumn::make('Customer.telegram_id')->label('Telegram ID')->searchable(),
                TextColumn::make('prescription_date')->searchable(),
                TextColumn::make('doctor_name')->searchable(),
                TextColumn::make('lens_type')->searchable(),
                TextColumn::make('pd')->searchable(),
                TextColumn::make('notes')->searchable(),
                TextColumn::make('content'),
            ])
            ->filters([
              Filter::make('prescription_date')
    ->form([
        DatePicker::make('created_from')->label('From'),
        DatePicker::make('created_until')->label('To'),
    ])
    ->query(function ($query, array $data) {
        return $query
            ->when($data['created_from'], fn($q) => $q->whereDate('prescription_date', '>=', $data['created_from']))
            ->when($data['created_until'], fn($q) => $q->whereDate('prescription_date', '<=', $data['created_until']));
    }),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()
            ]);
    }
}
