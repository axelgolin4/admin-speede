<?php

namespace App\Filament\Resources\Vendors\Tables;

use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class VendorsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('COMPANY')
                    ->label('Proveedor')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->wrap()
                    ->description(fn ($record) => $record->CONTACT ?: null),

                TextColumn::make('Alias')
                    ->label('Alias')
                    ->badge()
                    ->color('gray'),

                TextColumn::make('EMAIL')
                    ->label('Email')
                    ->searchable()
                    ->copyable()
                    ->copyMessage('Email copiado')
                    ->icon('heroicon-o-envelope')
                    ->placeholder('—'),

                TextColumn::make('PHONE1')
                    ->label('Teléfono')
                    ->copyable()
                    ->copyMessage('Teléfono copiado')
                    ->icon('heroicon-o-phone')
                    ->placeholder('—'),

                TextColumn::make('NIT')
                    ->label('NIT')
                    ->searchable()
                    ->toggleable(),

                TextColumn::make('COUNTRYID')
                    ->label('País')
                    ->toggleable()
                    ->placeholder('—'),

                TextColumn::make('VENDOR_STATUS')
                    ->label('Estado')
                    ->badge()
                    ->formatStateUsing(fn ($state) => $state == 1 ? 'Activo' : 'Inactivo')
                    ->color(fn ($state) => $state == 1 ? 'success' : 'danger'),

                TextColumn::make('VENDORID')
                    ->label('ID')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('Last_Modified_Date')
                    ->label('Actualizado')
                    ->since()
                    ->tooltip(fn ($record) => $record->Last_Modified_Date)
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('VENDORID', 'desc')
            ->striped()
            ->filters([
                SelectFilter::make('VENDOR_STATUS')
                    ->label('Estado')
                    ->options([
                        1 => 'Activo',
                        0 => 'Inactivo',
                    ]),
            ])
            ->recordActions([
                ViewAction::make(),
            ]);
    }
}