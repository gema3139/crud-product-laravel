@extends('layouts.app')

@section('content')

<a href="{{ route('products.create') }}" class="btn btn-primary mb-3">
    Tambah Product
</a>

<table class="table table-bordered">

    <thead>
        <tr>
            <th>No</th>
            <th>Category</th>
            <th>Nama</th>
            <th>Harga</th>
            <th>Stock</th>
            <th width="180">Aksi</th>
        </tr>
    </thead>

    <tbody>

    @foreach($products as $product)

        <tr>

            <td>{{ $products->firstItem() + $loop->index }}</td>

            <td>{{ $product->category->name }}</td>

            <td>{{ $product->name }}</td>

            <td>
                Rp {{ number_format($product->price,0,',','.') }}
            </td>

            <td>

                @if($product->stock > 20)

                    <span class="badge bg-success">
                        {{ $product->stock }}
                    </span>

                @else

                    <span class="badge bg-danger">
                        {{ $product->stock }}
                    </span>

                @endif

            </td>

            <td>

                <a href="{{ route('products.edit',$product->id) }}"
                   class="btn btn-warning btn-sm">
                    Edit
                </a>

                <form action="{{ route('products.destroy',$product->id) }}"
                      method="POST"
                      style="display:inline;">

                    @csrf
                    @method('DELETE')

                    <button
                        type="submit"
                        class="btn btn-danger btn-sm"
                        onclick="return confirm('Yakin ingin menghapus data?')">

                        Hapus

                    </button>

                </form>

            </td>

        </tr>

    @endforeach

    </tbody>

</table>

{{ $products->links() }}

@endsection