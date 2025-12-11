@extends('layouts.app')

@section('content')

<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">

    <!-- Income -->
    <div class="p-5 bg-white dark:bg-gray-800 rounded-lg shadow">
        <h4 class="text-gray-500 dark:text-gray-400 text-sm">Income</h4>
        <p class="text-2xl font-bold text-green-500 dark:text-green-400 mt-1">
            Rp {{ number_format($Income, 0, ',', '.') }}
        </p>
    </div>

    <!-- Expense -->
    <div class="p-5 bg-white dark:bg-gray-800 rounded-lg shadow">
        <h4 class="text-gray-500 dark:text-gray-400 text-sm">Total Expense</h4>
        <p class="text-2xl font-bold text-red-500 dark:text-red-400 mt-1">
            Rp {{ number_format($totalExpense, 0, ',', '.') }}
        </p>
    </div>

    <!-- Balance -->
    <div class="p-5 bg-white dark:bg-gray-800 rounded-lg shadow">
        <h4 class="text-gray-500 dark:text-gray-400 text-sm">Balance</h4>
        <p class="text-2xl font-bold text-blue-500 dark:text-blue-400 mt-1">
            Rp {{ number_format($balance, 0, ',', '.') }}
        </p>
    </div>

</div>

<!-- GRAPH -->
<div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">
    <h3 class="text-lg font-semibold mb-3">Grafik Keuangan Bulanan</h3>

    <canvas id="financeChart" height="120"></canvas>
</div>

<!-- CHART.JS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const ctx = document.getElementById('financeChart').getContext('2d');

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Income', 'Expense'],
            datasets: [{
                label: 'Jumlah (Rp)',
                data: [
                    {{ $Income }},
                    {{ $totalExpense }}
                ],
                backgroundColor: [
                    'rgba(16, 185, 129, 0.8)', // green
                    'rgba(239, 68, 68, 0.8)'  // red
                ],
                borderRadius: 6
            }]
        },
        options: {
            scales: {
                y: {
                    ticks: {
                        color: document.documentElement.classList.contains('dark')
                            ? '#fff' : '#000'
                    }
                },
                x: {
                    ticks: {
                        color: document.documentElement.classList.contains('dark')
                            ? '#fff' : '#000'
                    }
                }
            }
        }
    });
</script>

@endsection
