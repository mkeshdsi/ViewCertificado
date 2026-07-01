<!DOCTYPE html>
<html>

<head>
    <meta charset='utf-8'>
    <meta http-equiv='X-UA-Compatible' content='IE=edge'>
    <link rel="icon"
        href="{{URL::to('https://avatars2.githubusercontent.com/u/71487593?s=460&u=56a7fdee6de0697e25c41ac35890609b7348fe42&v=4')}}">
    <title>Resultados</title>
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <link rel='stylesheet' type='text/css' media='screen' href="{{asset('css/competencias.css')}}">
    <link rel="stylesheet" href="{{asset('css/form.css')}}">
    <link rel="stylesheet" href="{{asset('css/usercss.css')}}">

    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css"
        integrity="sha384-wvfXpqpZZVQGK6TAh5PVlGOfQNHSoD2xbE+QkPxCAFlNEevoEH3Sl0sibVcOQVnN" crossorigin="anonymous">
    <script src='main.js'></script>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/css/bootstrap.min.css"
        integrity="sha384-MCw98/SFnGE8fJT3GXwEOngsV7Zt27NXFoaoApmYm81iuXoPkFOJwJ8ERdknLPMO" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@0.9.1/css/bulma.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.22/css/dataTables.bulma.min.css">

    {{-- --}}
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/css/bootstrap.min.css"
        integrity="sha384-MCw98/SFnGE8fJT3GXwEOngsV7Zt27NXFoaoApmYm81iuXoPkFOJwJ8ERdknLPMO" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@0.9.1/css/bulma.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.22/css/dataTables.bulma.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-giJF6kkoqNQ00vy+HMDP7azOuL0xtbfIcaT9wjKHr8RbDVddVHyTfAAsrekwKmP1" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-ygbV9kiqUc6oa4msXn9868pTtWMgiQaeYH7/t7LECLbyPA2x65Kgf80OJFdroafW"
        crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"
        integrity="sha384-q2kxQ16AaE6UbzuKqyBE9/u/KzioAlnx2maXQHiDX9d4/zp8Ok3f+M7DPm+Ib6IU"
        crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/js/bootstrap.min.js"
        integrity="sha384-pQQkAEnwaBkjpqZ8RU1fF1AKtTcHJwFl3pblpTlHXybJjHpMYo79HY3hIi4NKxyj"
        crossorigin="anonymous"></script>
    <link href="https://unpkg.com/ionicons@4.5.10-0/dist/css/ionicons.min.css" rel="stylesheet">


</head>

