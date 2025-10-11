<?php

namespace App\Filament\Resources\Cars\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

class CarForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                TextInput::make('brand')
                    ->label('Marca')
                    ->required()
                    ->maxLength(255),
                TextInput::make('model')
                    ->label('Modelo')
                    ->required()
                    ->maxLength(255),
                TextInput::make('year')
                    ->label('Año')
                    ->required()
                    ->numeric()
                    ->minValue(1900)
                    ->maxValue(date('Y') + 1),
                TextInput::make('price')
                    ->label('Precio')
                    ->required()
                    ->numeric()
                    ->prefix('$')
                    ->minValue(0),
                Select::make('fuel_type')
                    ->label('Tipo de Combustible')
                    ->options([
                        'gasoline' => 'Gasolina',
                        'diesel' => 'Diésel',
                        'electric' => 'Eléctrico',
                        'hybrid' => 'Híbrido',
                    ])
                    ->required()
                    ->default('gasoline'),
                Select::make('transmission')
                    ->label('Transmisión')
                    ->options([
                        'manual' => 'Manual',
                        'automatic' => 'Automática',
                        'cvt' => 'CVT',
                    ])
                    ->required()
                    ->default('manual'),
                TextInput::make('color')
                    ->label('Color')
                    ->maxLength(255),
                TextInput::make('mileage')
                    ->label('Kilometraje')
                    ->numeric()
                    ->suffix(' km')
                    ->minValue(0),
                Textarea::make('description')
                    ->label('Descripción')
                    ->rows(3)
                    ->columnSpanFull(),
                FileUpload::make('image')
                    ->label('Imagen del Vehículo')
                    ->image()
                    ->directory('cars')
                    ->columnSpanFull(),
                Toggle::make('is_available')
                    ->label('Disponible para Venta')
                    ->default(true)
                    ->columnSpanFull(),
            ]);
    }
}
