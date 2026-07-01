<!doctype html>
<html lang="en">
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <!-- <link rel="icon" href="https://avatars2.githubusercontent.com/u/71487593?s=460&u=56a7fdee6de0697e25c41ac35890609b7348fe42&v=4"> -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv='X-UA-Compatible' content='IE=edge'>
    <title>Resultados</title> 

</head>


<body>
<br><br><br><br>
<!--Header-->


<!--Conteudo-->

<section class=" mb-5">

    <div class="container" style=" padding-left: 2%; padding-right: 2%;">
        <br><br><br>
        <table cellspacing="0" cellpadding="0" style="width: 100%;">
            <tr>
                <td><img src="{{ public_path('img/logo_mkesh.png') }}" style="height: 80px; width: 90px"></td>
            </tr>
            <tr>
                <td style="text-align: right;"><h1>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Extrato da Conta</h1></td>
            </tr>
            <tr>
                <!-- <td><img src="{{ public_path('img/logo_mkesh.png') }}" style="height: 80px; width: 90px"></td> -->
                <td style="text-align: left;">
                Carteira Movel, SA<br>
                RUA BELMIRO OBADIAS MUIANGA N384<br>
                BAIRRO CENTRAL-BAIXA MAPUTO<br>
                Mozambique<br>
                </td>
                <td style="text-align: right;">
                AcountHolder:    {{$CabecalhoExtracto["nomeCliente"] ?? ''}} {{$CabecalhoExtracto["Provincia"] ?? ''}}<br>
                Short Code:      mKesh<br>
                Account:       {{$CabecalhoExtracto["identity"] ?? ''}}<br>
                Statement Period: {{$CabecalhoExtracto["datainicial"] ?? ''}} to {{$CabecalhoExtracto["datafinal"] ?? ''}}<br>
                Operator:  {{$CabecalhoExtracto["nomeOperador"] ?? ''}}     Date of Report :{{$CabecalhoExtracto["dataactual"] ?? ''}}
                </td>
            </tr>
        </table>

        <br><br><br><br>
        <div class="container mb-5 mt-5">
            <div class="row">
                <div class="col-sm-12">
                    <!-- <div class="row"> -->
                        <!-- <p>Registamos a operaÃ§Ã£o abaixo descriminada:</p> -->
                    <!-- </div> -->
                    <table id="example" class="table is-striped is-hoverable" style="margin-top: 0px; border:1px; font-size: 10px;">
                        <tr >
                            <th style="color: black; bold:1px"><strong>TransactionID</strong></th>
                            <th style="color: black; bold:1px"><strong>TransactionDate</strong></th>
                            <th style="color: black; bold:1px"><strong>Batch Number</strong></th>
                            <th style="color: black; bold:1px"><strong>Type of Transaction</strong></th>
                            <th style="color: black; bold:1px"><strong>Transaction Status</strong></th>
                            <th style="color: black; bold:1px"><strong>Currency</strong></th>
                            <th style="color: black; bold:1px"><strong>Recipient</strong></th>
                            <th style="color: black; bold:1px"><strong>Amount</strong></th>
                            <th style="color: black; bold:1px"><strong>FromFee</strong></th>
                            <th style="color: black; bold:1px"><strong>Balance</strong></th>
                        </tr>
                        @foreach($transacoesCombatchid as $item)
                            <tr style="font-size: 10px;">
                                <td style="max-width: 120px; white-space: normal; word-wrap: break-word; line-height: 1.2;">{{$item["TransactionID"] ?? ''}} </td>
                                <td style="max-width: 120px; white-space: normal; word-wrap: break-word; line-height: 1.2;">{{$item["TransactionDate"] ?? ''}} </td>
                                <td style="max-width: 120px; white-space: normal; word-wrap: break-word; line-height: 1.2;">{{$item["BatchNumber"] ?? ''}} </td>
                                <td style="max-width: 120px; white-space: normal; word-wrap: break-word; line-height: 1.2;">{{$item["TypeofTransaction"] ?? ''}} </td>
                                <td style="max-width: 120px; white-space: normal; word-wrap: break-word; line-height: 1.2;">{{$item["TransactionStatus"] ?? ''}} </td>
                                <td style="max-width: 120px; white-space: normal; word-wrap: break-word; line-height: 1.2;">{{$item["Currency"] ?? ''}} </td>
                                <td style="max-width: 120px; white-space: normal; word-wrap: break-word; line-height: 1.2;">{{$item["Recipient"] ?? ''}} </td>
                                <td style="max-width: 120px; white-space: normal; word-wrap: break-word; line-height: 1.2;">{{$item["Amount"] ?? ''}} </td>
                                <td style="max-width: 120px; white-space: normal; word-wrap: break-word; line-height: 1.2;">{{$item["FROM_FEE"] ?? ''}} </td>
                                <td style="max-width: 120px; white-space: normal; word-wrap: break-word; line-height: 1.2;">{{$item["BALANCE"] ?? ''}} </td>
                            </tr>
                        @endforeach
                        <tfoot>
                        <tr style="background-color: #02826b">
                            <th>.</th>
                            <th>.</th>
                            <th>.</th>
                            <th>.</th>
                            <th>.</th>
                            <th>.</th>
                            <th>.</th>
                            <th>.</th>
                            <th>.</th>
                            <th>.</th>
                        </tr>
                        </tfoot>
                    </table>
                    <p>Impresso por computador</p>

                    <br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br>
                </div>


            </div>
        </div>
    </div>

</section>


<!-- Footer -->

<!-- Optional JavaScript; choose one of the two! -->

<!-- Option 1: Bootstrap Bundle with Popper -->


<!-- <script>
    $(document).ready(function() {
      $('#example').DataTable();
  } );
  </script> -->

</body>

<style>
    body{
        font-size:12px;

    }
    label{
        font-weight: 700;
    }
    /* p{
      font-weight: 700;
    } */
    .rodap{
        padding: 5px;
        background-color: rgb(241 207 0);
    }
    .select select {
        background: #f5f5f5;
    }
    h1{
        font-weight:  700;
    }

    .pagination-link.is-current {
        background-color: #a0a0a0;
        border-color: #6f8202;
        color: #fff;
    }

    .table>:not(:last-child)>:last-child>* {
        border-bottom-color: currentColor;
        width: 10px;
    }
    a{
        text-decoration: none;
        color: white;
    }

    table{
        width: 100%;
    }

    table.tb_principal, th.tb_principal, td.tb_principal {
        border: 1px solid black;
        border-collapse: collapse;
        width: 100%;
    }
    .select:not(.is-multiple):not(.is-loading)::after {
        border-color: #02826b;
        right: 1.25em;
        z-index: 0;
    }
    .input:active, .input:focus, .is-active.input, .is-active.textarea, .is-focused.input, .is-focused.textarea, .select select.is-active, .select select.is-focused, .select select:active, .select select:focus, .textarea:active, .textarea:focus {
        border-color: #006a1c0f;
        box-shadow: 0 0 0 0.125em rgb(4 127 87);
    }

    .fa{
        color:
            yellow;
    }
</style>
</html>
