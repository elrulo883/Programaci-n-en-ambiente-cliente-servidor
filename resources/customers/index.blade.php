@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Clientes</h1>
    <a href="{{ route('customers.create') }}" class="btn btn-success mb-3">Nuevo cliente</a>

    @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif

    <table class="table">
        <thead><tr><th>#</th><th>Nombre</th><th>Email</th><th>Edad</th><th>Balance</th><th>Activo</th><th>Acciones</th></tr></thead>
        <tbody>
            @foreach($customers as $c)
            <tr>
                <td>{{ $c->id }}</td>
                <td><a href="{{ route('customers.show', $c) }}">{{ $c->full_name }}</a></td>
                <td>{{ $c->email }}</td>
                <td>{{ $c->age ?? '-' }}</td>
                <td>{{ $c->balance }}</td>
                <td>{{ $c->is_active ? 'Sí' : 'No' }}</td>
                <td>
                    <a href="{{ route('customers.edit', $c) }}" class="btn btn-sm btn-primary">Editar</a>
                    <form action="{{ route('customers.destroy', $c) }}" method="POST" style="display:inline">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger" onclick="return confirm('Eliminar?')">Borrar</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{ $customers->links() }}
</div>
@endsection
