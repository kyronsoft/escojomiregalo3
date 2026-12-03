<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;

class SeleccionadosHojaExport implements FromCollection, WithHeadings, WithTitle
{
    public function __construct(
        private Collection $rows,
        private array $headings,
        private string $titulo = 'Seleccionados'
    ) {}

    public function collection()
    {
        return $this->rows;
    }

    public function headings(): array
    {
        return $this->headings;
    }

    public function title(): string
    {
        return $this->titulo;
    }
}
