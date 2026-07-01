<table>
    <tr><td>Account Holder:</td><td>{{ $cabelhadoexcel["nomeCliente"] ?? ''}}</td><td>{{ $cabelhadoexcel["Provincia"] ?? ''}}</td></tr>
    <tr><td>Short Code:</td><td>mKesh</td></tr>
    <tr><td>Account:</td><td>{{ $cabelhadoexcel["identity"] ?? ''}}</td></tr>
    <tr><td>Time Period:</td><td>{{ $cabelhadoexcel["datainicial"] ?? ''}}</td><td>to</td><td>{{ $cabelhadoexcel["datafinal"] ?? ''}}</td></tr>
    <tr><td>Operator:</td><td>{{ $cabelhadoexcel["nomeOperador"] ?? ''}}</td><td> Date of Report:</td><td>{{ $cabelhadoexcel["dataactual"] ?? ''}}</td></tr>
</table>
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
                <th>FromFee</th>
                <th>Balance</th>
            </tr>
        </thead>
        <tbody>
        
        @if(isset($cliente))
        @foreach($cliente as $item)  
            <tr style="font-size: 10px;">
                <td>{{$item[0] ?? ''}} </td>
                <td>{{$item[1] ?? ''}} </td>
                <td>{{$item[2] ?? ''}} </td>
                <td>{{$item[3] ?? ''}} </td>
                <td>{{$item[4] ?? ''}} </td>
                <td>{{$item[5] ?? ''}} </td>
                <td>{{$item[6] ?? ''}} </td>
                <td>{{$item[7] ?? ''}} </td>
                <td>{{$item[8] ?? ''}} </td>
                <td>{{$item[9] ?? ''}} </td>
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