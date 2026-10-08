<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\Exportable;

class BuyerRequestExport implements FromCollection, WithHeadings, ShouldAutoSize
{
    /**
     * @return \Illuminate\Support\Collection
     */
    use Exportable;
    function __construct($arr)
    {
        $this->data = $arr;
    }
    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return collect($this->data);
    }
    public function headings(): array
    {
        //order header
        return [
            'Serial No',
            'Name',
            'Email',
            'Company Name',
            'Mobile No.',
            'Scrap Type',
            'Scrap Color',
            'Application',
            'Quantity',
            'Quantity Unit',            
            'Requested on'

        ];
    }
}
