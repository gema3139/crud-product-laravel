@extends('layouts.app')

@section('content')

<h2>Edit Category</h2>

@if ($errors->any())

<div class="alert alert-danger">

<ul>

@foreach($errors->all() as $error)

<li>{{ $error }}</li>

@endforeach

</ul>

</div>

@endif

<form action="{{ route('categories.update',$category->id) }}" method="POST">

@csrf
@method('PUT')

<div class="mb-3">

<label>Nama Category</label>

<input
type="text"
name="name"
class="form-control"
value="{{ $category->name }}">

</div>

<button class="btn btn-success">
Update
</button>

<a href="{{ route('categories.index') }}"
class="btn btn-secondary">
Kembali
</a>

</form>

@endsection