<?php

namespace App\Imports;

use App\Models\ConverterExtrato;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class CoverterExtratoImport implements ToModel, WithHeadingRow
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        return new ConverterExtrato([
            'id'                   => $row['id'],
            'External_id'          => $row['external_id'],
            'Date'                 => $row['date'],
            'Status'               => $row[3],
            'Type'                 => $row[4],
            'Provider_category'    => $row[5],
            'From_account'         => $row[6],
            'From_name'            => $row[7],
            'From_handler_name'    => $row[8],
            'To_account'           => $row[9],
            'To_name'              => $row[10],
            'To_handler_name'      => $row[11],
            'Initiated_by'         => $row[12],
            'Initiated_by1'        => $row[13],
            'On_behalf_of'         => $row[14],
            'On_behalf_of1'        => $row[15],
            'Approved_by'          => $row[16],
            'From_Fee'             => $row[17],
            'Currency'             => $row[18],
            'From_External_fee'    => $row[19],
            'Currency1'            => $row[20],
            'To_Fee'               => $row[21],
            'Currency2'            => $row[22],
            'To_External_fee'      => $row[23],
            'Currency3'            => $row[24],
            'From_Refunded_fee'    => $row[25],
            'Currency4'            => $row[26],
            'To_Refunded_fee'      => $row[27],
            'Currency5'            => $row[28],
            'From_Taxes'           => $row[29],
            'Currency6'            => $row[30],
            'To_Taxes'             => $row[31],
            'Currency7'            => $row[32],
            'From_Refunded_taxes'  => $row[33],
            'Currency8'            => $row[34],
            'To_Refunded_taxes'    => $row[35],
            'Currency9'            => $row[36],
            'Discount'             => $row[37],
            'Currency01'           => $row[38],
            'From_Promotion'       => $row[39],
            'Currency02'           => $row[40],
            'To_Promotion'         => $row[41],
            'Currency03'           => $row[42],
            'Coupon'               => $row[43],
            'Currency04'           => $row[44],
            'Amount'               => $row[45],
            'Currency05'           => $row[46],
            'Balance'              => $row[47],
            'Currency06'           => $row[48],
            'External_amount'      => $row[49],
            'Currency07'           => $row['currency'],
            'External_FX_rate'     => $row[51],
            'External_service_provider'    => $row[52],
        ]);
    }
}
