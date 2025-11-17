@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Editar producto</h1>
    @php $action = route('products.update', $product); $method='PUT'; @endphp
    @include('products._form')
</div>
@endsection
