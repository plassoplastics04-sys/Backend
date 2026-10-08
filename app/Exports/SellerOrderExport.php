<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;

class SellerOrderExport implements FromCollection, WithHeadings, ShouldAutoSize
{
    /**
     * @return \Illuminate\Support\Collection
     */

    use Exportable;
    function __construct($arr)
    {
        $this->data = $arr;
    }
    public function collection()
    {
        return collect($this->data);
    }
    public function headings(): array
    {
        return [
            'Serial No.',
            'Requested On',
            'Completed On',
            'Scrap Type',
            'Scrap Color',
            'Price',
            'Quantity',
            'Quantity Unit',
            // 'Status'
        ];
    }
}
