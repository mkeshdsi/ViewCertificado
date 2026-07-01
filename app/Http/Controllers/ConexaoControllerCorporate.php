<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use Session;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use iio\libmergepdf\Merger;
use App\Models\Logger;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\TransacoesExportCorporate;

class ConexaoControllerCorporate extends Controller
{
    public function indexcorporate(){
        return view('Bordereaux.indexsaldocorporate');
    }

    public function validationsCorporate($identity, $datainicial, $datafinal){
        $um_ano_atras = date('Y-m-d', strtotime('-1 year'));//Data de um ano atras com base na data de hoje
        //validacoes
        if (strlen($identity) < 8 or strlen($identity) > 8) {
            return back()->with('mesagemErro', 'O Account holder identity deve conter 8 digitos!');
        }

        if ($datainicial >= $datafinal) {
            return back()->with('mesagemErro', 'A data inicial deve ser menor que a data final do periodo do extracto!');
        }

        if ($datainicial < $um_ano_atras) {
            return back()->with('mesagemErro', 'Transaçoes de mais de uma no atras devem ser solicitadas a DSI do mKesh!');
        }
    }


    //corporate see transactions
    function getTransactionsCorporate($msisdn, $datainicial, $datafinal)
    {
        set_time_limit(600);
        $cliente = [];
        $this->Logger = new Logger();
        
        if ($msisdn) {  
                   
            try {
                // Chamada HTTP segura
                $response = Http::timeout(180)->get('http://127.0.0.1:5011/CustomerInfo01', [
                    'identity' => $msisdn,
                    'datainicial' => $datainicial,
                    'datafinal' => $datafinal
                ]);
                // Verifica se a resposta foi bem-sucedida
                
                if ($response->failed()) {
                    $this->Logger("Erro na chamada API Transaçoes de Clientes", ['status' => $response->status()]);
                    return back()->with('mesagemErro', 'Erro ao contactar o servidor de transações.');
                }
                // Lê o corpo do json
                $cliente = $response->json();
                
                if ($cliente == "ocorreu uma falha na bd" || empty($cliente)){
                   return $transacoesCombatchid = "ocorreu uma falha na bd";
                }
            } catch (\Exception $exception) {
                return view('errors.exception');
            }
            
            //acrescentar $ContaCreditar = (explode("@", $transacao[0][14]))[0]; o numero do beneficiario no pdf e estilizar o tamanho do pedf

            //$this->Logger->log('info', '[inome=' . Auth::user()->name . ', email=' . Auth::user()->email . ']' . ' Pesquisou transacoes de ' . $msisdn . ' entre ' . $datainicial . ' e ' . $datafinal);
        }

        try {
                $batchid = Http::get('http://127.0.0.1:5011/batchidTransactions', [
                    'identity' => $msisdn,
                    'datainicial' => $datainicial,
                    'datafinal' => $datafinal
                ]);
                $batchidtransactions = json_decode($batchid);
            } catch (\Exception $exception) {
                return view('errors.exception');
            }
        //dd($batchidtransactions[0][3]);
        $transacoesCombatchid = [];
        $controlodador = 0;
        foreach ($cliente as $transacoes) {

            foreach($batchidtransactions as $transbactid){
                if($transacoes[10] == $transbactid[3]){
                    //dd($transacoes[10]." ver se sao igauis".$transbactid[3]);
                    #construir a transaçao que vai ao extracto com o bacth id
                    $transacoesCombatchid [] = [
                        "TransactionID" => $transacoes[0],
                        "TransactionDate" => $transacoes[1],
                        "BatchNumber" => $transbactid[5],
                        "TypeofTransaction" => $transacoes[3],
                        "TransactionStatus" => $transacoes[4],
                        "Currency" => $transacoes[5],
                        "Recipient" => $transacoes[6],
                        "Amount" => $transacoes[7].",00",
                        "FROM_FEE" => $transacoes[8].",00",
                        "BALANCE" => $transacoes[9]
                    ];
                    $controlodador++;
                    break;
                }
            }

            if($controlodador ==0){
                $transacoesCombatchid [] = [
                        "TransactionID" => $transacoes[0],
                        "TransactionDate" => $transacoes[1],
                        "BatchNumber" => "N/A",
                        "TypeofTransaction" => $transacoes[3],
                        "TransactionStatus" => $transacoes[4],
                        "Currency" => $transacoes[5],
                        "Recipient" => $transacoes[6],
                        "Amount" => $transacoes[7].",00",
                        "FROM_FEE" => $transacoes[8].",00",
                        "BALANCE" => $transacoes[9]
                    ];
            }
        }
        //dd($transacoesCombatchid);

        return $transacoesCombatchid;
    }

