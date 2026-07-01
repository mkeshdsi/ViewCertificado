<html>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mkesh</title>

    <!-- LOADER SETTINGS BEGIN -->
    <script src="{{ asset('js/loader_transaction.js') }}"></script>
    <link rel="stylesheet" href="{{ asset('css/loader.css') }}">
    <!-- LOADER SETTINGS END -->

    <link href="{{asset('css/bootstrap.min.css')}}" rel="stylesheet">
    <link href="{{asset('css/styles.css')}}" rel="stylesheet">
    <!-- <link href="https://pro.fontawensome.com/releases/v5.10.0/css/all.css" rel="stylesheet"> -->
    <!-- <link href="https://unpkg.com/ionicons@4.5.10-0/dist/css/ionicons.min.css" rel="stylesheet"> -->
    <link href="{{asset('css/ionicons.min.css')}}" rel="stylesheet">
    <!-- <link href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.2.0/css/bootstrap.min.css" rel="stylesheet"> -->
    <link href="{{asset('css/bootstrap.min.css')}}" rel="stylesheet">
    <!-- <link href="https://cdn.datatables.net/1.12.1/css/dataTables.bootstrap5.min.css" rel="stylesheet"> -->
    <link href="{{asset('css/dataTables.bootstrap5.min')}}" rel="stylesheet">

    <!--BUG QUE COLOCAVA OS DADOS AMASSADOS RESOLVIDO AQUI! -->
    <style>
        .info-label {
            display: block;
            font-weight: 500;
            padding: 4px 0;
        }
    </style>
</head>

