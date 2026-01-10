@extends('layouts.app')
@section('content')
<div class="container">
    <h2>Riwayat Transaksi</h2>
    <a href="{{ route('transactions.create') }}" class="btn btn-primary mb-3">Buat Transaksi</a>
    <table class="table">
        <thead>
            <tr>
                <th>Waktu</th>
                <th>Tipe</th>
                <th>Jumlah</th>
                <th>Status</th>
                <th>Catatan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transactions as $t)
            <tr>
                <td>{{ $t->created_at }}</td>
                <td>{{ ucfirst($t->type) }}</td>
                <td>Rp {{ number_format($t->amount,0,',','.') }}</td>
                <td>{{ ucfirst($t->status) }}</td>
                <td>{{ $t->notes }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    {{ $transactions->links() }}
</div>
@endsection