@extends('layout')
@section('title','Tambah Kategori')

@section('content')
<h2 class="text-xl font-bold mb-4">Tambah Kategori</h2>

<div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
    <form method="POST" action="{{ route('categories.store') }}">
        @csrf

        <label class="block mb-2">Nama Kategori</label>
        <input type="text" name="name"
               class="w-full p-2 border rounded dark:bg-gray-700"
               required>

        <div class="mt-4">
            <button class="px-4 py-2 bg-indigo-600 text-white rounded">
                Simpan
            </button>
            <a href="{{ route('categories.index') }}"
               class="ml-3 text-gray-600 dark:text-gray-300">
               Batal
            </a>
        </div>
    </form>
</div>
@endsection
