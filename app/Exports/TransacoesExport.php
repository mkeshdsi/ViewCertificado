<?php

namespace App\Exports;

use App\Models\Transacao;
use Maatwebsite\Excel\Concerns\FromCollection;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;
use PhpOffice\PhpSpreadsheet\Reader\Exception as ReaderException;
use Maatwebsite\Excel\Concerns\FromView;

class TransacoesExport implements FromView
{
    public $dataInicial;
    public $dataFinal;
    public $accountholderidentity;

    public function __construct($accountholderidentity,$dataInicial, $dataFinal)
    {
        $this->accountholderidentity = $accountholderidentity;
        $this->dataInicial = $dataInicial;
        $this->dataFinal = $dataFinal;
    }

    function getTransactions($identity, $datainicial, $datafinal)
    {
        set_time_limit(600);
        if ($identity) {
            try {
                $cliente = Http::get('http://127.0.0.1:5011/CustomerInfo01-singleCliente', [
                    'identity' => $identity,
                    'datainicial' => $datainicial,
                    'datafinal' => $datafinal
                ]);
                $cliente = json_decode($cliente);
            } catch (\Exception $exception) {
                return view('errors.exception');
            }
        }

        return $cliente;
    }

    public function view(): View
    {
        set_time_limit(300);
        $dataDeHoje = date('Y-m-d');
        $tempoAtual = date('H:i:s');
        $dataini = $this->dataInicial;
        $datafin = $this->dataFinal;
        $accouth = $this->accountholderidentity;
        $nomeOperador = Auth::user()->name;
        try {
                $clienteAccountHolder = Http::get('http://127.0.0.1:5011/Acountholder', [
                    'identity' => $this->accountholderidentity
                ]);
                $accountholderidCliente = json_decode($clienteAccountHolder);
            }catch (ReaderException $e) {
                return view('errors.exception');
            }catch (\Exception $e) {
                // Catch any other general exceptions
                return view('errors.exception');
            }
        if($accountholderidCliente){
                //Cabecalho do Extracto
                    $CabecalhoExtracto = array(
                    "identity" => $accouth,
                    "nomeCliente"=> $accountholderidCliente[0][0],
                    "Provincia"=> $accountholderidCliente[0][1],
                    "nomeOperador"=> $nomeOperador,
                    "datainicial" => $dataini,
                    "datafinal" =>  $datafin,
                    "dataactual" => $dataDeHoje.' '.$tempoAtual
                );
            }
        //Condição de separaçao para consulta no rds ou no EWP
            $tresMesesAtras = date('Y-m-d', strtotime('-3 months'));

            // Caso 1: tudo dentro de 3 meses → RDS
            if ($dataini >= $tresMesesAtras && $datafin <= $dataDeHoje) {
                $cliente = $this->getTransactions($accouth, $dataini, $datafin);
            }elseif ($datafin < $tresMesesAtras) {
                $cliente = $this->getTransactions($accouth, $dataini, $datafin);
            }else{
                $intervaloEWP_inicial = $dataini;
                $intervaloEWP_final   = date('Y-m-d', strtotime($tresMesesAtras));
                $resultado_ewp = $this->getTransactions($accouth, $intervaloEWP_inicial, $intervaloEWP_final);

                // Intervalo RDS (da data limite até hoje)
                $intervaloRDS_inicial = date('Y-m-d', strtotime($tresMesesAtras . ' +1 day'));
                $intervaloRDS_final   = $datafin;
                $resultado_rds = $this->getTransactions($accouth, $intervaloRDS_inicial, $intervaloRDS_final);

                $cliente = array_merge($resultado_ewp, $resultado_rds);
            }
        
        return view('exports.transacoes', [
            'cabelhadoexcel' => $CabecalhoExtracto, 'cliente' => $cliente
        ]);
    }
   
}
