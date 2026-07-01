<table>
    <tr><td>Account Holder:</td><td>{{$cabelhadoexcel["nomeCliente"] ?? ''}}</td><td>{{$cabelhadoexcel["Provincia"] ?? ''}}</td></tr>
    <tr><td>Short Code:</td> <td>mkesh</td></tr>
    <tr><td>Account:</td><td>{{ $cabelhadoexcel["identity"] ?? ''}}</td></tr>
    <tr><td>Time Period:</td><td>{{ $cabelhadoexcel["datainicial"] ?? ''}}</td><td> to </td><td>{{ $cabelhadoexcel["datafinal"] ?? ''}}</td></tr>
    <tr><td>Operator:</td><td>{{$cabelhadoexcel["nomeOperador"] ?? ''}}</td><td> Date of Report:</td><td>{{$cabelhadoexcel["dataactual"] ?? ''}}</td></tr>
    <tr><td>Open Balance:</td><td>{{ $cabelhadoexcel["saldoInicial"] ?? ''}}</td><td>MZN</td> </tr>
</table>
<table id="example" class="table table-striped mt-5" style="width:100%">
        <thead style="background: #008e6f; color: white;">
            <tr style="font-size: 10px;">
                <th>TransactionID</th>
                <th>TransactionDate</th>
                <th>Batch Number</th>
                <th>Type of Transaction</th>
                <th>Transaction Status</th>
                <th>Currency</th>
                <th>Recipient</th>
                <th>Amount</th>
                <th>FromFee</th>
                <th>Balance</th>
            </tr>
        </thead>
        <tbody>
        
        @if(isset($transacoesCombatchid))
        @foreach($transacoesCombatchid as $item)  
            <tr style="font-size: 10px;">
                <td>{{$item["TransactionID"] ?? ''}} </td>
                <td>{{$item["TransactionDate"] ?? ''}} </td>
                <td>{{$item["BatchNumber"] ?? ''}} </td>
                <td>{{$item["TypeofTransaction"] ?? ''}} </td>
                <td>{{$item["TransactionStatus"] ?? ''}} </td>
                <td>{{$item["Currency"] ?? ''}} </td>
                <td>{{$item["Recipient"] ?? ''}} </td>
                <td>{{$item["Amount"] ?? ''}} </td>
                <td>{{$item["FROM_FEE"] ?? ''}} </td>
                <td>{{$item["BALANCE"] ?? ''}} </td>
                <td>
                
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
        </tr>
    </tfoot>
</table>  