@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Productos</h1>
    <a href="{{ route('products.create') }}" class="btn btn-success mb-3">Nuevo producto</a>

    @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif

    <table class="table">
        <thead><tr><th>#</th><th>Nombre</th><th>Precio</th><th>Stock</th><th>SKU</th><th>Activo</th><th>Acciones</th></tr></thead>
        <tbody>
            @foreach($products as $p)
            <tr>
                <td>{{ $p->id }}</td>
                <td><a href="{{ route('products.show', $p) }}">{{ $p->name }}</a></td>
                <td>{{ $p->price }}</td>
                <td>{{ $p->stock }}</td>
                <td>{{ $p->sku }}</td>
                <td>{{ $p->is_active ? 'Sí' : 'No' }}</td>
                <td>
                    <a href="{{ route('products.edit', $p) }}" class="btn btn-sm btn-primary">Editar</a>
                    <form action="{{ route('products.destroy', $p) }}" method="POST" style="display:inline">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger" onclick="return confirm('Eliminar?')">Borrar</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{ $products->links() }}
</div>
@endsection
