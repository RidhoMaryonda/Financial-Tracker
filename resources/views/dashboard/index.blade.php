@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <h2 class="mb-4">Dashboard Financial Tracker</h2>

    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card text-white bg-success">
                <div class="card-body">
                    <h5 class="card-title">Total Income (Bulan Ini)</h5>
                    <h3>Rp {{ number_format($income) }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-white bg-danger">
                <div class="card-body">
                    <h5 class="card-title">Total Expense (Bulan Ini)</h5>
                    <h3>Rp {{ number_format($expense) }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-white bg-primary">
                <div class="card-body">
                    <h5 class="card-title">Saldo</h5>
                    <h3>Rp {{ number_format($balance) }}</h3>
                </div>
            </div>
        </div>
    </div>

    <h4 class="mt-4">Riwayat Transaksi</h4>
    <table class="table table-bordered mt-3">
        <thead class="bg-dark text-white">
            <tr>
                <th>Tanggal</th>
                <th>Kategori</th>
                <th>Tipe</th>
                <th>Nominal</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($transactions as $t)
            <tr>
                <td>{{ $t->date }}</td>
                <td>{{ $t->category->name ?? '-' }}</td>
                <td>
                    <span class="badge {{ $t->type === 'income' ? 'bg-success' : 'bg-danger' }}">
                        {{ ucfirst($t->type) }}
                    </span>
                </td>
                <td>Rp {{ number_format($t->amount) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

</div>
@endsection
