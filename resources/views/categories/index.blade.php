@extends('layout')
@section('title','Category')

@section('content')
<div class="flex justify-between mb-4">
    <h2 class="text-xl font-bold">Daftar Kategori</h2>
    <a href="{{ route('categories.create') }}"
       class="px-4 py-2 bg-indigo-600 text-white rounded-lg">
        + Tambah
    </a>
</div>

<div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow">
    <table class="w-full text-left">
        <thead>
            <tr class="text-gray-500">
                <th class="p-3">Nama</th>
                <th class="p-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($categories as $c)
            <tr class="border-b dark:border-gray-700">
                <td class="p-3">{{ $c->name }}</td>
                <td class="p-3 text-right">
                    <a href="{{ route('categories.edit',$c->id) }}"
                       class="text-blue-500 mr-3">Edit</a>

                    <form action="{{ route('categories.destroy',$c->id) }}"
                          method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button class="text-red-500" onclick="return confirm('Hapus kategori?')">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
