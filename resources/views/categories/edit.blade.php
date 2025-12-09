@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <h3>Edit Category</h3>

    <form action="{{ route('categories.update', $category->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nama Category</label>
            <input type="text" name="name" class="form-control" value="{{ $category->name }}" required>
        </div>

        <button class="btn btn-primary">Update</button>
        <a href="{{ route('categories.index') }}" class="btn btn-secondary">Kembali</a>
    </form>

</div>
@endsection
