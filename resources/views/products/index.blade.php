@extends('layouts.app')

@section('content')
<h2 class="mb-3">Daftar Nama Produk </h2>

<form class="mb-3" method="GET">
    <input type="text" name="keyword" value="{{ $keyword }}" class="form-control" placeholder="Cari nama produk...">
</form>

<a href="{{ route('products.create') }}" class="btn btn-primary mb-3">Create</a>

<table class="table table-bordered">
    <tr>
        <th>ID</th>
        <th>Nama</th>
        <th>Harga</th>
        <th>Stok</th>
        <th>Aksi</th>
    </tr>
    @foreach($products as $p)
    <tr>
        <td>{{ $p->id }}</td>
        <td>{{ $p->name }}</td>
        <td>{{ number_format($p->price) }}</td>
        <td>{{ $p->stock }}</td>
        <td>
            <a href="{{ route('products.edit', $p->id) }}" class="btn btn-warning btn-sm">Edit</a>

            <form method="POST" action="{{ route('products.destroy', $p->id) }}" class="d-inline">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger btn-sm" onclick="return confirm('Serius nih mau hapus?')">Delete</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>

{{ $products->links() }}

@endsection