    public function manangmentRdsEWPTransactios(Request $request)
    {
        set_time_limit(600);
        $nomeOperador = Auth::user()->name;
        $transacoesCombatchid = [];
        //dd($request);
        if($request){
            $identity = $request['msisdn'];
            $datainicial = $request['datainicial'];
            $datafinal = $request['datafinal'];
            $this->getTransactionsCorporate($identity, $datainicial, $datafinal);
            try {
                $clientebalanceinicial = Http::get('http://127.0.0.1:5011//openbalance_Corporate', [
                    'identity' => $identity,
                    'datainicial' => $datainicial
                ]);
                $balanceinicial = json_decode($clientebalanceinicial);
            } catch (\Exception $exception) {
                return view('errors.exception');
            }

            if(!$balanceinicial){
                return back()->with('mesagemErro', 'Error, Por favor contacte a DSI para o extracto nesse periodo! Open balance.');
            }

            //buscar dados do cliente usando o acount holderid em sincrono mod
            try {
                $clienteAccountHolder = Http::get('http://127.0.0.1:5011/Acountholder', [
                    'identity' => $identity
                ]);
                $accountholderidCliente = json_decode($clienteAccountHolder);
            } catch (\Exception $exception) {
                return view('errors.exception');
            }
            if ($accountholderidCliente) {
                //Cabecalho do Extracto
                $CabecalhoExtracto = array(
                    "identity" => $identity,
                    "nomeCliente" => $accountholderidCliente[0][0],
                    "Provincia" => $accountholderidCliente[0][1],
                    "nomeOperador" => $nomeOperador,
                    "datainicial" => $datainicial,
                    "datafinal" => $datafinal
                );
            }else{
                //caso falhe so para testes
                $CabecalhoExtracto = array(
                    "identity" => "26648723",
                    "nomeCliente" => "Teste",
                    "Provincia" => "26648723",
                    "nomeOperador" => "26648723",
                    "datainicial" => "26648723",
                    "datafinal" => "26648723"
                );
            }

            //Condição de separaçao para consulta no rds ou no EWP
            $hoje          = date('Y-m-d');
            $tresMesesAtras = date('Y-m-d', strtotime('-3 months'));

            // Caso 1: tudo dentro de 3 meses → RDS
            if ($datainicial >= $tresMesesAtras && $datafinal <= $hoje) {
                $transacoesCombatchid = $this->getTransactionsCorporate($identity, $datainicial, $datafinal);
            }elseif ($datafinal < $tresMesesAtras) {
                $transacoesCombatchid = $this->getTransactionsCorporate($identity, $datainicial, $datafinal);
            }else{
                $intervaloEWP_inicial = $datainicial;
                $intervaloEWP_final   = date('Y-m-d', strtotime($tresMesesAtras));
                $resultado_ewp = $this->getTransactionsCorporate($identity, $intervaloEWP_inicial, $intervaloEWP_final);

                // Intervalo RDS (da data limite até hoje)
                $intervaloRDS_inicial = date('Y-m-d', strtotime($tresMesesAtras . ' +1 day'));
                $intervaloRDS_final   = $datafinal;
                $resultado_rds = $this->getTransactionsCorporate($identity, $intervaloRDS_inicial, $intervaloRDS_final);

                $transacoesCombatchid = array_merge($resultado_ewp, $resultado_rds);
            }
            
            
        }

        //correr para ver se tras resultados
        if ($transacoesCombatchid == "ocorreu uma falha na bd" || empty($transacoesCombatchid)) {
             $transacoesCombatchid = [];
            try {
                $batchid = Http::get('http://127.0.0.1:5011/extracto_ficheiros_corporate', [
                    'identity' => $identity,
                    'datainicial' => $datainicial,
                    'datafinal' => $datafinal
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
                        "Amount" => $transacoes[7].",00",
                        "FROM_FEE" => $transacoes[8].",00",
                        "BALANCE" => $transacoes[9]
                    ];
                }
                if( empty($transacoesCombatchid)){
                    return back()->with('mesagemErro', 'Não Resgistamos Transações nesse Periodo.');
                }
              
            } catch (\Exception $exception) {
                return view('errors.exception');
            }
        }

        // Guardar os dados em cache do laravel
        // Gera um ID único para esta pesquisa
        $cacheKey = 'extrato_' . auth()->id() . '_' . Str::random(10);
        // Guarda os dados na Cache por 30 minutos (suficiente para o download)
        Cache::put($cacheKey, $transacoesCombatchid, now()->addMinutes(20));
        
        return view('Bordereaux.indexsaldocorporate', compact('transacoesCombatchid', 'CabecalhoExtracto', 'identity', 'cacheKey'));
    }

