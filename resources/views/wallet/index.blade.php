@extends('layouts.app')
@section('content')
<div class="container">
    <h2>Wallet Saya</h2>
    <p>Saldo: <strong>Rp {{ number_format($wallet->balance,0,',','.') }}</strong></p>
    <a href="{{ route('wallet.topup.form') }}" class="btn btn-primary">Top Up</a>
    <a href="{{ route('transactions.create') }}" class="btn btn-secondary">Buat Transaksi</a>
</div>
@endsection