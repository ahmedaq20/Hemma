<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class FailedRowsExport implements FromArray, WithHeadings
{
    protected $failedRows;

    public function __construct(array $failedRows)
    {
        $this->failedRows = $failedRows;
    }

    public function array(): array
    {
        return $this->failedRows;
    }

    public function headings(): array
    {
        return [
            '#',
            'الأسم',
            'رقم الهوية',
            'اسم الزوجة',
            ' رقم هوية الزوجة',
            'رقم الجوال',
            'عدد الذكور',
            'عدد الاناث',
            'عدد افراد الاسرة',
            ' ',
            ' ',
            ' ',
            ' كبار السن',
             ' ',
             ' ',
             ' ',
             ' ',
        ];
    }
}
