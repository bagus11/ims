<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;

class StockMoveReport implements FromCollection, WithHeadings, ShouldAutoSize
{
    protected $rows;

    public function __construct($rows)
    {
        $this->rows = $rows;
    }

    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return $this->rows->map(function ($item) {
            $transaction = optional($item->transactionRelation);
            return [
                (string) $item->created_at,
                $item->request_code,
                optional($item->itemRelation)->name ?? '-',
                optional($item->locationRelation)->name ?? '-',
                optional($item->desLocationRelation)->name ?? '-',
                $item->quantity,
                $item->quantity_request,
                $item->quantity_result,
                optional($item->itemRelation)->uom ?? '-',
                optional($transaction->userRelation)->name ?? '-',
                trim(strip_tags((string) $transaction->remark)),
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Date',
            'Request Code',
            'Item Name',
            'Location',
            'Destination Location',
            'Quantity Before',
            'Quantity Request',
            'Quantity Current',
            'UOM',
            'PIC',
            'Remark',
        ];
    }
}
