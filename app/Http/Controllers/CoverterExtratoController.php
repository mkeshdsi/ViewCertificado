<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Imports\CoverterExtratoImport;
use Illuminate\Support\Facades\Redirect;
use Maatwebsite\Excel\Facades\Excel;

use PDF;

class CoverterExtratoController extends Controller
{
    public function lercsv(Request $request){
        $deposits = 0;
        $wildrow = 0;
        
        //Sessao de validacao
        //$extension = request()->file('ficheiro')->extension();
        $extension = $request->file('ficheiro')->getClientOriginalExtension();
        $originalname = $request->file('ficheiro')->getClientOriginalName();
        $nameoriginal = explode(".",$originalname);
        //Deve ser feita ao nivel da view
        if(strtotime($request->datainicial)>strtotime($request->datafinal)){
            return Redirect::back()->with('msg', 'A Data final tem que ser maior ou igual a inicial! ');
        }

        if($extension != "csv"){
            return Redirect::back()->with('msg', 'Por favor caregue um ficheiros CSV! ');
        }
        $array = Excel::toArray(new CoverterExtratoImport, request()->file('ficheiro'), null, \Maatwebsite\Excel\Excel::CSV);
        for ($i=0; $i<count($array[0]); $i++){
            if ($array[0][$i]['amount'] > 0){
                $deposits +=$array[0][$i]['amount'];
                
                $data [$i] = array(
                    'Id' => $array[0][$i]['id'],
                    'External_id' => $array[0][$i]['external_id'],
                    'Date' => $array[0][$i]['date'],
                    'Status' => $array[0][$i]['status'],
                    'Type' => $array[0][$i]['type'],
                    'Provider_category' => $array[0][$i]['provider_category'],
                    'From_account' => $array[0][$i]['from_account'],
                    'From_name' => $array[0][$i]['from_name'],
                    'From_handler_name' => $array[0][$i]['from_handler_name'],
                    'To_account' => $array[0][$i]['to_account'],
                    'To_name' => $array[0][$i]['to_name'],
                    'To_handler_name' => $array[0][$i]['to_handler_name'],
                    'Initiated_by' => $array[0][$i]['initiated_by'],
                    'On_behalf_of' => $array[0][$i]['on_behalf_of'],
                    'From_Fee' => $array[0][$i]['from_fee'],
                    'Currency' => $array[0][$i]['currency'],
                    'Discount' => $array[0][$i]['discount'],
                    'Credito' => $array[0][$i]['amount'],
                    'Debito' => "0",
                    'Balance' => $array[0][$i]['balance'],
                );
            }else{
                $wildrow +=$array[0][$i]['amount']*(-1);
                $data [$i] = array(
                    'Id' => $array[0][$i]['id'],
                    'External_id' => $array[0][$i]['external_id'],
                    'Date' => $array[0][$i]['date'],
                    'Status' => $array[0][$i]['status'],
                    'Type' => $array[0][$i]['type'],
                    'Provider_category' => $array[0][$i]['provider_category'],
                    'From_account' => $array[0][$i]['from_account'],
                    'From_name' => $array[0][$i]['from_name'],
                    'From_handler_name' => $array[0][$i]['from_handler_name'],
                    'To_account' => $array[0][$i]['to_account'],
                    'To_name' => $array[0][$i]['to_name'],
                    'To_handler_name' => $array[0][$i]['to_handler_name'],
                    'Initiated_by' => $array[0][$i]['initiated_by'],
                    'On_behalf_of' => $array[0][$i]['on_behalf_of'],
                    'From_Fee' => $array[0][$i]['from_fee'],
                    'Currency' => $array[0][$i]['currency'],
                    'Discount' => $array[0][$i]['discount'],
                    'Debito' => $array[0][$i]['amount'],
                    'Credito' => "0",
                    'Balance' => $array[0][$i]['balance'],
                );
            }
        }
        //dd($data[1]);
        for ($j=0; $j<count($data); $j++){
            $arr = json_encode($data[$j]);

            $extrato_json[$j] = json_decode($arr);
        }

        $pdf = PDF::loadView('PDF.downloadPDFextrato', compact('extrato_json','request','deposits','wildrow'));

        #return Redirect::to('extratoPDF',compact('extrato_json'));
        return $pdf->download($nameoriginal[0].'.pdf');

        #return view('extratoPDF', compact('extrato_json','request'));
    }
}
