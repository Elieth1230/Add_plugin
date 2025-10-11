<?php

namespace App\Filament\Resources\Cars\Pages;

use App\Filament\Resources\Cars\CarResource;
use Filament\Actions\CreateAction;
use Filament\Actions\Action;
use Filament\Resources\Pages\ListRecords;
use App\Exports\CarsExport;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Response;

class ListCars extends ListRecords
{
    protected static string $resource = CarResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
            Action::make('export')
                ->label('Exportar XLSX')
                ->action(function () {
                    $export = new CarsExport();
                    $tmpPath = sys_get_temp_dir().'/cars_'.Str::random(6).'.xlsx';
                    $export->writeToFile($tmpPath);

                    // Return a download response
                    return Response::download($tmpPath, 'cars.xlsx')->deleteFileAfterSend(true);
                })
                ->icon('heroicon-s-arrow-down-tray'),
        ];
    }
}
