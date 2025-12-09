@extends('layouts.app')

@section('content')
<h1 class="mb-4">Dashboard Financial Tracker</h1>

<div class="row mb-4">
    <div class="col-md-4">
        <div class="p-4 bg-success text-white rounded">
            <h4>Total Income (Bulan Ini)</h4>
            <h2>Rp {{ number_format($totalIncome) }}</h2>
        </div>
    </div>

    <div class="col-md-4">
        <div class="p-4 bg-danger text-white rounded">
            <h4>Total Expense (Bulan Ini)</h4>
            <h2>Rp {{ number_format($totalExpense) }}</h2>
        </div>
    </div>

    <div class="col-md-4">
        <div class="p-4 bg-primary text-white rounded">
            <h4>Saldo</h4>
            <h2>Rp {{ number_format($balance) }}</h2>
        </div>
    </div>
</div>

<h3>Riwayat Transaksi</h3>

<table class="table table-bordered mt-3">
    <thead>
        <tr>
            <th>Tanggal</th>
            <th>Kategori</th>
            <th>Tipe</th>
            <th>Nominal</th>
        </tr>
    </thead>
    <tbody>
        @foreach($transactions as $trx)
        <tr>
            <td>{{ $trx->date }}</td>
            <td>{{ $trx->category->name }}</td>
            <td>{{ ucfirst($trx->type) }}</td>
            <td>Rp {{ number_format($trx->amount) }}</td>
        </tr>
        @endforeach

        @if($transactions->isEmpty())
        <tr>
            <td colspan="4" class="text-center text-muted">Belum ada transaksi</td>
        </tr>
        @endif
    </tbody>
</table>

@endsection
