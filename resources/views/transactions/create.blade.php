@extends('layouts.app')
@section('content')
<div class="container max-w-md">
    <h2>Buat Transaksi</h2>
    <form action="{{ route('transactions.store') }}" method="post">
        @csrf
        <div class="mb-3">
            <label>Tipe</label>
            <select name="type" class="form-control" required>
                <option value="payment">Pembayaran</option>
                <option value="transfer">Transfer ke pengguna lain</option>
            </select>
        </div>
        <div class="mb-3">
            <label>Jumlah</label>
            <input type="number" name="amount" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Target email (jika transfer)</label>
            <input type="email" name="target_email" class="form-control">
        </div>
        <div class="mb-3">
            <label>Catatan</label>
            <textarea name="notes" class="form-control"></textarea>
        </div>
        <button class="btn btn-primary">Kirim</button>
    </form>
</div>
@endsection