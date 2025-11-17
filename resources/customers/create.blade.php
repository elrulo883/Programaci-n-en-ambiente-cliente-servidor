@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Crear cliente</h1>
    @php $action = route('customers.store'); $method='POST'; $customer = null; @endphp
    @include('customers._form')
</div>
@endsection
