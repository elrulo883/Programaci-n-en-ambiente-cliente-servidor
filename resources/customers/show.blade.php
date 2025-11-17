@extends('layouts.app')

@section('content')
<div class="container">
    <h1>{{ $customer->full_name }}</h1>
    <ul>
        <li>Email: {{ $customer->email }}</li>
        <li>Edad: {{ $customer->age ?? '-' }}</li>
        <li>Balance: {{ $customer->balance }}</li>
        <li>Metadata: <pre>{{ json_encode($customer->metadata, JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE) }}</pre></li>
        <li>Activo: {{ $customer->is_active ? 'Sí' : 'No' }}</li>
    </ul>
    <a href="{{ route('customers.index') }}" class="btn btn-secondary">Volver</a>
</div>
@endsection
