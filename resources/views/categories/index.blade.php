@extends('layouts.app')

@section('content')

<a href="{{ route('categories.create') }}" class="btn btn-primary mb-3">
Tambah Category
</a>

<table class="table table-bordered">

<tr>
    <th>No</th>
    <th>Nama</th>
    <th width="180">Aksi</th>
</tr>

@foreach($categories as $category)

<tr>

<td>{{ $categories->firstItem() + $loop->index }}</td>

<td>{{ $category->name }}</td>

<td>

    <a href="{{ route('categories.edit', $category->id) }}"
        class="btn btn-warning btn-sm">
        Edit
    </a>

    <form action="{{ route('categories.destroy', $category->id) }}"
        method="POST"
        style="display:inline;">

        @csrf
        @method('DELETE')

        <button
            type="submit"
            class="btn btn-danger btn-sm"
            onclick="return confirm('Yakin ingin menghapus category ini?')">

            Hapus

        </button>

    </form>

</td>

</tr>

@endforeach

</table>

{{ $categories->links() }}

@endsection