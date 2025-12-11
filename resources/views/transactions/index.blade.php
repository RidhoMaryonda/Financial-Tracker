@extends('layout')
@section('title','Transactions')

@section('content')
<div class="flex items-center justify-between mb-4">
  <h2 class="text-2xl font-semibold">Transaction List</h2>
  <a href="{{ route('transactions.create') }}" class="btn bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded">+ New Transaction</a>
</div>

<div class="card p-0 overflow-x-auto">
  <table class="min-w-full">
    <thead><tr class="bg-gray-100 dark:bg-gray-800">
      <th class="p-3 text-left">Date</th>
      <th class="p-3 text-left">Category</th>
      <th class="p-3 text-left">Type</th>
      <th class="p-3 text-left">Amount</th>
      <th class="p-3 text-left">Action</th>
    </tr></thead>
    <tbody>
      @foreach($transactions as $t)
      <tr class="border-b dark:border-gray-700">
        <td class="p-3">{{ $t->date }}</td>
        <td class="p-3">{{ $t->category->name ?? '-' }}</td>
        <td class="p-3">{{ ucfirst($t->type) }}</td>
        <td class="p-3">Rp {{ number_format($t->amount,0,',','.') }}</td>
        <td class="p-3">
          <a href="{{ route('transactions.edit',$t->id) }}" class="btn bg-yellow-500 hover:bg-yellow-600">Edit</a>
          <form action="{{ route('transactions.destroy',$t->id) }}" method="POST" class="inline">
            @csrf @method('DELETE')
            <button class="btn bg-red-500 hover:bg-red-600">Delete</button>
          </form>
        </td>
      </tr>
      @endforeach
    </tbody>
  </table>
</div>
@endsection

@section('fab')
  <a href="{{ route('transactions.create') }}"
     class="fixed bottom-8 right-8 bg-indigo-600 hover:bg-indigo-700 text-white p-4 rounded-full fab-shadow"
     title="Tambah transaksi">
    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
    </svg>
  </a>
@endsection
