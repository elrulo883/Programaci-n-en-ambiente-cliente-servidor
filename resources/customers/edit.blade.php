@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Editar cliente</h1>
    @php $action = route('customers.update', $customer); $method='PUT'; @endphp
    @include('customers._form')
</div>
@endsection
