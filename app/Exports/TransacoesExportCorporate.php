<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;
use PhpOffice\PhpSpreadsheet\Reader\Exception as ReaderException;
use Maatwebsite\Excel\Concerns\FromView;

class TransacoesExportCorporate implements FromView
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

    
    function getTransactionsCorporate($identity, $datainicial, $datafinal){
    set_time_limit(600);
    try {
        $responseCliente = Http::get('http://127.0.0.1:5011/CustomerInfo01', [
            'identity' => $identity,
            'datainicial' => $datainicial,
            'datafinal' => $datafinal
        ]);
        $cliente = json_decode($responseCliente, true); 
    } catch (\Exception $exception) {
        return view('errors.exception');
    }

    if (empty($cliente)) {
        return $transacoesCombatchid =  'ocoreu uma falha na bd';
    }

    try {
        $responseBatch = Http::get('http://127.0.0.1:5011/batchidTransactions', [
            'identity' => $identity,
            'datainicial' => $datainicial,
            'datafinal' => $datafinal
        ]);
        $batchidtransactions = json_decode($responseBatch, true);
    } catch (\Exception $exception) {
        return view('errors.exception');
    }

    $transacoesCombatchid = [];
    $batchidtransactions = $batchidtransactions ?? [];

    foreach ($cliente as $transacoes) {
        $encontrouBatch = false;

        foreach ($batchidtransactions as $transbactid) {
            if (isset($transacoes[10], $transbactid[3]) && $transacoes[10] == $transbactid[3]) {
                $transacoesCombatchid[] = [
                    "TransactionID" => $transacoes[0] ?? 'N/A',
                    "TransactionDate" => $transacoes[1] ?? 'N/A',
                    "BatchNumber" => $transbactid[5] ?? 'N/A',
                    "TypeofTransaction" => $transacoes[3] ?? 'N/A',
                    "TransactionStatus" => $transacoes[4] ?? 'N/A',
                    "Currency" => $transacoes[5] ?? 'N/A',
                    "Recipient" => $transacoes[6] ?? 'N/A',
                    "Amount" => $transacoes[7] ?? 'N/A',
                    "FROM_FEE" => $transacoes[8] ?? 'N/A',
                    "BALANCE" => $transacoes[9] ?? 'N/A'
                ];
                $encontrouBatch = true;
                break;
            }
        }

        // Se correu todo o loop secundario e não achou o batch
        if (!$encontrouBatch) {
            $transacoesCombatchid[] = [
                "TransactionID" => $transacoes[0] ?? 'N/A',
                "TransactionDate" => $transacoes[1] ?? 'N/A',
                "BatchNumber" => "N/A",
                "TypeofTransaction" => $transacoes[3] ?? 'N/A',
                "TransactionStatus" => $transacoes[4] ?? 'N/A',
                "Currency" => $transacoes[5] ?? 'N/A',
                "Recipient" => $transacoes[6] ?? 'N/A',
                "Amount" => $transacoes[7] ?? 'N/A',
                "FROM_FEE" => $transacoes[8] ?? 'N/A',
                "BALANCE" => $transacoes[9] ?? 'N/A'
            ];
        }
    }

    return !empty($transacoesCombatchid) ? $transacoesCombatchid : "ocoreu uma falha na bd";
}


    public function view(): View
    {
        set_time_limit(300);
        $transacoesCombatchid = [];
        $tresMesesAtras = date('Y-m-d', strtotime('-3 months'));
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
        try {
                $clientebalanceinicial = Http::get('http://127.0.0.1:5011//openbalance_Corporate', [
                    'identity' => $accouth,
                    'datainicial' => $dataini
                ]);
                $balanceinicial = json_decode($clientebalanceinicial);
            } catch (\Exception $exception) {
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
                    "dataactual" => $dataDeHoje.' '.$tempoAtual,
                    "saldoInicial"=> $balanceinicial[0][0]
                );
            }
        
        if ($dataini >= $tresMesesAtras && $datafin <= $dataDeHoje) {
                $transacoesCombatchid = $this->getTransactionsCorporate($accouth, $dataini, $datafin);
            }elseif ($datafin < $tresMesesAtras) {
                $transacoesCombatchid = $this->getTransactionsCorporate($accouth, $dataini, $datafin);
            }else{
                $intervaloEWP_inicial = $dataini;
                $intervaloEWP_final   = date('Y-m-d', strtotime($tresMesesAtras));
                $resultado_ewp = $this->getTransactionsCorporate($accouth, $intervaloEWP_inicial, $intervaloEWP_final);

                // Intervalo RDS (da data limite até hoje)
                $intervaloRDS_inicial = date('Y-m-d', strtotime($tresMesesAtras . ' +1 day'));
                $intervaloRDS_final   = $datafin;
                $resultado_rds = $this->getTransactionsCorporate($accouth, $intervaloRDS_inicial, $intervaloRDS_final);

                $transacoesCombatchid = array_merge($resultado_ewp, $resultado_rds);
            }
                        
            if ($transacoesCombatchid == "ocoreu uma falha na bd" || empty($transacoesCombatchid)) {
                $transacoesCombatchid = [];
                try {
                    $batchid = Http::get('http://127.0.0.1:5011/extracto_ficheiros_corporate', [
                        'identity' => $accouth,
                        'datainicial' => $dataini,
                        'datafinal' => $datafin
                    ]);

                    $tranzaçoes_batchID_decod = json_decode($batchid); 
                    foreach ($tranzaçoes_batchID_decod as $transacoes) {
                        $transacoesCombatchid [] = [
                            "TransactionID" => $transacoes[0],
                            "TransactionDate" => $transacoes[1],
                            "BatchNumber" => $transacoes[2],
                            "TypeofTransaction" => $transacoes[3],
                            "TransactionStatus" => $transacoes[4],
                            "Currency" => $transacoes[5],
                            "Recipient" => $transacoes[6],
                            "Amount" => $transacoes[7],
                            "FROM_FEE" => $transacoes[8],
                            "BALANCE" => $transacoes[9]
                        ];
                    }
                
                } catch (\Exception $exception) {
                    return view('errors.exception');
                }
            }
        return view('exports.transacoescorporate', [
            'cabelhadoexcel' => $CabecalhoExtracto, 'transacoesCombatchid' => $transacoesCombatchid
        ]);
    }
}
