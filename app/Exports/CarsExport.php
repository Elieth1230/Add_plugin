<?php

namespace App\Exports;

use App\Models\Car;
use OpenSpout\Writer\XLSX\Writer;
use OpenSpout\Common\Entity\Row as SpoutRow;
use OpenSpout\Common\Entity\Style\Style as SpoutStyle;
use OpenSpout\Common\Entity\Style\Color as SpoutColor;
use OpenSpout\Common\Entity\Cell;

class CarsExport
{
    /**
     * Write XLSX to a local file path.
     *
     * @param string $filePath
     * @return void
     */
    public function writeToFile(string $filePath): void
    {
        $writer = new Writer();
        $writer->openToFile($filePath);

        // Simple header style
    $headerStyle = new SpoutStyle();
    $headerStyle->setFontBold();
    $headerStyle->setFontColor(SpoutColor::toARGB(SpoutColor::rgb(255, 255, 255)));
    $headerStyle->setBackgroundColor(SpoutColor::toARGB(SpoutColor::rgb(40, 116, 166)));

        // Add header row
        $writer->addRow(SpoutRow::fromValues(['ID','Brand','Model','Year','Price','Description','Color','Mileage','Fuel Type','Transmission','Available'], $headerStyle));

        Car::chunk(500, function ($cars) use ($writer) {
            foreach ($cars as $car) {
                $writer->addRow(SpoutRow::fromValues([
                    $car->id,
                    $car->brand,
                    $car->model,
                    $car->year,
                    $car->price,
                    $car->description,
                    $car->color,
                    $car->mileage,
                    $car->fuel_type,
                    $car->transmission,
                    $car->is_available ? 'Yes' : 'No',
                ]));
            }
        });

        $writer->close();
    }

    /**
     * Write XLSX to a local file path for specific IDs.
     *
     * @param array<int>|\Illuminate\Support\Collection $ids
     * @param string $filePath
     * @return void
     */
    public function writeFromIds(array|\Illuminate\Support\Collection $ids, string $filePath): void
    {
        $writer = new Writer();
        $writer->openToFile($filePath);

        // Header row
        $headerStyle = new SpoutStyle();
        $headerStyle->setFontBold();
        $headerStyle->setFontColor(SpoutColor::toARGB(SpoutColor::rgb(255, 255, 255)));
        $headerStyle->setBackgroundColor(SpoutColor::toARGB(SpoutColor::rgb(40, 116, 166)));
        $writer->addRow(SpoutRow::fromValues(['ID','Brand','Model','Year','Price','Description','Color','Mileage','Fuel Type','Transmission','Available'], $headerStyle));

        $query = Car::query()->whereIn('id', is_array($ids) ? $ids : $ids->all());

        $query->chunk(500, function ($cars) use ($writer) {
            foreach ($cars as $car) {
                $writer->addRow(SpoutRow::fromValues([
                    $car->id,
                    $car->brand,
                    $car->model,
                    $car->year,
                    $car->price,
                    $car->description,
                    $car->color,
                    $car->mileage,
                    $car->fuel_type,
                    $car->transmission,
                    $car->is_available ? 'Yes' : 'No',
                ]));
            }
        });

        $writer->close();
    }
}
