<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class SeleccionadosPorClienteExport implements WithMultipleSheets
{
    /**
     * @param  array<int, SeleccionadosHojaExport>  $hojas  Una hoja por campaña del cliente.
     */
    public function __construct(private array $hojas) {}

    public function sheets(): array
    {
        return $this->hojas;
    }
}
