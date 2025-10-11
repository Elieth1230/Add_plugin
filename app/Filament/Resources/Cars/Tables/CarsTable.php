<?php

namespace App\Filament\Resources\Cars\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\BulkAction;
use Filament\Tables\Actions\Action as TableAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CarsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('brand')
                    ->searchable(),
                TextColumn::make('model')
                    ->searchable(),
                TextColumn::make('year')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('price')
                    ->money()
                    ->sortable(),
                ImageColumn::make('image'),
                TextColumn::make('color')
                    ->searchable(),
                TextColumn::make('mileage')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('fuel_type')
                    ->searchable(),
                TextColumn::make('transmission')
                    ->searchable(),
                IconColumn::make('is_available')
                    ->boolean(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    // Export selected bulk action
                    BulkAction::make('export_selected')
                        ->label('Exportar seleccionados')
                        ->action(function (\Illuminate\Support\Collection $records) {
                            $ids = $records->pluck('id');
                            $export = new \App\Exports\CarsExport();
                            $tmpPath = sys_get_temp_dir().'/cars_selected_'.\Illuminate\Support\Str::random(6).'.xlsx';
                            $export->writeFromIds($ids, $tmpPath);

                            // Stream download response
                            return response()->download($tmpPath, 'cars_selected.xlsx')->deleteFileAfterSend(true);
                        })
                        ->icon('heroicon-s-arrow-down-tray'),
                ]),
            ]);
    }
}
