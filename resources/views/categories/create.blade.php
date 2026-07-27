@extends('layouts.app')

@section('content')

<h2>Tambah Category</h2>

@if ($errors->any())

<div class="alert alert-danger">

<ul>

@foreach($errors->all() as $error)

<li>{{ $error }}</li>

@endforeach

</ul>

</div>

@endif

<form action="{{ route('categories.store') }}" method="POST">

@csrf

<div class="mb-3">

<label>Nama Category</label>

<input
type="text"
name="name"
class="form-control"
value="{{ old('name') }}">

</div>

<button class="btn btn-primary">
Simpan
</button>

<a href="{{ route('categories.index') }}"
class="btn btn-secondary">
Kembali
</a>

</form>

@endsection