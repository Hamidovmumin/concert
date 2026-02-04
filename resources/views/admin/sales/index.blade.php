@extends('admin.layout')

@section('content')
    <h2>Bilet Satışları</h2>

    <table class="table">
        <thead>
        <tr>
            <th>Konsert</th>
            <th>İstifadəçi</th>
            <th>Tip</th>
            <th>Miqdar</th>
            <th>Cəmi Qiymət</th>
            <th>Tarix</th>
        </tr>
        </thead>
        <tbody>
        @foreach($sales as $sale)
            <tr>
                <td>{{ $sale->concert->title }}</td>
                <td>{{ $sale->user?->name ?? 'Qonaq' }}</td>
                <td>{{ $sale->ticket_type }}</td>
                <td>{{ $sale->quantity }}</td>
                <td>{{ $sale->total_price }}</td>
                <td>{{ $sale->created_at->format('d/m/Y H:i') }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
@endsection
