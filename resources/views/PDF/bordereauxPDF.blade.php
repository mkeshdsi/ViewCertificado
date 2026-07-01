<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <!-- <link rel="icon" href="https://avatars2.githubusercontent.com/u/71487593?s=460&u=56a7fdee6de0697e25c41ac35890609b7348fe42&v=4"> -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv='X-UA-Compatible' content='IE=edge'>
    <title>Resultados</title>
    <!-- <link rel='stylesheet' type='text/css' media='screen' href='css/style.css'>
    <link rel='stylesheet' type='text/css' media='screen' href='css/estilo.css'>
    <link rel='stylesheet' type='text/css' media='screen' href='css/form.css'> -->
    <!-- Bootstrap CSS -->
    <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-eOJMYsd53ii+scO/bJGFsiCZc+5NDVN2yr8+0RDqr0Ql0h+rP48ckxlpbzKgwra6" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@0.9.1/css/bulma.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.22/css/dataTables.bulma.min.css">
    <link href="https://unpkg.com/ionicons@4.5.10-0/dist/css/ionicons.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-giJF6kkoqNQ00vy+HMDP7azOuL0xtbfIcaT9wjKHr8RbDVddVHyTfAAsrekwKmP1" crossorigin="anonymous"> -->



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
                <td ></td>
                <td style="text-align: right;"> 
                    Exmo(a) Senhor(a)<br>
                    {{$transacao[0][12] ?? ''}}<br>
                    Maputo
                </td>
            </tr>
        </table>

        <br><br><br><br>
        <div class="container mb-5 mt-5">
        <div class="row">
        <div class="col-sm-12">
        <div class="row">
            <p>Registamos a operação abaixo descriminada:</p>
        </div>
        <table border="1" class="tb_principal" style="border: 1px ; solid black; border-collapse: collapse;width: 100%;">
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
        </table>
        <p>Impresso por computador</p>

        <br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br>
        <p style="font-weight: 0; color: #000; font-size: 12px;">Agradecemos a sua preferência pelos nossos serviços.<span style="margin-left: 190px;"></span></p>
        <p style="font-weight: 0; color: #000; font-size: 12px;">Com os melhores cumprimentos,<span style="margin-left: 190px;"></span></p>
        <p style="font-weight: 0; color: #000; font-size: 12px;">Carteira Móvel, SA<span style="margin-left: 190px;"></span></p>
    </div>


  </div>
</div>
</section>


<!-- Footer -->

    <!-- Optional JavaScript; choose one of the two! -->

    <!-- Option 1: Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/js/bootstrap.bundle.min.js" integrity="sha384-ygbV9kiqUc6oa4msXn9868pTtWMgiQaeYH7/t7LECLbyPA2x65Kgf80OJFdroafW" crossorigin="anonymous"></script>
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js" integrity="sha384-ZMP7rVo3mIykV+2+9J3UJ46jBk0WLaUAdn689aCwoqbBJiSnjAK/l8WvCWPIPm49" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/js/bootstrap.min.js" integrity="sha384-ChfqqxuZUCnJSK3+MXmPNIyE6ZbWh2IMqE241rYiqJxyMiZ6OW/JmZQ5stwEULTy" crossorigin="anonymous"></script>


    <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
    <script src="https://cdn.datatables.net/1.10.22/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.22/js/dataTables.bulma.min.js"></script>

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