<body>

    <!--Header-->
    <nav class="nav">
        <img class="logo" src="{{asset('img/logo_mkesh.png')}}" alt=""
            style="margin-left: 20px; height: 80px; width: 90px;" href="{{URL::to('vistageral.html')}}">

        <div class="dropdown">

            <div class="projects">
                <!-- <a href="#" style="color: white;  font-family: Poppins, sans-serif" class="butao">Estatísticas |</a> -->
                <button style="font-size: 16px;"><i class="icon  ion-md-contact"
                        style="width: 40px; font-size: 16px; margin-right: 8px;"></i>Usuário | </button>
                <ul>
                    <li><a href="#" style="text-decoration: none; color: white;">{{ Auth::user()->name ?? ''}}</a></li>
                    <li><a href="#" style="text-decoration: none; color: white;">Sobre</a></li>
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
                            <a class="dropdown-item" href="{{ route('home') }}">
                                {{ __('Home') }}
                            </a>
                            <a class="dropdown-item" href="{{ url('dashboard') }}">
                                {{ __('Dashboard') }}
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


    <!--Conteudo-->
    <section class="services" style="margin-top: 80px; position: fixed; z-index: 2; width: 100%;">
        <div
            style="background: rgb(255, 255, 255); height: 70px; border-bottom: rgb(0, 95, 13) 1px solid; padding: 5px; padding-left: 50px;">
            <button type="button" class="btn btn-info" style="margin-top: 10px;"><a href="{{URL::to('/')}}"
                    style="color: white; text-decoration: none;">Tela Inicial</a></button>
            {{-- <button type="button" class="btn btn-info" style="margin-top: 10px;"><a href="{{ url()->previous() }}"
                    style="color: white; text-decoration: none;">Voltar</a></button> --}}

            <button type="button" class="btn btn-info" style="margin-top: 10px; margin-left: 1200px"><a
                    href="{{URL::to('/download/bordereaux', [$transaction_id, $identity_cli])}}"
                    style="color: white; text-decoration: none;">DOWNLOAD</a></button>
        </div>
    </section>




    <section class="services mt-5 mb-5" style="margin-top: 50px">
        <div class="container-fluid">

            <table id="example" class="table is-striped is-hoverable"
                style="margin-top: 110px; border:1; font-size: 10px;">
                <tr>
                    <td style="color: black; bold;"><strong>Tipo de operação</strong></td>
                    <td>{{$transacao[0][0] ?? ''}}</td>
                </tr>
                <tr>
                    <td style="color: black;"><strong>Nº de operação</strong></td>
                    <td>{{$transacao[0][1] ?? ''}}</td>
                </tr>
                <tr>
                    <td style="color: black;"><strong>Conta a debitar</strong></td>
                    <td>{{$transacao[0][2] ?? ''}}</td>
                </tr>
                <tr>
                    <td style="color: black;"><strong>Nome do Titular da conta a debitar</strong></td>
                    <td>{{$transacao[0][3] ?? ''}}</td>
                </tr>
                <tr>
                    <td style="color: black;"><strong>Valor da operação</strong></td>
                    <td>{{$transacao[0][4] ?? ''}}</td>
                </tr>
                <tr>
                    <td style="color: black;"><strong>Descrição de Débito</strong></td>
                    <td>{{$transacao[0][5] ?? ''}}</td>
                </tr>
                <tr>
                    <td style="color: black;"><strong>Nome do Titular da conta a creditar</strong></td>
                    <td>{{$transacao[0][6] ?? ''}}</td>
                </tr>
                <tr>
                    <td style="color: black;"><strong>Nº da conta a creditar</strong></td>
                    <td>{{$transacao[0][7] ?? ''}}</td>
                </tr>
                <tr>
                    <td style="color: black;"><strong>Descrição de crédito</strong></td>
                    <td>....</td>
                </tr>
                <tr>
                    <td style="color: black;"><strong>Conta de destino</strong></td>
                    <td>
                        @if($transacao[0][14])
                            {{$transacao[0][14] ?? ''}}
                        @else
                            {{$transacao[0][8] ?? ''}}
                        @endif
                    </td>
                </tr>
                <tr>
                    <td style="color: black;"><strong>Despesas e Comissoes (Fee)</strong></td>
                    <td>{{$transacao[0][13] ?? ''}}</td>
                </tr>
                <tr>
                    <td style="color: black;"><strong>Canal de realiazação da operação</strong></td>
                    <td>{{$transacao[0][9] ?? ''}}</td>
                </tr>
                <tr>
                    <td style="color: black;"><strong>Data da operação/Hora</strong></td>
                    <td>{{$transacao[0][10] ?? ''}}</td>
                </tr>
                <tr style="background-color: #02826b">
                    <th>.</th>
                    <th></th>
                </tr>
                </tfoot>
            </table>
        </div>
    </section>


    <footer class="copyright">
        <p>&#169;copyright 2022 by DSI MKESH. <span> Todos direitos reservados.</span></p>
    </footer>
    <div class="rodape">

    </div>

    <!--Scripts-->
    <!-- JavaScript (Opcional) -->
    <!-- jQuery primeiro, depois Popper.js, depois Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"
        integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo"
        crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js"
        integrity="sha384-ZMP7rVo3mIykV+2+9J3UJ46jBk0WLaUAdn689aCwoqbBJiSnjAK/l8WvCWPIPm49"
        crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/js/bootstrap.min.js"
        integrity="sha384-ChfqqxuZUCnJSK3+MXmPNIyE6ZbWh2IMqE241rYiqJxyMiZ6OW/JmZQ5stwEULTy"
        crossorigin="anonymous"></script>

    <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
    <script src="https://cdn.datatables.net/1.10.22/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.22/js/dataTables.bulma.min.js"></script>
    <!-- <script>
    $(document).ready(function() {
        $('#example').DataTable();
    } );
</script> -->

    <style>
        h1 {
            font-weight: 700;
        }

        .select select {
            background: #f5f5f5;
        }

        /* table thead tr{
        background: #02826bea;
        color: white;
    } */
        table.dataTable>thead>tr>th:not(.sorting_disabled),
        table.dataTable>thead>tr>td:not(.sorting_disabled) {
            padding-right: 30px;
            color: black;
        }

        .table.is-striped tbody tr:not(.is-selected):nth-child(even) {
            background-color: #dadadab0;
        }

        .btn:not(:disabled):not(.disabled) {
            cursor: pointer;
            background: #02826b;
            color: white;
        }

        .pagination-link.is-current {
            background-color: #02826b;
            border-color: #6f8202;
            color: #fff;
        }

        a {
            text-decoration: none;
            color: white;
        }

        tfoot tr {
            background-color: #02826b;
        }

        .table tfoot td,
        .table tfoot th {
            border-width: 2px 0 0;
            color: transparent;
        }

        .select:not(.is-multiple):not(.is-loading)::after {
            border-color: #02826b;
            right: 1.25em;
            z-index: 0;
        }

        .input:active,
        .input:focus,
        .is-active.input,
        .is-active.textarea,
        .is-focused.input,
        .is-focused.textarea,
        .select select.is-active,
        .select select.is-focused,
        .select select:active,
        .select select:focus,
        .textarea:active,
        .textarea:focus {
            border-color: #006a1c0f;
            box-shadow: 0 0 0 0.125em rgb(4 127 87);
        }

        .fa {
            color: yellow;
        }
    </style>


</body>

</html>