<body>

    <!--LOADER INICIO-->
    <div class="loader">
        <div class="spinner">
            <span class="spinner-text">
                <span class="letter-m">m</span>
                <span class="letter-kesh">kesh</span>
            </span>
        </div>
    </div>
    <!--LOADER FIM-->

    <div class="main-container d-flex">
        <div class="content">

            <nav class="navbar navbar-expand-lg" style="background: #f1cf00;">
                <div class="container-fluid">
                    <div class="d-flex justify-content-between d-md-none d-block">
                        <a class="navbar-brand fs-4" href="#">mkesh</a>
                        <button class="btn px-1 py-0 open-btn"><i class="fal fa-stream"></i></button>
                    </div>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                        data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                        aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse justify-content-end" id="navbarSupportedContent">
                        <ul class="navbar-nav mb-2 mb-lg-0">
                            {{-- <li class="nav-item mt-2">
                                <a class="nav-link active rounded shadow" style="color: yellow; background: #008e6f;"
                                    aria-current="page" href="#"><i class="icon ion-md-power p-1"></i>Sair</a>
                            </li> --}}
                            <li class="nav-item dropdown">
                                <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button"
                                    data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                    {{ Auth::user()->name }}
                                </a>

                                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                    <a class="dropdown-item" href="{{ url('user/profile') }}">
                                        {{ __('Perfil') }}
                                    </a>

                                    <a class="dropdown-item" href="{{ route('home') }}">
                                        {{ __('Home') }}
                                    </a>

                                    <a class="dropdown-item" href="{{ route('logout') }}" onclick="event.preventDefault();
                                   document.getElementById('logout-form').submit();">
                                        {{ __('Logout') }}
                                    </a>

                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </nav>

            <div class="dashboard-content px-5 pt-4">
                <h2 class="fs-5"></h2>
                <div class="container">
                    <form id="transaction-form" method="POST" action="{{URL::to('/Requisitar/transacoes-saldos')}}">
                        <div class="row">
                            @csrf
                            <div class="col-sm-2">
                                <div class="input-group input-group-sm mb-2">
                                    <span class="input-group-text" id="inputGroup-sizing-sm">ACCOUNTIDENTITY</span>

                                    @if(!empty($accountholderid))
                                        {{-- Se já existe, exibe o valor e o campo hidden --}}
                                        <input type="text" class="form-control" value="{{ $accountholderid }}" readonly>
                                        <input type="hidden" name="msisdn" value="{{ $accountholderid }}">
                                    @else
                                        {{-- Se não existe, mostra o campo normal para preenchimento --}}
                                        <input type="text" class="form-control" aria-label="Sizing example input"
                                            aria-describedby="inputGroup-sizing-sm" id="msisdn" name="msisdn" maxlength="8"
                                            required oninvalid="this.setCustomValidity('Campo Obrigatório!')"
                                            oninput="this.setCustomValidity('')">
                                    @endif
                                </div>

                            </div>
                            <div class="col-sm-3">
                                <div class="mb-3">
                                    <input type="date" class="form-control form-control-sm"
                                        id="exampleFormControlInput1" placeholder="name@example.com" id="datainicial"
                                        name="datainicial" required
                                        oninvalid="this.setCustomValidity('Campo Obrigatório!')"
                                        oninput="this.setCustomValidity('')">
                                </div>
                            </div>
                            até
                            <div class="col-sm-3">
                                <div class="mb-3">
                                    <input type="date" class="form-control form-control-sm"
                                        id="exampleFormControlInput1" placeholder="name@example.com" id="datafinal"
                                        name="datafinal">
                                </div>
                            </div>
                            <!-- Sessao para tratamento de erro; -->
                            @if (\Session::has('success'))
                                <div class="alert alert-info">
                                    <ul>
                                        <li>{!! \Session::get('success') !!}</li>
                                    </ul>
                                </div>
                            @endif

                            @php
                                $user = Auth::user();
                            @endphp

                            @if($user->usertype === 'Cliente' || $user->can('extrair extratos'))
                                <div class="col-sm-3">
                                    <div class="mb-3">
                                        <button id="transaction-button" class="btn btn-success btn-sm">
                                            <i class="icon ion-md-search p-1"></i>Pesquisar
                                        </button>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </form>

                    <!-- Form para baixar o extratos do cliente PDF-->
                    @if($user->usertype === 'Cliente' || $user->can('baixar extratos'))
                    <div class="d-flex align-items-start gap-2">
                        <div class="d-inline-block">
                            <form method="POST" action="{{ URL::to('/download/bordereauxsaldo') }}">
                                @csrf
                                <!-- inputs hidden -->
                                <input type="hidden" name="accountholderidentity" value="{{$CabecalhoExtracto["identity"] ?? ''}}">
                                <input type="hidden" name="datainicial" value="{{$CabecalhoExtracto["datainicial"] ?? ''}}">
                                <input type="hidden" name="datafinal" value="{{$CabecalhoExtracto["datafinal"] ?? ''}}">
                                <button class="btn btn-success btn-sm" type="submit" id="butsub">
                                    <i class="icon ion-md-download p-1"></i> Baixar PDF
                                </button>
                            </form>
                        </div>

                        <div class="d-inline-block">
                            <form method="POST" action="{{ URL::to('/download/extractoexcel') }}">
                                @csrf
                                <!-- inputs hidden -->
                                <input type="hidden" name="accountholderidentity" value="{{$CabecalhoExtracto["identity"] ?? ''}}">
                                <input type="hidden" name="datainicial" value="{{$CabecalhoExtracto["datainicial"] ?? ''}}">
                                <input type="hidden" name="datafinal" value="{{$CabecalhoExtracto["datafinal"] ?? ''}}">
                                <button class="btn btn-success btn-sm" type="submit" id="butsubexcel">
                                    <i class="icon ion-md-download p-1"></i> Baixar Excel
                                </button>
                            </form>
                        </div>
                    </div>

                    @endif



                    <div class="row mt-5">
                        <div class="col">
                            <span class="info-label">Account Holder: {{$CabecalhoExtracto["nomeCliente"] ?? ''}}
                                {{$CabecalhoExtracto["Provincia"] ?? ''}}</span>
                        </div>
                        <div class="col">
                            <span class="info-label">Short Code: <b>mKesh</b></span>
                        </div>
                        <div class="col">
                            <span class="info-label">Account: {{$CabecalhoExtracto["identity"] ?? ''}}</span>
                        </div>
                        <div class="col">
                            <span class="info-label">Time Period: {{$CabecalhoExtracto["datainicial"] ?? ''}} to
                                {{$CabecalhoExtracto["datafinal"] ?? ''}}</span>
                        </div>
                        <div class="col">
                            <span class="info-label">Operator: {{$CabecalhoExtracto["nomeOperador"] ?? ''}}</span>
                        </div>
                    </div>

                    <div class="row mt-5">

                        {{--Mensagem de Erro--}}
                        @if($mesagemEr = \Illuminate\Support\Facades\Session::get('mesagemErro'))
                            @component('componentes.errorMessage')
                            {{$mesagemEr}}
                            @endcomponent
                        @endif

                        {{--mensagem de sucesso--}}
                        @if($mesagemSuc = \Illuminate\Support\Facades\Session::get('mesagemSucesso'))
                            @component('componentes.sucessMessage')
                            {{$mesagemSuc}}
                            @endcomponent
                        @endif

                        {{--mensagem de aviso--}}
                        @if($mesagemSuc = \Illuminate\Support\Facades\Session::get('mesagemAviso'))
                            @component('componentes.warningMessage')
                            {{$mesagemSuc}}
                            @endcomponent
                        @endif

                        {{--Usado Normalmente no processo de validação dos campos do formulario--}}
                        @foreach ($errors->all() as $error)
                            @component('componentes.errorMessage')
                            {{ $error }}
                            @endcomponent
                        @endforeach
                        <div class="col-sm">
                            <table id="example" class="table table-striped mt-5" style="width:100%">
                                <thead style="background: #008e6f; color: white;">
                                    <tr style="font-size: 10px;">
                                        <th>TransactionID</th>
                                        <th>TransactionDate</th>
                                        <th>Type of Transaction</th>
                                        <th>Transaction Status</th>
                                        <th>Currency</th>
                                        <th>Sender</th>
                                        <th>Recipient</th>
                                        <th>Amount</th>
                                        <th>FROM_FEE</th>
                                        <th>BALANCE</th>
                                        <th>ACTIONS</th>
                                    </tr>
                                </thead>
                                <tbody>

                                    @if(isset($cliente))
                                        @foreach($cliente as $item)
                                            <tr style="font-size: 10px;">
                                                <td style="max-width: 120px; white-space: normal; word-wrap: break-word; line-height: 1.2;">{{$item[0] ?? ''}} </td>
                                                <td style="max-width: 120px; white-space: normal; word-wrap: break-word; line-height: 1.2;">{{$item[1] ?? ''}} </td>
                                                <td style="max-width: 120px; white-space: normal; word-wrap: break-word; line-height: 1.2;">{{$item[2] ?? ''}} </td>
                                                <td style="max-width: 120px; white-space: normal; word-wrap: break-word; line-height: 1.2;">{{$item[3] ?? ''}} </td>
                                                <td style="max-width: 120px; white-space: normal; word-wrap: break-word; line-height: 1.2;">{{$item[4] ?? ''}} </td>
                                                <td style="max-width: 120px; white-space: normal; word-wrap: break-word; line-height: 1.2;">{{$item[5] ?? ''}} </td>
                                                <td style="max-width: 120px; white-space: normal; word-wrap: break-word; line-height: 1.2;">{{$item[6] ?? ''}} </td>
                                                <td style="max-width: 120px; white-space: normal; word-wrap: break-word; line-height: 1.2;">{{$item[7] ?? ''}} </td>
                                                <td style="max-width: 120px; white-space: normal; word-wrap: break-word; line-height: 1.2;">{{$item[8] ?? ''}} </td>
                                                <td style="max-width: 120px; white-space: normal; word-wrap: break-word; line-height: 1.2;">{{$item[9] ?? ''}} </td>
                                                <td style="max-width: 120px; white-space: normal; word-wrap: break-word; line-height: 1.2;">
                                                    <!-- @if($user->usertype === 'Cliente' || $user->can('ver borderaux')) -->
                                                        <a href="{{ URL::to('/visualizar/transacao', [$item[0], $CabecalhoExtracto['identity']]) }}"
                                                            class="btn btn-success btn-sm"
                                                            style="color: white; text-decoration: none;">
                                                            <i class="icon ion-md-eye p-1"></i>
                                                        </a>

                                                    <!-- @endif -->
                                                    <!-- @if($user->usertype === 'Cliente' || $user->can('baixar extratos')) -->
                                                        <a href="{{ URL::to('/download/bordereaux', [$item[0], $CabecalhoExtracto['identity']]) }}"
                                                            class="btn btn-warning btn-sm"
                                                            style="color: white; text-decoration: none;">
                                                            <i class="icon ion-md-download p-1"></i>
                                                        </a>
                                                    <!-- @endif -->
                                                </td>
                                            </tr>
                                        @endforeach
                                    @else
                                    @endif

                                </tbody>
                                <tfoot style="background: #ffc107; color: #ffc107;">
                                    <tr>
                                        <th>.</th>
                                        <th>.</th>
                                        <th>.</th>
                                        <th>.</th>
                                        <th>.</th>
                                        <th>.</th>
                                        <th>.</th>
                                        <th>.</th>
                                        <th>.</th>
                                        <th>.
                                        <th>
                                        <th>.
                                        <th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>


        </div>
    </div>

    <script src="{{asset('js/bootstrap.bundle.min.js')}}"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://unpkg.com/ionicons@4.5.10-0/dist/ionicons.js"></script>
    <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap5.min.js"></script>
    <!-- LOADER SETTINGS BEGIN -->
    <script src="{{ asset('js/loader_transaction.js') }}"></script>
    <!-- LOADER SETTINGS END -->
    <style>
        .active>.page-link,
        .page-link.active {
            z-index: 3;
            color: var(--bs-pagination-active-color);
            background-color: #198754;
            border-color: #0f5132;
        }

        #butsub {
            position: relative;
            left: 895px;
            top: -63px;
            margin-left: 110px;
        }

        #butsubexcel {
            position: relative;
            left: 895px;
            top: -63px;
            margin-left: 110px;
        }
    </style>


    <script>
        $(".sidebar ul li").on('click', function () {
            $(".sidebar ul li.active").removeClass('active');
            $(this).addClass('active');

        });

        $('.open-btn').on('click', function () {
            $('.sidebar').addClass('active');

        });

        $('.close-btn').on('click', function () {
            $('.sidebar').removeClass('active');

        })
    </script>
    <script>
        $(document).ready(function () {
            $('#example').DataTable();
        });
    </script>
    <script>
        var botao = document.getElementById("butsub");
        <?php if (isset($cliente)) { ?>
        botao.disabled = false;
        <?php } else { ?>
        botao.disabled = true;
        <?php } ?>
    </script>

    <script>
        var botao = document.getElementById("butsubexcel");
        <?php if (isset($cliente)) { ?>
        botao.disabled = false;
        <?php } else { ?>
        botao.disabled = true;
        <?php } ?>
    </script>

</body>

</html>
