@extends('layouts.app')

@section('content')

<h2>Tambah Product</h2>

@if ($errors->any())

<div class="alert alert-danger">

<ul>

@foreach($errors->all() as $error)

<li>{{ $error }}</li>

@endforeach

</ul>

</div>

@endif

<form action="{{ route('products.store') }}" method="POST">

@csrf

<div class="mb-3">

<label>Category</label>

<select name="category_id" class="form-control">

@foreach($categories as $category)

<option
value="{{ $category->id }}"
{{ old('category_id') == $category->id ? 'selected' : '' }}>

{{ $category->name }}

</option>

@endforeach

</select>

</div>

<div class="mb-3">

<label>Nama Product</label>

<input
type="text"
name="name"
class="form-control"
value="{{ old('name') }}">

</div>

<div class="mb-3">

<label>Harga</label>

<input
type="number"
name="price"
class="form-control"
value="{{ old('price') }}">

</div>

<div class="mb-3">

<label>Stock</label>

<input
type="number"
name="stock"
class="form-control"
value="{{ old('stock') }}">

</div>

<button class="btn btn-primary">
Simpan
</button>

<a href="{{ route('products.index') }}"
class="btn btn-secondary">
Kembali
</a>

</form>

@endsection