    // Corporate see transactions




    // Corporate download pdf transactios
    public function downloadPDFbid(Request $request)
    {
        set_time_limit(960);
        ini_set('memory_limit', '1024M'); // Aumenta a memória
        
        $dataDeHoje = date('Y-m-d');
        $tempoAtual = date('H:i:s');
        $nomeDocumento = 'Extrato ' . $dataDeHoje . ' às ' . $tempoAtual;
        $this->Logger = new Logger();

        
        //variaveis que vem do request
        $dados = Cache::get($request['cacheKey']); // Dados recuperados do cache
        $nomeOperador = Auth::user()->name;
        $identity = $request['accountholderidentity'];
        $datainicial = $request['datainicial'];
        $datafinal = $request['datafinal'];

        //buscar dados do cliente usando o acount holderid em sincrono mod
        try {
            $clienteAccountHolder = Http::get('http://127.0.0.1:5011/Acountholder', [
                'identity' => $identity
            ]);
            $accountholderidCliente = json_decode($clienteAccountHolder);
        } catch (\Exception $exception) {
            return view('errors.exception');
        }
        //buscar dados do open balance
        try {
            $clientebalanceinicial = Http::get('http://127.0.0.1:5011//openbalance_Corporate', [
                'identity' => $identity,
                'datainicial' => $datainicial
            ]);
            $balanceinicial = json_decode($clientebalanceinicial);
        } catch (\Exception $exception) {
            return view('errors.exception');
        }
        if ($accountholderidCliente) {
            //Cabecalho do Extracto
            $CabecalhoExtracto = array(
                "identity" => $identity,
                "nomeCliente" => $accountholderidCliente[0][0],
                "Provincia" => $accountholderidCliente[0][1],
                "nomeOperador" => $nomeOperador,
                "datainicial" => $datainicial,
                "datafinal" => $datafinal,
                "dataactual" => $dataDeHoje . ' ' . $tempoAtual,
                "saldoInicial"=> $balanceinicial[0][0]
            );
        }
        
        //$this->Logger->log('info', '[inome=' . Auth::user()->name . ', email=' . Auth::user()->email . ']' . ' Pesquisou transacoes de ' . $identity. ' entre ' . $datainicial . ' e ' . $datafinal);
                    
        
        $merger = new Merger();
        // Divide os dados da Cache em grupos de 400 para não estourar a RAM
        $chunks = collect($dados)->chunk(400);
        foreach ($chunks as $index => $chunk) {
            $pdf = Pdf::loadView('PDF.downloadPdfCorporate', [
                'transacoesCombatchid' => $chunk,
                'CabecalhoExtracto' => $CabecalhoExtracto // Se for fixo
            ])->setPaper('a4')->output();
            $merger->addRaw($pdf); 
            // Limpeza da memória entre lotes
            unset($pdf);
        }
        // $pdf = PDF::loadView('PDF.downloadPdfCorporate', compact('CabecalhoExtracto', 'transacoesCombatchid'));
        // O $merger->merge() gera uma string binária com o conteúdo do PDF
        $pdfFinal = $merger->merge();

        return response($pdfFinal)
            ->header('Content-Type', 'application/pdf') // Diz ao browser que isto é um PDF
            ->header('Content-Disposition', 'attachment; filename="' . $nomeDocumento . '.pdf"') // Força o download com este nome
            ->header('Cache-Control', 'no-cache, no-store, must-revalidate') // Evita problemas de cache
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');

        // return $pdf->download($nomeDocumento . '.pdf');
        #return view('PDF.downloadPDFextrato', compact('CabecalhoExtracto','cliente'));
    }


    //corporate download excel transactions
    public function downloadExtractoExcelcorporate(Request $request)
    {
        //nao esquecer de acrescentar o numero do destinatario no excel ($ContaCreditar = (explode("@", $transacao[0][14]))[0]; na classe que manda para o pdf)
        if($request){
            $accountholderidentity = $request['accountholderidentity'];
            $datainicial = $request['datainicial'];
            $datafinal = $request['datafinal'];
            return Excel::download(new TransacoesExportCorporate($accountholderidentity,$datainicial, $datafinal), "extrato_{$datainicial}_a_{$datafinal}.xlsx");
        }
    }

}
