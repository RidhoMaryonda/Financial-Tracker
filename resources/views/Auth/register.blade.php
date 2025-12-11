@extends('layout')
@section('title','Register')

@section('content')
<div class="max-w-md mx-auto">
  <div class="card">
    <h2 class="text-xl font-semibold mb-4">Register</h2>
    <form method="POST" action="{{ route('register') }}">
      @csrf
      <label class="text-sm">Name</label>
      <input name="name" required class="mt-1 mb-3">

      <label class="text-sm">Email</label>
      <input name="email" type="email" required class="mt-1 mb-3">

      <label class="text-sm">Password</label>
      <input name="password" type="password" required class="mt-1 mb-3">

      <button class="bg-indigo-600 text-white px-4 py-2 rounded">Create account</button>
    </form>
  </div>
</div>
@endsection
