@extends('layouts.app')

@section('content')

<div class="text-center mt-5">

    <h1>CRUD Laravel</h1>

    <h4>Categories & Products</h4>

    <hr>

    <a href="{{ route('categories.index') }}"
        class="btn btn-primary">

        Kelola Categories

    </a>

    <a href="{{ route('products.index') }}"
        class="btn btn-success">

        Kelola Products

    </a>

</div>

@endsection