@extends('layout')
@section('title','Dashboard')
@section('content')

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
  <!-- cards -->
  <div class="card bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
    <div class="text-sm text-gray-500 dark:text-gray-300">Total Income (Bulan Ini)</div>
    <div class="mt-3 text-2xl font-bold text-green-600 dark:text-green-400">Rp {{ number_format($totalIncome,0,',','.') }}</div>
  </div>

  <div class="card bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
    <div class="text-sm text-gray-500 dark:text-gray-300">Total Expense (Bulan Ini)</div>
    <div class="mt-3 text-2xl font-bold text-red-600 dark:text-red-400">Rp {{ number_format($totalExpense,0,',','.') }}</div>
  </div>

  <div class="card bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
    <div class="text-sm text-gray-500 dark:text-gray-300">Saldo</div>
    <div class="mt-3 text-2xl font-bold text-indigo-600 dark:text-indigo-400">Rp {{ number_format($balance,0,',','.') }}</div>
  </div>
</div>

<!-- chart area -->
<div class="card mt-6 p-6">
  <h3 class="text-lg font-semibold">Income vs Expense (Bulan ini)</h3>
  <canvas id="incomeChart" class="mt-4" height="120"></canvas>
</div>

<!-- recent transactions -->
<div class="card mt-6 p-6">
  <h3 class="text-lg font-semibold">Riwayat Transaksi</h3>
  <div class="overflow-x-auto mt-4">
    <table class="min-w-full bg-white dark:bg-gray-800">
      <thead>
        <tr class="text-left text-sm text-gray-500 dark:text-gray-300">
          <th class="p-3">Tanggal</th>
          <th class="p-3">Kategori</th>
          <th class="p-3">Tipe</th>
          <th class="p-3">Nominal</th>
        </tr>
      </thead>
      <tbody>
        @foreach($recent as $t)
        <tr class="border-b dark:border-gray-700">
          <td class="p-3">{{ $t->date }}</td>
          <td class="p-3">{{ $t->category->name ?? '-' }}</td>
          <td class="p-3">
            <span class="px-2 py-1 rounded text-xs {{ $t->type=='income' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
              {{ ucfirst($t->type) }}
            </span>
          </td>
          <td class="p-3">Rp {{ number_format($t->amount,0,',','.') }}</td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>

@endsection

@push('scripts')
<script>
  const ctx = document.getElementById('incomeChart').getContext('2d');
  const data = {
    labels: {!! json_encode($chartLabels) !!}, // e.g. days or categories
    datasets: [
      {
        label: 'Income',
        data: {!! json_encode($chartIncome) !!},
        backgroundColor: 'rgba(34,197,94,0.2)',
        borderColor: 'rgba(34,197,94,1)',
        borderWidth: 2,
        fill: true,
        tension: 0.3
      },
      {
        label: 'Expense',
        data: {!! json_encode($chartExpense) !!},
        backgroundColor: 'rgba(239,68,68,0.2)',
        borderColor: 'rgba(239,68,68,1)',
        borderWidth: 2,
        fill: true,
        tension: 0.3
      }
    ]
  };

  new Chart(ctx, {
    type: 'line',
    data,
    options: {
      plugins: { legend: { labels: { color: getComputedStyle(document.documentElement).color } } },
      scales: {
        x: { ticks: { color: getComputedStyle(document.documentElement).color } },
        y: { ticks: { color: getComputedStyle(document.documentElement).color } }
      }
    }
  });
</script>
@endpush
