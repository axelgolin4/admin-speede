<?php

namespace App\Filament\Resources\Vendors\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class VendorInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Información general')
                ->icon(Heroicon::OutlinedBuildingOffice2)
                ->columns(2)
                ->schema([
                    TextEntry::make('COMPANY')->label('Empresa')->columnSpanFull()->weight('bold')->size('lg'),
                    TextEntry::make('Alias')->label('Alias')->badge(),
                    TextEntry::make('VENDOR_STATUS')->label('Estado')->badge()
                        ->formatStateUsing(fn ($state) => $state == 1 ? 'Activo' : 'Inactivo')
                        ->color(fn ($state) => $state == 1 ? 'success' : 'danger'),
                    TextEntry::make('NIT')->label('NIT')->copyable(),
                    TextEntry::make('VENDORID')->label('ID interno'),
                ]),

            Section::make('Contacto')
                ->icon(Heroicon::OutlinedPhone)
                ->columns(2)
                ->schema([
                    TextEntry::make('CONTACT')->label('Persona de contacto')->placeholder('No registrado'),
                    TextEntry::make('EMAIL')->label('Email')->copyable()->icon(Heroicon::OutlinedEnvelope)->placeholder('No registrado'),
                    TextEntry::make('PHONE1')->label('Teléfono principal')->copyable()->placeholder('No registrado'),
                    TextEntry::make('MOBIL')->label('Celular')->placeholder('No registrado'),
                    TextEntry::make('WEBSITE')->label('Sitio web')
                        ->url(fn ($state) => filled($state) && $state !== 'n/d' ? $state : null)
                        ->openUrlInNewTab()
                        ->placeholder('No registrado'),
                ]),

            Section::make('Ubicación')
                ->icon(Heroicon::OutlinedMapPin)
                ->columns(2)
                ->collapsed()
                ->schema([
                    TextEntry::make('ADDRESS1')->label('Dirección')->columnSpanFull()->placeholder('No registrada'),
                    TextEntry::make('COUNTRYID')->label('País')->placeholder('No registrado'),
                    TextEntry::make('CITYID')->label('Ciudad')->placeholder('No registrada'),
                ]),

            Section::make('Otros datos')
                ->icon(Heroicon::OutlinedClock)
                ->columns(2)
                ->collapsed()
                ->schema([
                    TextEntry::make('Last_Modified_Date')->label('Última modificación')->dateTime('d/m/Y H:i'),
                    TextEntry::make('DESCRIPTION')->label('Descripción')->placeholder('Sin descripción')->columnSpanFull(),
                ]),
        ]);
    }
}