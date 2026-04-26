<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class PersonToProjectsExport implements FromArray, WithHeadings
{
    protected $persons;
    public function __construct(array $persons)
    {
        $this->persons = $persons;
    }

    public function array(): array
    {
        return $this->persons;
    }

    public function headings(): array
    {
        return ['#', 'رقم الهوية', 'الاسم رباعي'];
    }
}
