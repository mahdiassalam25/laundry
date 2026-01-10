@extends('layouts.app')
@section('content')
<div class="container">
    <h2>Manajemen Transaksi (Admin)</h2>
    <table class="table">
        <thead>
            <tr>
                <th>#</th>
                <th>User</th>
                <th>Type</th>
                <th>Amount</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transactions as $t)
            <tr>
                <td>{{ $t->id }}</td>
                <td>{{ $t->user->email }}</td>
                <td>{{ $t->type }}</td>
                <td>Rp {{ number_format($t->amount,0,',','.') }}</td>
                <td>{{ $t->status }}</td>
                <td>
                    @if($t->status === 'pending')
                    <form method="post" action="{{ route('admin.transactions.approve', $t->id) }}" style="display:inline">@csrf<button class="btn btn-success btn-sm">Approve</button></form>
                    <form method="post" action="{{ route('admin.transactions.reject', $t->id) }}" style="display:inline">@csrf<button class="btn btn-danger btn-sm">Reject</button></form>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    {{ $transactions->links() }}
</div>
@endsection