@extends('layouts.app')

@section('content')
<div class="container">
    <h1>{{ $product->name }}</h1>
    <p>{{ $product->description }}</p>
    <ul>
        <li>Precio: {{ $product->price }}</li>
        <li>Stock: {{ $product->stock }}</li>
        <li>SKU: {{ $product->sku }}</li>
        <li>Activo: {{ $product->is_active ? 'Sí' : 'No' }}</li>
    </ul>
    <a href="{{ route('products.index') }}" class="btn btn-secondary">Volver</a>
</div>
@endsection
