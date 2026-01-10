@extends('layouts.app')
@section('content')
<div class="container max-w-md">
    <h2>Top Up Wallet</h2>
    <form action="{{ route('wallet.topup') }}" method="post">
        @csrf
        <div class="mb-3">
            <label>Jumlah (Rp)</label>
            <input type="number" name="amount" class="form-control" min="1000" required>
        </div>
        <div class="mb-3"><label>Catatan</label>
            <textarea name="notes" class="form-control"></textarea>
        </div>
        <button class="btn btn-primary">Kirim Top-up</button>
    </form>
</div>
@endsection