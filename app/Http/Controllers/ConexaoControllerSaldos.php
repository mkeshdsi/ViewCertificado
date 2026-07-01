<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Logger;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Client\RequestException;
use App\Exports\TransacoesExport;
use Maatwebsite\Excel\Facades\Excel;
class ConexaoControllerSaldos extends Controller
{
    private $Logger;

    public function index()
    {
        return view('welcome');
    }

    private function obterAccountholderId($msisdn)
    {
        // Garantir prefixo 258
        if (!str_starts_with($msisdn, '258')) {
            $msisdn = '258' . ltrim($msisdn, '0');
        }

        try {
            $response = Http::get('http://127.0.0.1:5011/accountholder-id', [
                'msisdn' => $msisdn
            ]);

            if ($response->successful()) {
                return $response->json()['accountholderid'] ?? null;
            }
        } catch (\Exception $e) {
            // Logar erro se quiser
            \Log::error('Erro ao obter accountholderid: ' . $e->getMessage());
        }

        return null; // Se falhar
    }

    public function extrair_extratos()
    {
        $user = Auth::user();

        if ($user->usertype === 'Cliente') {
            $msisdn = $user->phone_number;
            $accountholderid = $this->obterAccountholderId($msisdn);

            if ($accountholderid) {
                return view('Bordereaux.indexsaldo', compact('accountholderid'))
                    ->with('msg1', 'AccountholderID encontrado com sucesso!');
            } else {
                return redirect()->back()
                    ->with('msg', 'Erro na requisição. contacte o Administrador de Sistema.');
            }
        }

        return view('Bordereaux.indexsaldo');
    }

