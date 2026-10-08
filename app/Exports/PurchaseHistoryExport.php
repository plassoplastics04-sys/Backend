<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\Exportable;

class PurchaseHistoryExport implements FromCollection, WithHeadings, ShouldAutoSize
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
        return [
            'Serial No',
            'Name',
            'Email',
            'Company Name',
            'Mobile No.',
            'Pan No.',
            'Scrap Type',
            'Scrap Color',
            'Order Id',
            'Quantity',            
            'Quantity Unit',
            'Price',
            'Recieved Amount',
            'Remaining Amount',
            'Rating',
            'Payment Status',
            'Requested on'

        ];
    }
}