    //Validations
    public function validationsSingleClient($identity, $datainicial, $datafinal){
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

    //transaçoes single cliente
    function getTransactions($identity, $datainicial, $datafinal)
    {
        set_time_limit(600);
        if ($identity) {       
            $this->validationsSingleClient($identity, $datainicial, $datafinal);
            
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
            
            //acrescentar $ContaCreditar = (explode("@", $transacao[0][14]))[0]; o numero do beneficiario no pdf e estilizar o tamanho do pedf
        }

        return $cliente;
    }


    public function manangmentRdsEWPtranSingleCliente(Request $request)
    {
        set_time_limit(600);
        $nomeOperador = Auth::user()->name;
        $beneficiario = "";
        
        //dd($request);
        if($request){
            $identity = $request['msisdn'];
            $datainicial = $request['datainicial'];
            $datafinal = $request['datafinal'];
            $accountholderid = $identity;
            try {
                $clientebalanceinicial = Http::get('http://127.0.0.1:5011/openbalance', [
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
            }

            //Condição de separaçao para consulta no rds ou no EWP
            $hoje          = date('Y-m-d');
            $tresMesesAtras = date('Y-m-d', strtotime('-3 months'));

            // Caso 1: tudo dentro de 3 meses → RDS
            if ($datainicial >= $tresMesesAtras && $datafinal <= $hoje) {
                $cliente = $this->getTransactions($identity, $datainicial, $datafinal);
            }elseif ($datafinal < $tresMesesAtras) {
                $cliente = $this->getTransactions($identity, $datainicial, $datafinal);
            }else{
                $intervaloEWP_inicial = $datainicial;
                $intervaloEWP_final   = date('Y-m-d', strtotime($tresMesesAtras));
                $resultado_ewp = $this->getTransactions($identity, $intervaloEWP_inicial, $intervaloEWP_final);

                // Intervalo RDS (da data limite até hoje)
                $intervaloRDS_inicial = date('Y-m-d', strtotime($tresMesesAtras . ' +1 day'));
                $intervaloRDS_final   = $datafinal;
                $resultado_rds = $this->getTransactions($identity, $intervaloRDS_inicial, $intervaloRDS_final);

                $cliente = array_merge($resultado_ewp, $resultado_rds);
            }
            
            
            
        }

        return view('Bordereaux.indexsaldo', compact('cliente', 'CabecalhoExtracto', 'accountholderid'));
        //correr para ver se tras resultados
        //alterar a apei para variar o schema para rds ou ewp
    }
    //transaçoes single cliente
    
    
    public function BordereauxAlldownloadPDF(Request $request)
    {
        set_time_limit(600);
        $dataDeHoje = date('Y-m-d');
        $tempoAtual = date('H:i:s');
        $nomeDocumento = 'Extrato ' . $dataDeHoje . ' às ' . $tempoAtual;
        $this->Logger = new Logger();

        if ($request) {
            //variaveis que vem do request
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
            if ($accountholderidCliente) {
                //Cabecalho do Extracto
                $CabecalhoExtracto = array(
                    "identity" => $identity,
                    "nomeCliente" => $accountholderidCliente[0][0],
                    "Provincia" => $accountholderidCliente[0][1],
                    "nomeOperador" => $nomeOperador,
                    "datainicial" => $datainicial,
                    "datafinal" => $datafinal,
                    "dataactual" => $dataDeHoje . ' ' . $tempoAtual
                );
            }

            //Condição de separaçao para consulta no rds ou no EWP
            $tresMesesAtras = date('Y-m-d', strtotime('-3 months'));

            // Caso 1: tudo dentro de 3 meses → RDS
            if ($datainicial >= $tresMesesAtras && $datafinal <= $dataDeHoje) {
                $cliente = $this->getTransactions($identity, $datainicial, $datafinal);
            }elseif ($datafinal < $tresMesesAtras) {
                $cliente = $this->getTransactions($identity, $datainicial, $datafinal);
            }else{
                $intervaloEWP_inicial = $datainicial;
                $intervaloEWP_final   = date('Y-m-d', strtotime($tresMesesAtras));
                $resultado_ewp = $this->getTransactions($identity, $intervaloEWP_inicial, $intervaloEWP_final);

                // Intervalo RDS (da data limite até hoje)
                $intervaloRDS_inicial = date('Y-m-d', strtotime($tresMesesAtras . ' +1 day'));
                $intervaloRDS_final   = $datafinal;
                $resultado_rds = $this->getTransactions($identity, $intervaloRDS_inicial, $intervaloRDS_final);

                $cliente = array_merge($resultado_ewp, $resultado_rds);
            }
            
        }
        $pdf = PDF::loadView('PDF.downloadPDFextrato', compact('CabecalhoExtracto', 'cliente'));


        return $pdf->download($nomeDocumento . '.pdf');
        #return view('PDF.downloadPDFextrato', compact('CabecalhoExtracto','cliente'));
    }


    //download extracto excel
    public function downloadExtractoExcel(Request $request)
    {
        //nao esquecer de acrescentar o numero do destinatario no excel ($ContaCreditar = (explode("@", $transacao[0][14]))[0]; na classe que manda para o pdf)
        if($request){
            $accountholderidentity = $request['accountholderidentity'];
            $datainicial = $request['datainicial'];
            $datafinal = $request['datafinal'];
            return Excel::download(new TransacoesExport($accountholderidentity,$datainicial, $datafinal), "extrato_{$datainicial}_a_{$datafinal}.xlsx");
        }
    }


    public function SeeTransaction($transaction_id, $identity_cli)
    {
        set_time_limit(300);
        //validar se os parametros foram recebidos se nao retornar a view
        try {
            $transacao = Http::get('http://127.0.0.1:5011/transaction', [
                'TRANSACTIONID' => $transaction_id,
                'ACCOUNTHOLDERIDENTITY' => $identity_cli
            ]);

            $transacao = json_decode($transacao);
        } catch (\Exception $exception) {
            return view('errors.exception');
        }
        return view('Bordereaux.visualizar', compact('transacao', 'transaction_id', 'identity_cli'));
    }

    //Download do bordeirou
    public function BordereauxdownloadPDF($transaction_id, $client_id)
    {
        set_time_limit(300);
        try {
            //Instaciando a class Logger
            $this->Logger = new Logger();

            $transacao = Http::get('http://127.0.0.1:5011/transaction', [
                'TRANSACTIONID' => $transaction_id,
                'ACCOUNTHOLDERIDENTITY' => $client_id
            ]);
            

            $transacao = json_decode($transacao);

            $this->Logger->log('info', '[id=' . Auth::user()->id . ', nome=' . Auth::user()->name . ', email=' . Auth::user()->email . ']' . ' Download transacao ' . $transaction_id);
            $pdf = PDF::loadView('PDF.bordereauxPDF', compact('transacao'));

            return $pdf->download($transacao[0][12] . "=>" . $transacao[0][0] . "=>" . $transacao[0][10] . '-Bordereaux.pdf');
        } catch (\Exception $exception) {
            return view('errors.exception');
        }
    }

    
}
